<?php
require_once "Hospede.php";
require_once "Quarto.php";
class Reserva
{
    private string $dataCheckin;
    private string $dataCheckout;
    private Hospede $hospede;
    private FormaPagamento $pagamento;
    private Quarto $quarto;
    private float $valor;

    public function __construct(
        $dataCheckin,
        $dataCheckout,
        Hospede $hospede,
        FormaPagamento $pagamento,
        Quarto $quarto,
        $valor
    ) {
        $this->dataCheckin = $dataCheckin;
        $this->dataCheckout = $dataCheckout;
        $this->hospede = $hospede;
        $this->pagamento = $pagamento;
        $this->quarto = $quarto;
        $this->valor = $valor;
    }

    public function imprimir()
    {
        echo "<pre>";
        echo "Reserva:\n";
        echo "Check-in: {$this->dataCheckin}\n";
        echo "Check-out: {$this->dataCheckout}\n";
        echo "Hóspede: {$this->hospede->getNome()}\n";
        echo "Telefone: {$this->hospede->getTelefone()}\n";
        echo "Quarto: {$this->quarto->getNumero()} - {$this->quarto->getTipo()}\n";
        echo "Valor: R$" . number_format($this->valor, 2, ',', '.') . "\n";
        echo $this->pagamento->processarPagamento($this->valor);
        echo "</pre>";
    }
}
?>