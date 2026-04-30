<?php

$idLivro = 674;

$deleted = delete($pdo, 'livros', 'id = '.$idLivro);

if ($deleted) {
    echo 'Livro deletado com sucesso!';
} else{
    echo 'não foi possível excluir';
}

?>