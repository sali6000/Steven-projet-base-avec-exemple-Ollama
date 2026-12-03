<?php

declare(strict_types=1);

namespace App\Form\Model;

use Symfony\Component\Validator\Constraints as Assert;

final class ChatMessageFormModel
{
    #[Assert\NotBlank]
    public string $question = '';
}
