<?php
require 'db.php';
if (isset($_POST['ajouter_tag'])) {
    $tag_name = $_POST['tag_name'];
    $sql = "INSERT INTO tags(nom) VALUES(:nom)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':nom', $tag_name, PDO::PARAM_STR);
    $res = $stmt->execute();
    if (!$res) {
        die("the insetion of tag Failed");
    }
    header("location:backoffice.php?#taxonomie");
}
