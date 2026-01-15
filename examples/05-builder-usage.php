<?php

use DesignPatterns\Builder\EmailBuilder;
use DesignPatterns\Builder\QueryBuilder;
use DesignPatterns\Builder\ReportBuilder;

require __DIR__ . '/../vendor/autoload.php';

echo "=================================================================\n";
echo "   DEMOSTRACION DEL PATRON BUILDER\n";
echo "   Construccion Fluida de Objetos Complejos\n";
echo "=================================================================\n\n";

// =================================================================
// EJEMPLO 1: QueryBuilder - Construccion de SQL Queries
// =================================================================
echo "=================================================================\n";
echo ">>> EJEMPLO 1: QueryBuilder\n";
echo "=================================================================\n\n";

echo "Construyendo query SQL compleja de forma fluida...\n\n";

$query = (new QueryBuilder())
    ->select('users.id', 'users.name', 'users.email', 'orders.total')
    ->from('users')
    ->join('orders', 'orders.user_id = users.id')
    ->where('users.status', '=', 'active')
    ->where('orders.total', '>', 100)
    ->groupBy('users.id')
    ->orderBy('orders.total', 'DESC')
    ->limit(10)
    ->offset(0);

echo "SQL generado:\n";
echo str_repeat('-', 65) . "\n";
echo $query->toSql() . "\n";
echo str_repeat('-', 65) . "\n\n";

echo "Parametros vinculados (prepared statements):\n";
foreach ($query->getBindings() as $key => $value) {
    echo "  {$key} => {$value}\n";
}
echo "\n";

echo "[OK] Query construida de forma segura con prepared statements\n";
echo "[OK] Protegida contra SQL Injection\n";
echo "[OK] Facil de leer y mantener\n\n";

// =================================================================
// EJEMPLO 2: QueryBuilder Simple
// =================================================================
echo "=================================================================\n";
echo ">>> EJEMPLO 2: QueryBuilder Simple\n";
echo "=================================================================\n\n";

$simpleQuery = (new QueryBuilder())
    ->select('name', 'email')
    ->from('users')
    ->where('status', '=', 'active')
    ->orderBy('name', 'ASC')
    ->limit(5);

echo "SQL generado (simple):\n";
echo str_repeat('-', 65) . "\n";
echo $simpleQuery->toSql() . "\n";
echo str_repeat('-', 65) . "\n\n";

// =================================================================
// EJEMPLO 3: EmailBuilder - Construccion de Emails
// =================================================================
echo "=================================================================\n";
echo ">>> EJEMPLO 3: EmailBuilder\n";
echo "=================================================================\n\n";

echo "Construyendo email con multiples destinatarios y adjuntos...\n\n";

$email = (new EmailBuilder())
    ->from('noreply@miapp.com', 'Mi Aplicacion')
    ->to('cliente@example.com', 'Juan Perez')
    ->to('otro@example.com')
    ->cc('manager@example.com', 'Manager')
    ->subject('Reporte Mensual de Ventas')
    ->htmlBody('<h1>Reporte de Ventas</h1><p>Adjunto encontrara el reporte del mes.</p>')
    ->attach('/reports/ventas_enero.pdf', 'ventas_enero.pdf')
    ->attach('/reports/grafico.png', 'grafico.png')
    ->priority(1); // Alta prioridad

echo "Enviando email...\n\n";
$email->send();

echo "\n[OK] Email construido y enviado correctamente\n";
echo "[OK] Interfaz fluida facilita la construccion\n\n";

// =================================================================
// EJEMPLO 4: EmailBuilder Simple
// =================================================================
echo "=================================================================\n";
echo ">>> EJEMPLO 4: EmailBuilder Simple (texto plano)\n";
echo "=================================================================\n\n";

$simpleEmail = (new EmailBuilder())
    ->from('notify@miapp.com')
    ->to('user@example.com')
    ->subject('Confirmacion de registro')
    ->textBody('Gracias por registrarte. Tu cuenta ha sido activada.')
    ->priority(3); // Prioridad normal

echo "Enviando email simple...\n\n";
$simpleEmail->send();

echo "\n";

