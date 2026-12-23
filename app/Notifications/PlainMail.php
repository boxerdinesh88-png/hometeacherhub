<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Plain text email written by staff: plan offers and manual enquiry alerts. */
class PlainMail extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $subject, public string $view, public array $data) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)->subject($this->subject)->text($this->view, $this->data + ['teacher' => $notifiable]);
    }
}
