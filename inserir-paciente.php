<?php

use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioPaciente;

require_once "vendor/autoload.php";

$dataNascimento = new DateTimeImmutable("2006-03-20");

$paciente = new Paciente(null, "CPF 083.433.593-07", "Gustavo Willian", "(86)99424-7546", $dataNascimento );

$pdoPaciente = new RepositorioPaciente();
$resposta = $pdoPaciente->inserir($paciente);

var_dump($resposta);