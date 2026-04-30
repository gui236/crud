<?php 
require_once 'crud.php';

$livros = readAll($pdo, 'livros', 'preco < 50 and id < 50');

print '<table border=1>
<tr>
    <th><th/>
    <th><th/>
    <th><th/>
<tr/>';

// print_r($livros);

foreach ($livros as $livro) {
    echo "<tr><td>ID: ".$livro['id']." - Titulo: ".$livro['titulo']. "</td><tr/>";
};

print "</table>";

$livro = read($pdo, 'livros', 'id = 674');
if ($livro) {
    echo "<p>O livro em questão é: ". $livro['titulo'] ."</p>";
};

?>