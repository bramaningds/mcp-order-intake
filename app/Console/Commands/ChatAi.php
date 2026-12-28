<?php

namespace App\Console\Commands;

use App\Ai\Agents\ChatAssistant;
use Illuminate\Console\Command;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Streaming\Events\TextDelta;

class ChatAi extends Command
{
    protected $signature = 'chat:ai';

    protected $description = 'Chat dengan AI lewat terminal';

    public function handle(): void
    {
        $messages = [];

        $this->info('CTRL+C to exit');

        while (true) {
            $message = $this->ask('You');

            if (blank($message)) {
                continue;
            }

            $stream = (new ChatAssistant($messages))->stream(
                $message,
                provider: 'gemini',
                model: 'gemini-3.5-flash-lite',
                timeout: 60,
            );

            $answer = '';
            $this->output->write('AI: ');

            foreach ($stream as $event) {
                if ($event instanceof TextDelta) {
                    $this->output->write($event->delta);
                    $answer .= $event->delta;
                }
            }

            $this->newLine();

            $messages[] = new Message('user', $message);
            $messages[] = new Message('assistant', $answer);
            $messages = array_slice($messages, -10);
        }
    }
}