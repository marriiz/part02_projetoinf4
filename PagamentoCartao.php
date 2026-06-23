<?php
   require_once "FormaPagamento.php";
    class PagamentoCartao implements FormaPagamento
    {
     public function processarPagamento()
        {
            return "Pagamento de R$" . $valor . " realizado com CARTÃO";
        }
    }
?>