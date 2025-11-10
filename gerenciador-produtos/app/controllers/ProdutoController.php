<?php
include_once './config/database.php';
include_once './app/models/Produto.php';

class ProdutoController {
    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        $produto = new Produto($db);
        $stmt = $produto->ler();
        include './app/views/produtos/index.php';
    }

    public function criar() {
        if ($_POST) {
            $database = new Database();
            $db = $database->getConnection();
            $produto = new Produto($db);
            $produto->nome = $_POST['nome'];
            $produto->preco = $_POST['preco'];
            $produto->categoria = $_POST['categoria'];
            if ($produto->criar()) {
                header("Location: index.php");
                exit();
            }
        }
        include './app/views/produtos/criar.php';
    }

    public function editar($id) {
        $database = new Database();
        $db = $database->getConnection();
        $produto = new Produto($db);

        if ($_POST) {
            $produto->id = $id;
            $produto->nome = $_POST['nome'];
            $produto->preco = $_POST['preco'];
            $produto->categoria = $_POST['categoria'];
            if ($produto->atualizar()) {
                header("Location: index.php");
                exit();
            }
        } else {
            $produto->id = $id;
            $produto->lerUm();
            include './app/views/produtos/editar.php';
        }
    }

    public function deletar($id) {
        $database = new Database();
        $db = $database->getConnection();
        $produto = new Produto($db);
        $produto->id = $id;
        if ($produto->deletar()) {
            header("Location: index.php");
            exit();
        }
    }
}