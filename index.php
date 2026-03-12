<?php
// 1. Importar as peças
require_once __DIR__ . '/models/Book.php';
require_once __DIR__ . '/controllers/BookController.php';

$controller = new BookController();
$action = $_GET['action'] ?? 'index'; // Se não houver ação, listar (index)

// 2. Roteamento (Decidir o que fazer)
switch ($action) {
    case 'create':
        // Mostra o formulário de criar
        include __DIR__ . '/views/create_book.php';
        break;

        case 'store':
            // 1. Pega a lista padrão
            $livros = $controller->index(); 
            
            // 2. Cria o livro novo com os dados do POST
            $novoLivro = [
                'id' => 3, 
                'titulo' => $_POST['titulo'], 
                'autor' => $_POST['autor'], 
                'ano' => $_POST['ano']
            ];
        
            // 3. ADICIONA o novo livro no array que vai para a tela
            $livros[] = $novoLivro; 
        
            $mensagem = "Sucesso! Livro adicionado na lista temporária.";
            include __DIR__ . '/views/list_books.php';
            break;

    case 'delete':
        // Deleta e volta para a lista
        $id = $_GET['id'] ?? 0;
        $mensagem = $controller->delete($id);
        $livros = $controller->index();
        include __DIR__ . '/views/list_books.php';
        break;

    default:
        // Ação padrão: Listar todos
        $livros = $controller->index();
        include __DIR__ . '/views/list_books.php';
        break;
}