<?php
// models/Book.php
class Book {
    public static function all() {
        return [
            ['id' => 1, 'titulo' => 'Dom Casmurro', 'autor' => 'Machado de Assis', 'ano' => 1899],
            ['id' => 2, 'titulo' => 'O Alquimista', 'autor' => 'Paulo Coelho', 'ano' => 1988]
        ];
    }
}
?>