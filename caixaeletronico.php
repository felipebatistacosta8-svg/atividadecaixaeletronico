<?php

$saldo = 0.0;
$extrato = "";

echo "--- BEM-VINDO AO BANCO IF ---\n";

while (true) {
    echo "\nO que voce deseja fazer?\n";
    echo "1 - Depositar\n";
    echo "2 - Sacar\n";
    echo "3 - Extrato\n";
    echo "4 - Sair\n";
    
    $opcao = readline("Escolha uma opcao: ");

    if ($opcao == "1") {
        $valor = (float) readline("Digite o valor do deposito: R$ ");
        
        if ($valor > 0) {
            $saldo += $valor;
            $extrato .= "Deposito: R$ " . number_format($valor, 2, ',', '.') . "\n";
            echo "Deposito realizado!\n";
        } else {
            echo "Valor invalido!\n";
        }

    } elseif ($opcao == "2") {
        $valor = (float) readline("Digite o valor do saque: R$ ");
        
        if ($valor > $saldo) {
            echo "Erro! Saldo insuficiente.\n";
        } elseif ($valor <= 0) {
            echo "Valor invalido!\n";
        } else {
            $saldo -= $valor;
            $extrato .= "Saque: R$ " . number_format($valor, 2, ',', '.') . "\n";
            echo "Saque realizado com sucesso!\n";
        }

    } elseif ($opcao == "3") {
        echo "\n========== EXTRATO ==========\n";
        if (empty($extrato)) {
            echo "Sem movimentacoes.\n";
        } else {
            echo $extrato;
        }
        echo "Saldo atual: R$ " . number_format($saldo, 2, ',', '.') . "\n";
        echo "==============================\n";

    } elseif ($opcao == "4") {
        echo "Saindo... Ate mais!\n";
        break;

    } else {
        echo "Opcao invalida!\n";
    }
}