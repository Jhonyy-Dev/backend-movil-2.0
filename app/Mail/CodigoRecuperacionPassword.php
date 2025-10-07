<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CodigoRecuperacionPassword extends Mailable
{
    use Queueable, SerializesModels;

    public $codigo;
    public $token;

    public function __construct($codigo, $token)
    {
        $this->codigo = $codigo;
        $this->token = $token;
    }

    public function build()
    {
        return $this->subject('Código para recuperar tu contraseña')
                    ->view('emails.codigo_recuperacion')
                    ->with([
                        'codigo' => $this->codigo,
                        'token' => $this->token,
                    ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Codigo Recuperacion Password',
        );
    }

    /**
     * Get the message content definition.
     */
    // public function content(): Content
    // {
    //     return new Content(
    //         view: 'view.name',
    //     );
    // }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
