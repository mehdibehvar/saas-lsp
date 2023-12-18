<?php

namespace App\Core\Notify\Services\NotificationTemplateService;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Core\Notify\Contracts\EmailTemplateAbstract;

class NotificationMailable extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public readonly EmailTemplateAbstract $template)
    {
    }

    public function build()
    {

    }

    public function envelope()
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            subject: $this->template->getMailSubject(),
        );
    }

    public function content()
    {
        $lines = preg_split(
            '/\n|\r/',
            $this->template->parse(),
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        return new Content(
            markdown: 'vendor.notifications.email',
            with: [
                'level' => null,
                'introLines' => $lines,
                'outroLines' => []
            ]
        );
    }

    public function attachments()
    {
        return [];
    }
}
