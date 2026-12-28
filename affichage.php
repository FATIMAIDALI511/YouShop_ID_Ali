<?php
require './db.php';

$sql="SELECT p.*, GROUP_CONCAT(t.nom) AS tag, c.nom AS categorie
FROM produits AS p
JOIN categories AS c ON c.id = p.id_categorie
LEFT JOIN appartient AS a ON a.id_produit = p.id
LEFT JOIN tags AS t ON t.id = a.id_tag
GROUP BY p.id";


$produits=$pdo->query($sql)->fetchAll();

$getTag="SELECT * FROM tags";
$tags=$pdo->query($getTag)->fetchAll();

$getCatecorie="SELECT * FROM categories";
$categories=$pdo->query($getCatecorie)->fetchAll();

?>