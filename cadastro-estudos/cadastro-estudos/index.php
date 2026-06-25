<?php
/**
 * Front Controller / Roteador simples.
 * Todas as requisições passam por aqui e são direcionadas
 * para a ação correta do EstudoController, de acordo com
 * o parâmetro "acao" recebido na URL.
 */

require_once __DIR__ . '/controllers/EstudoController.php';

$controller = new EstudoController();

$acao = $_GET['acao'] ?? 'index';

switch ($acao) {
    case 'index':
        $controller->index();
        break;

    case 'criar':
        $controller->criar();
        break;

    case 'salvar':
        $controller->salvar();
        break;

    case 'editar':
        $controller->editar();
        break;

    case 'atualizar':
        $controller->atualizar();
        break;

    case 'excluir':
        $controller->excluir();
        break;

    default:
        http_response_code(404);
        echo 'Página não encontrada.';
        break;
}
