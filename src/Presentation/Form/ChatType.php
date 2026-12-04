<?php

declare(strict_types=1);

namespace App\Presentation\Form;

use App\Presentation\Form\Model\ChatMessageFormModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * FORMULAIRE : le formulaire de question du chat (un champ, un bouton).
 *
 * Rôle : décrire les champs ; Symfony s'occupe de les afficher, de lire ce
 * que l'utilisateur envoie, de le placer dans ChatMessageFormModel et de
 * vérifier ses contraintes.
 *
 * Couche : Présentation. Utilisé par : ChatController.
 */
final class ChatType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Sans `empty_data`, un champ vide donne null, et null ne rentre pas
            // dans `string $question` : erreur 500 au lieu du message « ne
            // doit pas être vide ». Avec '', c'est NotBlank qui le refuse.
            ->add('question', TextType::class, ['empty_data' => ''])
            ->add('submit', SubmitType::class, ['label' => 'Envoyer']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // L'objet que le formulaire remplit (voir ChatMessageFormModel).
            'data_class' => ChatMessageFormModel::class,
        ]);
    }
}
