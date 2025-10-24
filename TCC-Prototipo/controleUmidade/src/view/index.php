<?php
require_once '../model/Gerente.php';
require_once '../model/Funcionario.php';
require_once '../model/Sistema.php';

echo"<hr>";

$gerente = new Gerente("João", "joao@empresa.com", "senha123", 101);
echo "Gerente: " . $gerente->getNome() . " | Código: " . $gerente->getNumCodGerente() . "<br>";
$gerente->logar();
$gerente->cadastrar();
$gerente->monitorar();

echo "<hr>";

echo "<hr>";

$func = new Funcionario(202, "Maria", "maria@empresa.com", "abcd1234");
echo "Funcionário: " . $func->getNome() . " | Código: " . $func->getNumCodFunc() . "<br>";
$func->logar();
$func->monitorar();

echo "<hr>";

$sistema = new Sistema(65, 28); 
$sistema->exibirUmidade();
echo "<br>";
$sistema->exibirTemperatura();
echo "<br>";
$sistema->calculoHs();