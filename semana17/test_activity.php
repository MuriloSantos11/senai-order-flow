<?php

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Teste 1: Relacionamento 1:1
echo "=== Teste 1: Relacionamento 1:1 ===\n";
$c = App\Models\Cliente::first();
echo "Cliente: " . $c->razao_social . "\n";
echo "Limite de credito: " . $c->perfilFinanceiro->limite_credito . "\n\n";

// Teste 2: Relacionamento N:N com Tabela Pivô
echo "=== Teste 2: Relacionamento N:N ===\n";
$p = App\Models\Pedido::first();
echo "Pedido: " . $p->numero_pedido . "\n";
$prod = $p->produtos->first();
echo "Produto: " . $prod->nome . "\n";
echo "Quantidade no pivô: " . $prod->pivot->quantidade . "\n";
echo "Preço unitário no pivô: " . $prod->pivot->preco_unitario . "\n\n";

// Teste 3: Escopos Locais
echo "=== Teste 3: Escopos Locais ===\n";
$aprovados = App\Models\Pedido::aprovados()->count();
echo "Pedidos aprovados: " . $aprovados . "\n";
$recentes = App\Models\Pedido::recentes()->limit(3)->get();
echo "Ultimos pedidos:\n";
foreach ($recentes as $ped) {
    echo " - " . $ped->numero_pedido . " (" . $ped->status . ")\n";
}
echo "\n";

// Teste 4: Eager Loading (prova do fim do N+1)
echo "=== Teste 4: Eager Loading ===\n";
$pedidos = App\Models\Pedido::with(['cliente', 'produtos'])->get();
echo "Quantidade de pedidos carregados: " . count($pedidos) . "\n";
foreach ($pedidos as $ped) {
    echo "Pedido {$ped->numero_pedido} - Cliente: " . $ped->cliente->razao_social . " - Itens: " . $ped->produtos->count() . "\n";
}

echo "\n=== Todos os testes concluídos ===\n";