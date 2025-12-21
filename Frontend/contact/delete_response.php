<?php
require '../config/db_connection.php';

if (isset($_POST['id'])){
    try {
        $req="DELETE FROM reponse where idrep =:idrep;";
        $query = $pdo->prepare($req);
        $query->execute(['idrep'=>$_POST['id'] ]);
    } catch (PDOException $e) {
        $e->getMessage();
    }
}
header('location:responses.php');
        
        ?>
