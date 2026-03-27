<?php

use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioPaciente;

require_once "vendor/autoload.php";

$stmtPaciente = new RepositorioPaciente();
$resposta = $stmtPaciente->listar();

var_dump($resposta);