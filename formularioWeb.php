<!DOCTYPE html> 
<html lang="pt-BR"> 
<head> 
        <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <meta http-equiv="X-UA-Compatible" content="ie=edge"> 
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css"> 
<title>Madeira e Cia Ltda</title> 
</head> 
<body> 
    <div class="w3-container w3-card-4 w3-white w3-margin w3-padding" style="max-width: 600px; margin: auto !important;"> 
        <h2 class="w3-text-teal">Madeira e Cia - Compra</h2> 
    <form method="post" action="formularioWebAction.php"> 
        <label class="w3-text-teal"><b>Nome do Usuário</b></label> 
        <input class="w3-input w3-border w3-light-grey" name="txtNome" type="text" required> 
        <label class="w3-text-teal"><b>Valor da Compra</b></label> 
        <input class="w3-input w3-border w3-light-grey" name="txtValorCompra" type="number" step="0.01" min="0" required> 
        <label class="w3-text-teal"><b>Escolha a Forma de Pagamento:</b></label> 
        <select class="w3-input w3-border w3-light-grey" id="FormaPagamento" name = "cmbPag"> 
            <option value="Depósito">Depósito</option>
            <option value="Boleto">Boleto</option> 
            <option value="Cartão de crédito">Cartão de crédito</option>
        </select> 
        <br> 
        <button class="w3-btn w3-blue-grey">Enviar</button> 
    </form> 
    </div>
</body> 
</html>