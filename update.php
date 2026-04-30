<?php

require_once 'crud.php';

$idLivro = 674;

$dadosAtualizados = [
    'titulo' => 'titulo',
    'isbn' => '9781118008188',
    'autor' => 'Paulo Minoso',
    'preco' => 349.99,
    'situacao' => 'Disponível',
    'categoria' => 'Informática'
];

$linhasAfetadas = update($pdo, 'livros', $dadosAtualizados, 'id = '. $idLivro);

if ($linhasAfetadas > 0) {
    echo 'Livro atualizado com sucesso!';
};

?>