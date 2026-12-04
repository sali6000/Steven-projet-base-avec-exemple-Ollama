<?php

declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Application\Chat\Exception\ChatModelException;
use App\Application\Chat\Exception\ConversationNotFoundException;
use App\Application\Chat\UseCase\GetConversationById;
use App\Application\Chat\UseCase\SendMessageToAgents;
use App\Presentation\Form\ChatType;
use App\Presentation\Form\Model\ChatMessageFormModel;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

/**
 * CONTRÔLEUR : la page de chat d'une conversation.
 *
 * Rôle : faire le lien entre HTTP et l'Application. Il lit la requête, fait
 * travailler les cas d'usage, puis choisit la réponse HTTP (page, 404, 503).
 * Il ne contient AUCUNE règle métier (règle de CLAUDE.md) : il ne sait pas
 * comment on construit un prompt ni comment on enregistre un message.
 *
 * Couche : Présentation. Appelle l'Application, jamais l'Infrastructure
 * (Deptrac l'interdit). Testé par tests/Presentation/Controller/ChatControllerTest.php.
 * Le trajet complet d'une question est décrit dans docs/03-guide-du-code.md.
 */
final class ChatController extends AbstractController
{
    /**
     * Affiche la conversation (GET) et traite l'envoi d'une question (POST).
     *
     * Symfony remplit chaque paramètre tout seul : $id depuis l'adresse, les
     * cas d'usage par injection de dépendances, et $agentCodes depuis le
     * paramètre de configuration app.chat.agent_codes (config/services.yaml).
     *
     * @param list<string> $agentCodes
     */
    #[Route(
        '/conversations/{id}',
        name: 'app_chat',
        // L'id doit être fait de chiffres : /conversations/abc répond 404 sans
        // même appeler ce code.
        requirements: ['id' => Requirement::DIGITS],
        methods: ['GET', 'POST'],
    )]
    public function index(
        int $id,
        Request $request,
        GetConversationById $getConversationById,
        SendMessageToAgents $sendMessageToAgents,
        #[Autowire(param: 'app.chat.agent_codes')]
        array $agentCodes,
    ): Response {
        // Conversation inconnue : 404 tout de suite, avant même d'afficher le
        // formulaire.
        $conversation = $getConversationById->execute($id)
            ?? throw $this->createNotFoundException(sprintf('Conversation "%d" not found.', $id));

        // On garde une référence à l'objet que le formulaire remplit : on lit
        // ensuite $message->question, dont le type (string) est connu, au lieu
        // de $form->getData() dont PHPStan ne connaît pas le type.
        $message = new ChatMessageFormModel();
        $form = $this->createForm(ChatType::class, $message);
        $form->handleRequest($request);

        $results = [];
        // null = laisser render() choisir le statut : 200 normalement, ou 422
        // automatiquement si le formulaire a été envoyé mais est invalide.
        $response = null;

        // isSubmitted() : la page a été envoyée (POST). isValid() : les
        // contraintes sont respectées (ici, question non vide).
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $results = $sendMessageToAgents->execute($conversation->id, $message->question, $agentCodes);
            } catch (ConversationNotFoundException $e) {
                // Rare : la conversation a été supprimée entre l'affichage de
                // la page et l'envoi de la question.
                throw $this->createNotFoundException($e->getMessage(), $e);
            } catch (ChatModelException) {
                // Le modèle d'IA n'a pas répondu (quelle qu'en soit la raison) :
                // on réaffiche la page avec un message clair pour l'utilisateur,
                // et le statut 503 (« service indisponible ») car le problème
                // vient d'un service extérieur, pas de l'utilisateur.
                // AgentNotFoundException n'est volontairement PAS attrapée :
                // c'est une erreur de configuration, qui doit se voir (500).
                $form->addError(new FormError(
                    'Les agents IA ne sont pas disponibles pour le moment. Réessayez plus tard.',
                ));
                $response = new Response(status: Response::HTTP_SERVICE_UNAVAILABLE);
            }
        }

        return $this->render('chat/index.html.twig', [
            'form' => $form,
            'results' => $results,
            'question' => $message->question,
        ], $response);
    }
}
