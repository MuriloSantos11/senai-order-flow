<?php

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Teste do problema N+1 com DB::listen
echo "=== Teste 4: Auditoria do Problema N+1 com DB::listen ===\n";
DB::listen(function($query) {
    echo "Query: {$query->sql}\n";
    echo "Bindings: " . json_encode($query->bindings) . "\n\n";
});

echo "Carregando pedidos com Eager Loading (with()...\n";
$pedidos = App\Models\Pedido::with(['cliente', 'produtos'])->get();
echo "Total de pedidos carregados: " . count($pedidos) . "\n";

echo "\n=== Fim do teste ===\n";