<?php

namespace App\Events;



use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use App\Models\ChatifyGroupMessage;

class GroupMessageSent implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $message;
    public $chatGroupId;
    public function __construct(ChatifyGroupMessage $message)
    {
        $this->message = $message->load('user');
         $this->chatGroupId = $message->chatify_group_id; // include sender info
    }

    public function broadcastOn()
{
    
     return new PresenceChannel('group-chat.' . $this->chatGroupId);
}

   

    public function broadcastWith()
    {
        return [
            'id'             => $this->message->id,
            'chat_group_id'  => $this->message->chatify_group_id,
            'message'        => $this->message->message,
            'sender_email'   => $this->message->user->email_id ?? '',
            'sender_name'    => $this->message->user->first_name . ' ' . $this->message->user->second_name,
            'profile_img'    => $this->message->user->profile_picture ?? 'default.png',
            'images_path'    => $this->message->attachment,
            'created_at'     => $this->message->created_at->format('Y-m-d H:i:s'),
        ];
    }

     public function broadcastAs()
    {
        return 'GroupMessageSent';
    }
}
