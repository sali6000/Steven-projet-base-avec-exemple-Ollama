<?php

declare(strict_types=1);

namespace App\Application\Chat\Exception;

/**
 * Any failure of the chat model behind ChatModelApiInterface.
 */
abstract class ChatModelException extends \RuntimeException {}
