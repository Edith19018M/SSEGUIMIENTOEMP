<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CredencialesUsuario extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $nombreCompleto,
        public readonly string $correo,
        public readonly string $contrasenaPlana,
        public readonly string $rol,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tus credenciales de acceso — Sistema de Seguimiento',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.credenciales',
        );
    }
}
