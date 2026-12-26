<?php
session_start();
        if($_SERVER['REQUEST_METHOD']==='POST' && isset($_SESSION['username'])){
            require "database.php";
    
            try {
                $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);
            
                $data_corrente = date("Y-m-d");
                $orario_corrente = date('H') + date('i') / 60; // Orario corrente come numero decimale
            
                $username = $_SESSION['username'];
            
                // Query per le prenotazioni passate
                $sqlPass = "SELECT campo, dataP, orario, numeroOre FROM prenotazioni WHERE username = :username AND (dataP < :dataC OR (dataP = :dataC AND orario < :oraC)) ORDER BY dataP DESC, orario DESC";
                $stmtPass = $pdo->prepare($sqlPass);
                $stmtPass->bindValue(':username', $username);
                $stmtPass->bindValue(':dataC', $data_corrente, PDO::PARAM_STR);
                $stmtPass->bindValue(':oraC', $orario_corrente);
                $stmtPass->execute();
                $passate = $stmtPass->fetchAll(PDO::FETCH_ASSOC);
              
                
            
                // Query per le prenotazioni future
                $sqlFut = "SELECT campo, dataP, orario, numeroOre FROM prenotazioni WHERE username = :username AND (dataP > :dataC OR (dataP = :dataC AND orario > :oraC)) ORDER BY dataP, orario";
                $stmtFut = $pdo->prepare($sqlFut);
                $stmtFut->bindValue(':username', $username);
                $stmtFut->bindValue(':dataC', $data_corrente, PDO::PARAM_STR);
                $stmtFut->bindValue(':oraC', $orario_corrente);
                $stmtFut->execute();
                $future = $stmtFut->fetchAll(PDO::FETCH_ASSOC);
                
                $response = array(
                    'passate' => $passate,
                    'future' => $future
                );
            
            // invio la risposta JSON
            header('Content-Type: application/json');
            echo json_encode($response);
         
        }     
        catch (PDOException $e) {
           die($e->getMessage());
       }
    
    }else{
           
           header("Location:../html/index.html?prenotazione=0");
           die(1);
    }
       
?>