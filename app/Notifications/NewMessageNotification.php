<?php

namespace App\Notifications;

use App\Models\Contact;
use Illuminate\Notifications\Notification;

/** Tells an admin about a contact form message: kept in the database and pushed to open admin pages. */
class NewMessageNotification extends Notification
{
    public function __construct(private Contact $contact) {}

    public function via($notifiable): array
    {
        return config('broadcasting.default') === 'pusher' ? ['database', 'broadcast'] : ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'contact',
            'contact_id' => $this->contact->id,
            'message' => "New message from {$this->contact->name}",
            'user_name' => $this->contact->name,
            'user_email' => $this->contact->email,
        ];
    }
}
