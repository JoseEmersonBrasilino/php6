<?php
// controllers/BookController.php

class BookController {
    
    // 1. Listar livros
    public function index() {
        return Book::all();
    }

    // 2. Criar livro (Guardar dados)
    public function store($dados) {
        if (empty($dados['titulo']) || empty($dados['autor'])) {
            return "Erro: Preencha todos os campos!";
        }

        $novoLivro = [
            'titulo' => $dados['titulo'],
            'autor'  => $dados['autor'],
            'ano'    => $dados['ano']
        ];

        return "Sucesso! O livro '" . $novoLivro['titulo'] . "' foi cadastrado.";
    }

    // 3. Deletar livro
    public function delete($id) {
        return "Livro com ID $id foi excluído com sucesso!";
    }
} // <--- Esta chave fecha a classe por último!
?>