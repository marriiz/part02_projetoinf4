<?php

require_once "Quarto.php";
require_once "Hospede.php";
require_once "Reserva.php";

$quarto = new Quarto(101, "Luxo", 450.00, "Sim");
$hospede = new Hospede("Carlos Silva", "42999999999");
$formapagamento = new FormaPagamento(450.00, "Cartão");
$reserva = new Reserva(
    "2026-06-10", 
    "2026-06-15",
    $hospede,
    $formapagamento,
    $quarto
);
$reserva->imprimir();
?>