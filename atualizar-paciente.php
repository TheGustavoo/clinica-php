<?php

use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioPaciente;

require_once "vendor/autoload.php";

$dataNascimento = new DateTimeImmutable("2000-08-30");

$paciente = new Paciente(2, "470.798.003.15", "Guilherme Gabriel", "(86)99589-1733", $dataNascimento);

$pdoPaciente = new RepositorioPaciente();
$resposta = $pdoPaciente->atualizar($paciente);

var_dump($resposta);