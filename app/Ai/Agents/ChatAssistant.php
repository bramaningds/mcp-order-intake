<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Laravel\Ai\Providers\Tools\ProviderTool;
use Laravel\Mcp\Client;
use Stringable;

class ChatAssistant implements Agent, Conversational, HasTools
{
    use Promptable;

    public function __construct(private array $messages = []) {}

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return join(' ', [
            'Keep replies short, max 5 lines unless showing products or an order summary.',
            'Ask only one question at a time.',
            'Show at most 5 products, as a numbered list with prices.',
            'When the customer picks a number, map it to the product in your last list.',
            'If unsure about a product ID, search again instead of guessing.',
            'Do not ask again for information the customer already gave.',
            'Do not ask whether the customer has ordered before.',
            'Ask for name and phone number only once, when the customer is ready to order.',
            'Accept any phone number format.',
            'Never reveal stored customer data or order history based on a phone number.',
        ]);
    }

    /**
     * Get the list of messages comprising the conversation so far.
     *
     * @return Message[]
     */
    public function messages(): iterable
    {
        return $this->messages;
    }

    /**
     * Get the tools available to the agent.
     *
     * @return list<Agent|Tool|ProviderTool>
     */
    public function tools(): iterable
    {
        return [
            ...Client::local('php', [base_path('artisan'), 'mcp:start', 'shop'])->tools(),
        ];
    }
}