// =================================================================
// EJEMPLO 5: ReportBuilder - Construccion de Reportes
// =================================================================
echo "=================================================================\n";
echo ">>> EJEMPLO 5: ReportBuilder\n";
echo "=================================================================\n\n";

echo "Construyendo reporte complejo con graficos...\n\n";

$report = (new ReportBuilder())
    ->title('Reporte de Ventas Q1 2024')
    ->description('Analisis detallado de ventas del primer trimestre')
    ->dateRange('2024-01-01', '2024-03-31')
    ->columns('fecha', 'producto', 'cantidad', 'total')
    ->addFilter('categoria', '=', 'Electronica')
    ->addFilter('total', '>', 1000)
    ->withData([
        ['fecha' => '2024-01-15', 'producto' => 'Laptop', 'cantidad' => 5, 'total' => 7500],
        ['fecha' => '2024-02-20', 'producto' => 'Monitor', 'cantidad' => 10, 'total' => 3000],
        ['fecha' => '2024-03-10', 'producto' => 'Teclado', 'cantidad' => 20, 'total' => 2000],
    ])
    ->addSection('Resumen Ejecutivo', 'Las ventas del Q1 superaron las expectativas en un 15%')
    ->addSection('Analisis de Productos', 'Los laptops fueron el producto mas vendido')
    ->format('pdf')
    ->orientation('landscape')
    ->includeChart('bar');

echo "Generando reporte...\n\n";
$fileName = $report->generate();

echo "\n[OK] Reporte generado: {$fileName}\n";
echo "[OK] Incluye graficos, filtros y multiples secciones\n\n";

// =================================================================
// EJEMPLO 6: ReportBuilder Simple (CSV)
// =================================================================
echo "=================================================================\n";
echo ">>> EJEMPLO 6: ReportBuilder Simple (CSV)\n";
echo "=================================================================\n\n";

$csvReport = (new ReportBuilder())
    ->title('Usuarios Activos')
    ->columns('id', 'nombre', 'email', 'fecha_registro')
    ->withData([
        ['id' => 1, 'nombre' => 'Juan', 'email' => 'juan@test.com', 'fecha_registro' => '2024-01-10'],
        ['id' => 2, 'nombre' => 'Maria', 'email' => 'maria@test.com', 'fecha_registro' => '2024-01-15'],
        ['id' => 3, 'nombre' => 'Pedro', 'email' => 'pedro@test.com', 'fecha_registro' => '2024-01-20'],
    ])
    ->format('csv');

echo "Generando reporte CSV...\n\n";
$csvFileName = $csvReport->generate();

echo "\n[OK] Reporte CSV generado: {$csvFileName}\n\n";

// =================================================================
// RESUMEN
// =================================================================
echo "=================================================================\n";
echo "[OK] DEMOSTRACION COMPLETADA\n";
echo "=================================================================\n\n";

echo "[CONCEPTOS] Conceptos demostrados:\n\n";
echo "1. [OK] Fluent Interface (method chaining)\n";
echo "2. [OK] Construccion paso a paso de objetos complejos\n";
echo "3. [OK] Separacion entre construccion y representacion\n";
echo "4. [OK] Validacion durante la construccion\n";
echo "5. [OK] Reutilizacion del builder (reset)\n";
echo "6. [OK] Diferentes builders para diferentes propositos\n\n";

echo "[VENTAJAS] Ventajas del patron Builder:\n\n";
echo "  * Codigo mas legible y facil de mantener\n";
echo "  * Construccion paso a paso con validacion\n";
echo "  * Flexibilidad para crear diferentes representaciones\n";
echo "  * Evita constructores con muchos parametros\n";
echo "  * Inmutabilidad del objeto construido\n";
echo "  * Facilita testing y debugging\n\n";

echo "[CASOS DE USO] Cuando usar Builder:\n\n";
echo "  * Objetos con muchas propiedades opcionales\n";
echo "  * Construccion compleja con multiples pasos\n";
echo "  * Necesidad de validacion durante la construccion\n";
echo "  * Diferentes representaciones del mismo objeto\n";
echo "  * Construccion de objetos inmutables\n\n";

echo "=================================================================\n";
