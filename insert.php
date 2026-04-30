<?php

require_once 'crud.php';

$novoLivro = [
    'titulo' => 'PHP for Dummies',
    'isbn' => '9781118008188',
    'autor' => 'John Doe',
    'preco' => 299.99,
    'situacao' => 'Disponível',
    'categoria' => 'Informática'
];

$idLivroNovo = create($pdo, 'livros', $novoLivro);

echo "Novo livro inserido com ID:". $idLivroNovo;

?>