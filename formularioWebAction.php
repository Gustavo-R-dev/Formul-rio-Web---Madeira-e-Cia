<!DOCTYPE html> 
<html lang="pt-BR"> 
<head> 
<meta charset="UTF-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<meta http-equiv="X-UA-Compatible" content="ie=edge"> 
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css"> 
<title>Resumo do Pedido</title> 
</head> 
<body> 
<div class="w3-container w3-card-4 w3-white w3-margin w3-padding" style="max-width: 1240px; margin: auto !important;"> 
    <h2 class="w3-text-teal">Resumo da Compra</h2> 
<h2>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["txtNome"];
    $valorCompra = $_POST["txtValorCompra"];
    $formaPagamento = $_POST["cmbPag"];
    $desconto = 0;
    $valorFinal = 0;

    $valorCompraFormatado = number_format((float)$valorCompra, 2, ',', '.');

    if ($formaPagamento == "Cartão de crédito") {
        $desconto = 0;
        $mensagem = "Olá $nome, sua compra de R$ $valorCompraFormatado foi realizada com cartão de crédito. O valor final da compra será R$ $valorCompraFormatado.";
    } elseif ($formaPagamento == "Boleto") {
        $desconto = $valorCompra * 0.08;
        $descontoFormatado = number_format((float)$desconto, 2, ',', '.');
        $valorFinal = $valorCompra - $desconto;
        $valorFinalFormatado = number_format((float)$valorFinal, 2, ',', '.');
        $mensagem = "Olá $nome, sua compra de R$ $valorCompraFormatado foi realizada com boleto. Seu desconto é de R$ $descontoFormatado. O valor da compra com desconto será R$ $valorFinalFormatado.";
    } elseif ($formaPagamento == "Depósito") {
        $desconto = $valorCompra * 0.1;
        $descontoFormatado = number_format((float)$desconto, 2, ',', '.');
        $valorFinal = $valorCompra - $desconto;
        $valorFinalFormatado = number_format((float)$valorFinal, 2, ',', '.');
        $mensagem = "Olá $nome, sua compra de R$ $valorCompraFormatado foi realizada com depósito. Seu desconto é de R$ $descontoFormatado. O valor da compra com desconto será R$ $valorFinalFormatado.";
    } else {
        $mensagem = "Forma de pagamento inválida.";
    }

    echo "<div class='w3-panel w3-teal w3-padding'>$mensagem</div>";
}
?>
</h2>
</div> 
</body> 
</html>
<!--COMENTÁRIO REFLEXIVO:
    1. Identificação dos Erros:
       Analisando o código original, identifiquei dois erros de lógica: as taxas de
       desconto estavam invertidas com boleto aplicando 10% e depósito 8% e o cálculo 
       do valor final com desconto subtraído não era efetuado e nem exibido na mensagem.

    2. Correção da Lógica:
       Ajustei os percentuais corretos no PHP colocando 0.08 para boleto e 0.10 para o depósito.
       Adicionei a variável $valorFinal para calcular a diferença: $valorCompra - $desconto, 
       e utilizei a função number_format() para formatar todas as saídas no padrão 
       monetário brasileiro com as duas casas decimais com vírgula.

    3. Integração e Interface:
       No formulário HTML, foi mantida a estrutura com W3.CSS para um layout limpo e
       responsivo, ajustando o atributo step="0.01" no input numérico para permitir a 
       entrada precisa de valores decimais.
-->