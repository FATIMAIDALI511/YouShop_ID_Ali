<?php 
    $dbhost='localhost';
    $dbname='gestion_produit';
    $dbuser='root';
    $dbpass='';
    $pdo=new PDO(
        "mysql:host=$dbhost;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpass
    ); 
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION)
?>