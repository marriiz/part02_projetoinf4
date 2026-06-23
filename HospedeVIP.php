<?php
    require_once "Hospede.php";
    class HospedeVIP extends Hospede
    {
     private string $servicoExtra;

        public function solicitarServicoExtra($servico)
        {
         $this->servicoExtra = $servico;
        }

        public function getServicoExtra()
        {
            return $this->servicoExtra;
        }
    }
?>