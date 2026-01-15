<?php

namespace DesignPatterns\Observer;

/**
 * Interfaz para el servicio de correo - Versión simplificada para demostración
 *
 * En producción, esto podría ser Symfony Mailer, PHPMailer, etc.
 */
interface MailerInterface
{
    /**
     * Envía un correo electrónico
     *
     * @param string $to
     * @param string $subject
     * @param string $body
     * @return void
     */
    public function send(string $to, string $subject, string $body): void;
}
