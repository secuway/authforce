<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $title;
    public ?string $intro;
    public ?string $snippet;
    public ?string $body;
    public ?string $actionText;
    public ?string $actionUrl;
    public ?string $footer;
    public ?string $appName;

    public function __construct(
        string $subject,
        string $title,
        ?string $intro = null,
        ?string $snippet = null,
        ?string $body = null,
        ?string $actionText = null,
        ?string $actionUrl = null,
        ?string $footer = null,
        ?string $appName = null,
    ) {
        $this->subject($subject);

        $this->title = $title;
        $this->intro = $intro;
        $this->snippet = $snippet;
        $this->body = $body;
        $this->actionText = $actionText;
        $this->actionUrl = $actionUrl;
        $this->footer = $footer;
        $this->appName = $appName ?? config('app.name');
    }

    public function envelope(): Envelope
    {
        $notificationFromAddress = getSetting('bitdefender_notification_from_email') ?? 'gravityzone@jellema.it';
        $notificationFromName = getSetting('bitdefender_notification_from_name') ?? 'Gravity Zone';
        $notificationSubject = getSetting('bitdefender_notification_subject') ?? 'GravityZone Notificatie';

        return new Envelope(
            from: new Address($notificationFromAddress, $notificationFromName),
            subject: $notificationSubject,
        );
    }

    public function build(): NotificationMail
    {
        return $this->view('emails.notification', [
            'subject'    => $this->subject,
            'title'      => $this->title,
            'intro'      => $this->intro,
            'snippet'    => $this->snippet,
            'body'       => $this->body,
            'actionText' => $this->actionText,
            'actionUrl'  => $this->actionUrl,
            'footer'     => $this->footer,
            'appName'    => $this->appName,
        ]);
    }
}
