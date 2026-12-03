<?php

declare(strict_types=1);

namespace App\Controller;

use App\Application\Chat\Exception\ChatModelException;
use App\Application\Chat\Exception\ConversationNotFoundException;
use App\Application\Chat\UseCase\GetConversationById;
use App\Application\Chat\UseCase\SendMessageToAgents;
use App\Form\ChatType;
use App\Form\Model\ChatMessageFormModel;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

final class ChatController extends AbstractController
{
    /**
     * @param list<string> $agentCodes
     */
    #[Route(
        '/conversations/{id}',
        name: 'app_chat',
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
        $conversation = $getConversationById->execute($id)
            ?? throw $this->createNotFoundException(sprintf('Conversation "%d" not found.', $id));

        $message = new ChatMessageFormModel();
        $form = $this->createForm(ChatType::class, $message);
        $form->handleRequest($request);

        $results = [];
        $response = null;

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $results = $sendMessageToAgents->execute($conversation->id, $message->question, $agentCodes);
            } catch (ConversationNotFoundException $e) {
                throw $this->createNotFoundException($e->getMessage(), $e);
            } catch (ChatModelException) {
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
