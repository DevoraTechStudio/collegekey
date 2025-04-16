<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use App\Models\Message;

class MessageFetch implements ShouldBroadcast
{
    use SerializesModels;

    public $messages;
    public $receiverId;

    public function __construct($messages, $receiverId)
    {
        $this->messages = $messages;
        $this->receiverId = $receiverId;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('chat.' . $this->receiverId);
    }

    public function broadcastAs()
    {
        return 'fetch-messages';
    }
}
