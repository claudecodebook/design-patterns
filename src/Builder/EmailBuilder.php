<?php

declare(strict_types=1);

namespace DesignPatterns\Builder;

/**
 * Builder para construir emails de forma fluida
 *
 * Ejemplo de patrón Builder aplicado a la construcción de emails
 */
class EmailBuilder
{
    private ?string $from = null;
    private array $to = [];
    private array $cc = [];
    private array $bcc = [];
    private ?string $subject = null;
    private ?string $body = null;
    private string $bodyType = 'text';
    private array $attachments = [];
    private array $headers = [];
    private int $priority = 3; // 1=high, 3=normal, 5=low

    /**
     * Establece el remitente del email
     */
    public function from(string $email, ?string $name = null): self
    {
        $this->from = $name ? sprintf('%s <%s>', $name, $email) : $email;
        return $this;
    }

    /**
     * Añade un destinatario
     */
    public function to(string $email, ?string $name = null): self
    {
        $this->to[] = $name ? sprintf('%s <%s>', $name, $email) : $email;
        return $this;
    }

    /**
     * Añade un destinatario en copia (CC)
     */
    public function cc(string $email, ?string $name = null): self
    {
        $this->cc[] = $name ? sprintf('%s <%s>', $name, $email) : $email;
        return $this;
    }

    /**
     * Añade un destinatario en copia oculta (BCC)
     */
    public function bcc(string $email, ?string $name = null): self
    {
        $this->bcc[] = $name ? sprintf('%s <%s>', $name, $email) : $email;
        return $this;
    }

    /**
     * Establece el asunto del email
     */
    public function subject(string $subject): self
    {
        $this->subject = $subject;
        return $this;
    }

    /**
     * Establece el cuerpo del email como texto plano
     */
    public function textBody(string $body): self
    {
        $this->body = $body;
        $this->bodyType = 'text';
        return $this;
    }

    /**
     * Establece el cuerpo del email como HTML
     */
    public function htmlBody(string $body): self
    {
        $this->body = $body;
        $this->bodyType = 'html';
        return $this;
    }

    /**
     * Añade un archivo adjunto
     */
    public function attach(string $filePath, ?string $fileName = null): self
    {
        $this->attachments[] = [
            'path' => $filePath,
            'name' => $fileName ?? basename($filePath),
        ];
        return $this;
    }

    /**
     * Establece la prioridad del email
     */
    public function priority(int $priority): self
    {
        if ($priority < 1 || $priority > 5) {
            throw new \InvalidArgumentException('Priority must be between 1 and 5');
        }
        $this->priority = $priority;
        return $this;
    }

    /**
     * Añade un header personalizado
     */
    public function addHeader(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    /**
     * Valida que el email esté completo
     */
    private function validate(): void
    {
        if ($this->from === null) {
            throw new \RuntimeException('From address is required');
        }

        if (empty($this->to)) {
            throw new \RuntimeException('At least one recipient is required');
        }

        if ($this->subject === null) {
            throw new \RuntimeException('Subject is required');
        }

        if ($this->body === null) {
            throw new \RuntimeException('Body is required');
        }
    }

    /**
     * Construye el array de datos del email
     */
    public function build(): array
    {
        $this->validate();

        return [
            'from' => $this->from,
            'to' => $this->to,
            'cc' => $this->cc,
            'bcc' => $this->bcc,
            'subject' => $this->subject,
            'body' => $this->body,
            'bodyType' => $this->bodyType,
            'attachments' => $this->attachments,
            'headers' => $this->headers,
            'priority' => $this->priority,
        ];
    }

    /**
     * Envía el email (simulado para demostración)
     */
    public function send(): bool
    {
        $email = $this->build();

        echo "[EMAIL BUILDER] Enviando email...\n";
        echo "  From: {$email['from']}\n";
        echo "  To: " . implode(', ', $email['to']) . "\n";

        if (!empty($email['cc'])) {
            echo "  CC: " . implode(', ', $email['cc']) . "\n";
        }

        if (!empty($email['bcc'])) {
            echo "  BCC: " . implode(', ', $email['bcc']) . "\n";
        }

        echo "  Subject: {$email['subject']}\n";
        echo "  Body Type: {$email['bodyType']}\n";
        echo "  Priority: {$email['priority']}\n";

        if (!empty($email['attachments'])) {
            echo "  Attachments: " . count($email['attachments']) . "\n";
            foreach ($email['attachments'] as $attachment) {
                echo "    - {$attachment['name']}\n";
            }
        }

        echo "[EMAIL BUILDER] Email enviado correctamente\n";

        return true;
    }

    /**
     * Resetea el builder para construir un nuevo email
     */
    public function reset(): self
    {
        $this->from = null;
        $this->to = [];
        $this->cc = [];
        $this->bcc = [];
        $this->subject = null;
        $this->body = null;
        $this->bodyType = 'text';
        $this->attachments = [];
        $this->headers = [];
        $this->priority = 3;

        return $this;
    }
}
