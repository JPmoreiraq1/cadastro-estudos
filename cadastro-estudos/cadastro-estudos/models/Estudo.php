<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * Model Estudo
 * Representa um registro de estudo e contém os métodos
 * de acesso ao banco de dados (CRUD).
 */
class Estudo
{
    public ?int $id = null;
    public string $curso;
    public string $materia;
    public string $dataInicio;
    public ?string $dataFim;
    public int $progresso;

    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = Database::getConexao();
    }

    /**
     * Retorna todos os estudos cadastrados, do mais recente para o mais antigo.
     */
    public function listarTodos(): array
    {
        $sql = "SELECT * FROM estudos ORDER BY id DESC";
        $stmt = $this->conexao->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Busca um estudo específico pelo ID.
     */
    public function buscarPorId(int $id): ?array
    {
        $sql = "SELECT * FROM estudos WHERE id = :id LIMIT 1";
        $stmt = $this->conexao->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    /**
     * Insere um novo registro de estudo no banco.
     */
    public function criar(): bool
    {
        $sql = "INSERT INTO estudos (curso, materia, data_inicio, data_fim, progresso)
                VALUES (:curso, :materia, :data_inicio, :data_fim, :progresso)";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bindParam(':curso', $this->curso);
        $stmt->bindParam(':materia', $this->materia);
        $stmt->bindParam(':data_inicio', $this->dataInicio);
        $stmt->bindParam(':data_fim', $this->dataFim);
        $stmt->bindParam(':progresso', $this->progresso, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * Atualiza um registro de estudo existente.
     */
    public function atualizar(): bool
    {
        $sql = "UPDATE estudos
                SET curso = :curso,
                    materia = :materia,
                    data_inicio = :data_inicio,
                    data_fim = :data_fim,
                    progresso = :progresso
                WHERE id = :id";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bindParam(':curso', $this->curso);
        $stmt->bindParam(':materia', $this->materia);
        $stmt->bindParam(':data_inicio', $this->dataInicio);
        $stmt->bindParam(':data_fim', $this->dataFim);
        $stmt->bindParam(':progresso', $this->progresso, PDO::PARAM_INT);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * Remove um registro de estudo pelo ID.
     */
    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM estudos WHERE id = :id";
        $stmt = $this->conexao->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
