<?php

class Quarto
{
    private int $numero;
    private string $tipo;
    private float $preco;
    private string $disponivel;

    public function __construct($numero, $tipo, $preco, $disponivel)
    {
        $this->numero = $numero;
        $this->tipo = $tipo;
        $this->preco = $preco;
        $this->disponivel = $disponivel;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function getPreco()
    {
        return $this->preco;
    }

    public function getDisponivel()
    {
        return $this->disponivel;
    }

    public function setNumero($numero)
    {
        $this->numero = $numero;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function setPreco($preco)
    {
        $this->preco = $preco;
    }

    public function setDisponivel($disponivel)
    {
        $this->disponivel = $disponivel;
    }

    public function verificarDisponibilidade()
    {
        return $this->disponivel;
    }
}
?>