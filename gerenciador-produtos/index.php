<?php
include_once './app/controllers/ProdutoController.php';

$acao = isset($_GET['acao']) ? $_GET['acao'] : 'index';
$id = isset($_GET['id']) ? $_GET['id'] : null;

$controller = new ProdutoController();

switch ($acao) {
    case 'index':
        $controller->index();
        break;
    case 'criar':
        $controller->criar();
        break;
    case 'editar':
        $controller->editar($id);
        break;
    case 'deletar':
        $controller->deletar($id);
        break;
    default:
        $controller->index();
        break;
}