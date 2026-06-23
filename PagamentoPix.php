<?php
    require_once "FormaPagamento.php";
    class PagamentoPix implements FormaPagamento
    {
        public function processarPagamento()
        {
            return "Pagamento de R$" . $valor . " realizado com PIX";
        }
    }
?>