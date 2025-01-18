<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Notify\Services\Notification\Channels;

use App\Core\Notify\Services\Notification\Contracts\EmailTemplateAbstract;
use App\Core\Notify\Services\Notification\Exceptions\MissingIdentifierOnlineTemplateException;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable as BaseMailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Mailable extends BaseMailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public readonly EmailTemplateAbstract $template
    ) {
    }

    public function build(): void
    {
    }

    public function envelope()
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            subject: $this->template->getMailSubject(),
        );
    }

    /**
     * @throws MissingIdentifierOnlineTemplateException
     */
    public function content()
    {
        $lines = preg_split(
            '/\n|\r/',
            $this->template->parse(),
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        return new Content(
            view: $this->template->getTheme()->getView(),
            with: array_merge([
                'level'      => null,
                'mainTitle'  => $this->template->getMainTitle(),
                'action'     => $this->template->getAction(),
                'introLines' => $lines,
                'outroLines' => [],
            ], $this->template->getVars())
        );
    }

    public function attachments()
    {
        return [];
    }
}
