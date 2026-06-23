<?php

require_once "Quarto.php";
require_once "Hospede.php";
require_once "PagamentoCartao.php";
require_once "PagamentoPix.php";
require_once "Reserva.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $hospede = new Hospede(
        $_POST["nome"],
        $_POST["telefone"]
    );

    $quarto = new Quarto(
        $_POST["numero"],
        $_POST["tipo"],
        $_POST["preco"],
        "Sim"
    );

    if ($_POST["metodo"] == "cartao") {
        $pagamento = new PagamentoCartao();
    } else {
        $pagamento = new PagamentoPix();
    }

    $reserva = new Reserva(
        $_POST["checkin"],
        $_POST["checkout"],
        $hospede,
        $pagamento,
        $quarto,
        $_POST["valor"]
    );

    $reserva->imprimir();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Reserva de Hotel</title>
    <style>
        body {
            font-family: Arial;
            margin: 30px;
        }
        form {
            width: 400px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }
        button {
            width: 100%;
            padding: 10px;
        }
    </style>
</head>

<body>

<h1>Reservas</h1>

<form method="POST">

    <h3>Hóspede</h3>
    <input type="text" name="nome" placeholder="Nome" required>
    <input type="text" name="telefone" placeholder="Telefone" required>

    <h3>Quarto</h3>
    <input type="number" name="numero" placeholder="Número do quarto" required>
    <input type="text" name="tipo" placeholder="Tipo do quarto" required>
    <input type="number" step="0.01" name="preco" placeholder="Preço" required>

    <h3>Reserva</h3>
    <input type="date" name="checkin" required>
    <input type="date" name="checkout" required>

    <h3>Pagamento</h3>
    <input type="number" step="0.01" name="valor" placeholder="Valor" required>

    <select name="metodo" required>
        <option value="">Selecione o método</option>
        <option value="cartao">Cartão</option>
        <option value="pix">PIX</option>
    </select>

    <button type="submit">Reservar</button>

</form>

</body>
</html>