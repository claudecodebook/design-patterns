<?php

namespace DesignPatterns\Observer;

/**
 * Implementación de MailerInterface que solo escribe logs (para demostración)
 */
class ConsoleMailer implements MailerInterface
{
    public function send(string $to, string $subject, string $body): void
    {
        echo "[MAILER] Enviando email a: {$to}\n";
        echo "[MAILER] Asunto: {$subject}\n";
        echo "[MAILER] Cuerpo: {$body}\n";
        echo "[MAILER] ✓ Email enviado correctamente\n";
    }
}
