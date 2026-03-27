<?php

use Luizlins\Projeto01\Dominio\Modulos\Medico;
use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Dominio\Modulos\Consulta;
use Luizlins\Projeto01\Infraestrutura\Configuracoes\Telefone;

require_once "./vendor/autoload.php";

$medico = new Medico(
    null,
    "CRM/PI 24546",
    "Luiz Lins",
    "Oftomologista"
);



$dataNascimento = new DateTimeImmutable("1985-10-27");
$paciente = new Paciente(
    null,
    "006 237 863 54",
    "Maria Antonia",
    "86999920976",
    $dataNascimento
);

$dataConsulta = new DateTimeImmutable("2026-03-01 13:00"); 
$consulta = new Consulta(
    $medico,
    $paciente,
    $dataConsulta,
    400.00
);


#Esta chamando a função criada para facilitar a leitura ao executar o index.php
echo $consulta->resumoDaConsulta();