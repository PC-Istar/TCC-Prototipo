<?php

class Sistema{
    private $umidade;
    private $temperatura;

    public function __construct( $umidade,  $temperatura){$this->umidade = $umidade;$this->temperatura = $temperatura;}
	public function getUmidade() {return $this->umidade;}

	public function getTemperatura() {return $this->temperatura;}

	public function setUmidade( $umidade): void {$this->umidade = $umidade;}

	public function setTemperatura( $temperatura): void {$this->temperatura = $temperatura;}

    public function exibirUmidade(){
        echo"--- Exibir Umidade ---<br>";
        echo "{$this->getUmidade()}";
    }
    public function exibirTemperatura(){
        echo"--- Exibir Temperatura ---<br>";
        echo "{$this->getTemperatura()}";
    }
    public function calculoHs() {
        echo "--- Umidade absoluta Saturada ---<br>";
        $resultado = $this->getUmidade() / ($this->getTemperatura() * $this->getTemperatura() * $this->getTemperatura());
        echo "Resultado: " . $resultado . "<br>";
    }
}