<?php

namespace DesignPatterns\Observer;

/**
 * Servicio para registrar eventos de analytics - Versión simplificada para demostración
 *
 * En producción, esto enviaría datos a Google Analytics, Mixpanel, etc.
 */
class AnalyticsService
{
    /**
     * Registra un evento de analytics
     *
     * @param string $eventName
     * @param array<string, mixed> $data
     * @return void
     */
    public function track(string $eventName, array $data): void
    {
        echo "[ANALYTICS SERVICE] Registrando evento: {$eventName}\n";
        echo "[ANALYTICS SERVICE] Datos del evento:\n";

        foreach ($data as $key => $value) {
            $formattedValue = is_array($value) ? json_encode($value) : $value;
            echo "[ANALYTICS SERVICE]   - {$key}: {$formattedValue}\n";
        }

        echo "[ANALYTICS SERVICE] ✓ Evento registrado correctamente\n";
    }

    /**
     * Registra una conversión
     *
     * @param float $value
     * @param string $currency
     * @return void
     */
    public function trackConversion(float $value, string $currency = 'USD'): void
    {
        echo "[ANALYTICS SERVICE] Registrando conversión\n";
        echo "[ANALYTICS SERVICE] Valor: {$value} {$currency}\n";
        echo "[ANALYTICS SERVICE] ✓ Conversión registrada correctamente\n";
    }

    /**
     * Registra una página vista
     *
     * @param string $page
     * @param array<string, mixed> $data
     * @return void
     */
    public function trackPageView(string $page, array $data = []): void
    {
        echo "[ANALYTICS SERVICE] Registrando vista de página: {$page}\n";

        if (!empty($data)) {
            echo "[ANALYTICS SERVICE] Datos adicionales: " . json_encode($data) . "\n";
        }

        echo "[ANALYTICS SERVICE] ✓ Vista de página registrada correctamente\n";
    }
}
