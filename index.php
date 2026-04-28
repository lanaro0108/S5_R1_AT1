<?php
echo "<h1>Análise de Lucro</h1>";
echo "<h2>De acordo com o setor da empresa</h2>";

// Definimos o setor que queremos analisar
$setor = "Vendas";

// Escolher um nome melhor para o setor
switch ($setor) {
    case "TI":
        $nomeSetor = "Setor de Tecnologia";
        break;

    case "Vendas":
        $nomeSetor = "Setor de Vendas";
        break;

    case "Financeiro":
        $nomeSetor = "Setor Financeiro";
        break;

    default:
        // Se o setor não for nenhum dos acima, imprime uma mensagem genérica
        $nomeSetor = "Setor não identificado";
}

$nomeEmpresa = "Xpto Ltda";

$lucroTotal = 50000.00;
$despesasTotais = 30000.00;

// Compara lucro e despesas para ver se tá dando lucro, prejuízo ou empate
if ($lucroTotal > $despesasTotais) {
    echo "O $nomeSetor da empresa $nomeEmpresa é lucrativo.";
} elseif ($lucroTotal < $despesasTotais) {
    echo "O $nomeSetor da empresa $nomeEmpresa está com prejuízo.";
} else {
    echo "O $nomeSetor da empresa $nomeEmpresa está no zero a zero.";
}