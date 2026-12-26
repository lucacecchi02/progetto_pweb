<?php
session_start();
require "database.php";
try {
                $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);
            
                $data_corrente = date("Y-m-d");
                $orario_corrente = date('H') + date('i') / 60; // Orario corrente come numero decimale         
            
                
            
                
                $sql = "SELECT campo, dataP, orario, numeroOre, username FROM sfide WHERE  (dataP > :dataC OR (dataP = :dataC AND orario > :oraC)) ORDER BY dataP, orario";
                $stmt = $pdo->prepare($sql);
                $stmt->bindValue(':dataC', $data_corrente, PDO::PARAM_STR);
                $stmt->bindValue(':oraC', $orario_corrente);
                $stmt->execute();
                $sfide = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = $sfide;
            
                // invia la risposta JSON
                header('Content-Type: application/json');
                echo json_encode($response);
        
            }     
            catch (PDOException $e) {
            die($e->getMessage());
            }
?>