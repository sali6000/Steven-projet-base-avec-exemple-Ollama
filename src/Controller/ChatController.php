<?php

declare(strict_types=1);

namespace App\Controller;

use App\Application\Chat\UseCase\SendMessageToAgents;
use App\Form\ChatType;
use App\Form\Model\ChatMessageFormModel;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ChatController extends AbstractController
{
    #[Route('/', name: 'app_chat', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        SendMessageToAgents $sendMessageToAgents,
    ): Response {
        // Créer le formulaire approprié
        $form = $this->createForm(ChatType::class, new ChatMessageFormModel());
        $form->handleRequest($request);

        // Validation du formulaire
        if ($form->isSubmitted() && $form->isValid()) {

            // Récupération de la question du formulaire
            $question = $form->getData()->question;

            $results = $sendMessageToAgents->execute(6, $question, ['agent_test', 'orne']);
        }

        return $this->render('chat/index.html.twig', [
            'form' => $form,
            'results' => $results ?? [],
            'question' => $question ?? "aucune question",
        ]);
    }
}
