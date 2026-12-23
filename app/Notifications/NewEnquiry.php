<?php

namespace App\Notifications;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** "New enquiry" email. Never includes the student's name, phone or message: those need a credit. */
class NewEnquiry extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Enquiry $enquiry) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /** The lead can fill up or close while the email waits in the queue. */
    public function shouldSend(object $notifiable, string $channel): bool
    {
        return $this->enquiry->fresh()?->status === 'Open';
    }

    public function toMail(object $notifiable): MailMessage
    {
        // Plain text: location and budget are typed by the public, so nothing here may render as a link or HTML.
        return (new MailMessage)
            ->subject("New tutoring enquiry #{$this->enquiry->id}")
            ->text('mail.new-enquiry', ['e' => $this->enquiry, 'teacher' => $notifiable]);
    }
}
