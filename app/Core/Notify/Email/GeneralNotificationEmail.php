<?php

namespace App\Core\Notify\Email;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GeneralNotificationEmail extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        private readonly string $message,
        private readonly string $mailSubject
    ) {
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): static
    {
        $rawMessage = $this->message;

        return $this->view(
            'Notification::GeneralEmailNotification.index',
            compact('rawMessage')
        )->subject($this->mailSubject);
    }
}
