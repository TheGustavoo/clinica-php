<?php

namespace Luizlins\Projeto01\Dominio\Modulos;

use Luizlins\Projeto01\Dominio\Modulos\Medico;
use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use DateTimeImmutable;

class Consulta {
    public function __construct(
        private Medico $medico,
        private Paciente $paciente,
        private DateTimeImmutable $data,
        private float $valor
    ) {}

    #pedir pra AI criar essa função pra facilitar a leitura ao executar o index.php

    public function resumoDaConsulta(): string
{
    return sprintf(
        "--- COMPROVANTE DE AGENDAMENTO ---\n" .
        "Médico: %s (%s)\n" .
        "Paciente: %s\n" .
        "Data/Hora: %s\n" .
        "Valor: R$ %.2f\n" .
        "-----------------------------------",
        $this->medico->recuperarNome(),
        $this->medico->recuperarEspecialidade(), // Verifique se esse método existe!
        $this->paciente->recuperarNome(),
        $this->data->format('d/m/Y H:i'),
        $this->valor
    );
}

    // Dica: depois você pode criar os métodos recuperar aqui também!
}