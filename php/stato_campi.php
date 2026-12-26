<?php
session_start();
require "database.php";
if ($_SERVER["REQUEST_METHOD"] === "GET") {


    try {
        //se il tipo di richiesta è get, restituisco i campi e i loro stati
        $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);

        $sql = "SELECT campo, disponibile FROM campi";
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute();
        
        $resultSet = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $campi = json_encode($resultSet);
        echo $campi;
    }
    catch (PDOException $e) {
      die($e->getMessage());
    }
}


if(isset($_SESSION['username']) && $_SESSION['username']==='admin' && $_SERVER["REQUEST_METHOD"] === "POST"){
        //se la richiesta è post e l'utente è l'admin, modifico lo stato del campo
        $campo=$_POST['campo'];

        try {
            
            $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);


            $sql = "UPDATE campi SET disponibile = IF(disponibile = 0, 1, 0) WHERE campo = :campo";

            $stmt = $pdo->prepare($sql);
            
            $stmt->bindValue(':campo', $campo);

            
            $stmt->execute();
            
            $resultSet = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
            echo "success";
        
 
        }
        catch (PDOException $e) {
            echo "error";
            die($e->getMessage());
        }
}
?>