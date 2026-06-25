<?php
require_once __DIR__ . '/../models/Estudo.php';

/**
 * Controller responsável por orquestrar as ações de CRUD
 * entre a View e o Model Estudo.
 */
class EstudoController
{
    private Estudo $estudoModel;

    public function __construct()
    {
        $this->estudoModel = new Estudo();
    }

    /**
     * Lista todos os estudos cadastrados (página inicial).
     */
    public function index(): void
    {
        $estudos = $this->estudoModel->listarTodos();
        require __DIR__ . '/../views/estudos/index.php';
    }

    /**
     * Exibe o formulário de cadastro de um novo estudo.
     */
    public function criar(): void
    {
        require __DIR__ . '/../views/estudos/criar.php';
    }

    /**
     * Recebe os dados do formulário e salva um novo estudo no banco.
     */
    public function salvar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?acao=criar');
            exit;
        }

        $erros = $this->validar($_POST);

        if (!empty($erros)) {
            $dados = $_POST;
            require __DIR__ . '/../views/estudos/criar.php';
            return;
        }

        $this->estudoModel->curso      = trim($_POST['curso']);
        $this->estudoModel->materia    = trim($_POST['materia']);
        $this->estudoModel->dataInicio = $_POST['data_inicio'];
        $this->estudoModel->dataFim    = !empty($_POST['data_fim']) ? $_POST['data_fim'] : null;
        $this->estudoModel->progresso  = (int) $_POST['progresso'];

        $this->estudoModel->criar();

        header('Location: index.php?msg=criado');
        exit;
    }

    /**
     * Exibe o formulário de edição preenchido com os dados de um estudo.
     */
    public function editar(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $estudo = $this->estudoModel->buscarPorId($id);

        if (!$estudo) {
            header('Location: index.php?msg=nao_encontrado');
            exit;
        }

        require __DIR__ . '/../views/estudos/editar.php';
    }

    /**
     * Recebe os dados do formulário de edição e atualiza o registro no banco.
     */
    public function atualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $erros = $this->validar($_POST);
        $id = (int) $_POST['id'];

        if (!empty($erros)) {
            $estudo = $_POST;
            require __DIR__ . '/../views/estudos/editar.php';
            return;
        }

        $this->estudoModel->id         = $id;
        $this->estudoModel->curso      = trim($_POST['curso']);
        $this->estudoModel->materia    = trim($_POST['materia']);
        $this->estudoModel->dataInicio = $_POST['data_inicio'];
        $this->estudoModel->dataFim    = !empty($_POST['data_fim']) ? $_POST['data_fim'] : null;
        $this->estudoModel->progresso  = (int) $_POST['progresso'];

        $this->estudoModel->atualizar();

        header('Location: index.php?msg=atualizado');
        exit;
    }

    /**
     * Exclui um estudo pelo ID.
     */
    public function excluir(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $this->estudoModel->excluir($id);
        }

        header('Location: index.php?msg=excluido');
        exit;
    }

    /**
     * Validação simples dos dados recebidos do formulário.
     */
    private function validar(array $dados): array
    {
        $erros = [];

        if (empty($dados['curso'])) {
            $erros[] = 'O campo Curso é obrigatório.';
        }

        if (empty($dados['materia'])) {
            $erros[] = 'O campo Matéria é obrigatório.';
        }

        if (empty($dados['data_inicio'])) {
            $erros[] = 'A Data de Início é obrigatória.';
        }

        if (!isset($dados['progresso']) || $dados['progresso'] === '') {
            $erros[] = 'O Progresso é obrigatório.';
        } elseif ($dados['progresso'] < 0 || $dados['progresso'] > 100) {
            $erros[] = 'O Progresso deve ser um valor entre 0 e 100.';
        }

        if (!empty($dados['data_fim']) && !empty($dados['data_inicio'])) {
            if ($dados['data_fim'] < $dados['data_inicio']) {
                $erros[] = 'A Data de Fim não pode ser anterior à Data de Início.';
            }
        }

        return $erros;
    }
}
