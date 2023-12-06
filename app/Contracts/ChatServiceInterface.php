<?php
namespace App\Contracts;

interface ChatServiceInterface
{
    public function sendMessage($aiId, $userPrompt);
}
