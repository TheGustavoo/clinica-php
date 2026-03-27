<?php

namespace Luizlins\Projeto01\Infraestrutura\Repositorios;

use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Dominio\Repositorios\RepositorioPacienteInterface;
use Luizlins\Projeto01\Infraestrutura\Persistencia\FabricaConexao;
use PDO;
use PDOStatement;
use DateTimeImmutable;

class RepositorioPaciente implements RepositorioPacienteInterface
{
    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = FabricaConexao::criarConexao();
    }

    public function listar(): array
    {
        $sqlQuery = "SELECT * FROM pacientes;";
        $stmt = $this->conexao->query($sqlQuery);

        return $this->hidratacao($stmt);
    }

    public function inserir(Paciente $paciente): bool
    {
        // Corrigido: nomes das colunas conforme o sql.php
        $inserirQuery = "INSERT INTO pacientes (
            cpf, 
            nome, 
            telefone,
            data_nascimento
        ) VALUES (
            :cpf, 
            :nome, 
            :telefone,
            :data_nascimento
        );";
        
        $stmt = $this->conexao->prepare($inserirQuery);

        // Corrigido: usando $paciente (não $medico) e formatando a data
        $sucesso = $stmt->execute([
            ':cpf' => $paciente->recuperarCpf(),
            ':nome' => $paciente->recuperarNome(),
            ':telefone' => $paciente->recuperarTelefone(),
            ':data_nascimento' => $paciente->recuperardataNascimento()->format('Y-m-d'),
        ]);

        if ($sucesso) {
            $paciente->definirId($this->conexao->lastInsertId());
        }

        return $sucesso;
    }

    public function deletar(Paciente $paciente): bool
    {
        $stmt = $this->conexao->prepare("DELETE FROM pacientes WHERE id = ?;");
        $stmt->bindValue(1, $paciente->recuperarId(), PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    public function atualizar(Paciente $paciente): bool
    {
        // Corrigido: Adicionado vírgulas e nomes de colunas corretos
        $atualizarQuery = "UPDATE pacientes 
                            SET 
                                cpf = :cpf, 
                                nome = :nome, 
                                telefone = :telefone, 
                                data_nascimento = :data_nascimento 
                            WHERE 
                                id = :id;";
        
        $stmt = $this->conexao->prepare($atualizarQuery);
        $stmt->bindValue(':cpf', $paciente->recuperarCpf());
        $stmt->bindValue(':nome', $paciente->recuperarNome());
        $stmt->bindValue(':telefone', $paciente->recuperarTelefone());
        $stmt->bindValue(':data_nascimento', $paciente->recuperarDataNascimento()->format('Y-m-d'));
        $stmt->bindValue(':id', $paciente->recuperarId(), PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function recuperar(Paciente $paciente): bool
    {
        return false; // Implementar se necessário
    }

    private function hidratacao(PDOStatement $stmt): array
    {
        $listaDadosPacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $listaPacientes = [];

        foreach($listaDadosPacientes as $dado) {
            // Importante: Convertendo a string do banco de volta para DateTimeImmutable
            $listaPacientes[] = new Paciente(
                $dado['id'],
                $dado['cpf'],
                $dado['nome'],
                $dado['telefone'],
                new DateTimeImmutable($dado['data_nascimento'])
            );
        }

        return $listaPacientes;
    }
}