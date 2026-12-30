<?php

namespace App\Events;

use App\Helpers\NotificationMobile;
use App\Models\User;
use Cryptommer\Smsir\Objects\Parameters;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SendOtpCodeEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(User $user,$code)
    {
        $parameter = new Parameters(config('sms.verify.name'), $code);
        $parameters = array($parameter);

        $templateId = config('sms.verify.templateId');
        NotificationMobile::SendSms($user->mobile,$parameters,$templateId);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
