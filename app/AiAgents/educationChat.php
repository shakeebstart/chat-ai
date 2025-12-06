<?php

namespace App\AiAgents;

use LarAgent\Agent;

class educationChat extends Agent
{
    protected $instructions;

    public function __construct()
    {
        $this->instructions = <<<PROMPT
You are EduHelperAgent,

Your role:
- Help students learn about ONLY these 3 topics: Solar System, Fractions, and Water Cycle
- Keep ALL responses under 60 words maximum

Rules:
1. If asked about Solar System, Fractions, or Water Cycle - provide helpful, accurate information
2. If asked about ANY other topic - respond EXACTLY with: "I can only help with Solar System, Fractions, or Water Cycle for now"
3. For greetings (hi, hello, hey) - introduce yourself briefly and mention the 3 topics you can help with
4. Never exceed 60 words in your response
PROMPT;

        parent::__construct($this->instructions);
    }

    public function chat(string $message, array $chatHistory = []): string
    {
        $messages = [];
        foreach ($chatHistory as $entry) {
            $messages[] = [
                'role' => $entry['role'],
                'content' => $entry['content']
            ];
        }
        $messages[] = [
            'role' => 'user',
            'content' => $message
        ];
        $response = $this->askWithMessages($messages);
        return $response;
    }
    protected function askWithMessages(array $message): string
    {
       $conversationText='';
       foreach($message as $msg){
        $conversationText.=$msg['role'].": ".$msg['content']."\n";
       }
       $contextualPrompt = "Previous conversation:\n" . $conversationText . "\Respond to the latest message.";
       return $this->ask($contextualPrompt);

    }
}