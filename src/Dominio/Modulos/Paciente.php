<?php

namespace Luizlins\Projeto01\Dominio\Modulos;

use DateTimeImmutable;

class Paciente {

    function __construct(
        private ?int $id,
        private string $cpf,
        private string $nome,
        private string $telefone,
        private DateTimeImmutable $dataNascimento
    ) {}

    public function recuperarId(): null|int
    {
        return $this->id;
    }

    public function definirId(int $id)
    {
        $this->id = $id;
    }
    
    public function recuperarNome()
    {
        return strtoupper($this->nome);
    }
    
    public function recuperarCpf()
    {
        return $this->cpf;
    }
    public function recuperarTelefone()
    {
        return $this->telefone;
    }
    public function recuperardataNascimento(): \DateTimeImmutable
{
    return $this->dataNascimento;
}

}