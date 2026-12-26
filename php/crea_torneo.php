<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if(isset($_POST['nuovoTorneo']) && isset($_POST['numeroSquadre']) && isset($_POST['dataInizio'])&& !empty($_POST['nuovoTorneo']) && !empty($_POST['numeroSquadre']) && !empty($_POST['dataInizio']) ){
            require "database.php";
            try { 
                $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);
                
                $nuovoTorneo=$_POST['nuovoTorneo'];
                $numeroSquadre=$_POST['numeroSquadre'];
                $dataInizio=$_POST['dataInizio'];
              
                //verifico se è presente già questo torneo
                $sql = "SELECT COUNT(*) FROM tornei WHERE torneo=:torneo";
                $stmt = $pdo->prepare($sql);
                $stmt->bindValue(':torneo', $nuovoTorneo);
                $stmt->execute();
                $count = $stmt->fetchColumn();
                
                
                if ($count >0 ) {
                    
                    echo '<script>alert("È già presente questo torneo!");window.history.back();</script>';
                    die();
                }
                //controllo gli input
                if($numeroSquadre!=16 && $numeroSquadre!=20){
                    echo '<script>alert("Numero di squadre non valido!");window.history.back();</script>';
                    die();


                }
                if(!preg_match("/^[a-zA-Z]{2,}[a-zA-Z\s'-]*$/", $nuovoTorneo)){
                   
                    echo '<script>alert("Nome torneo non valido");window.history.back();</script>';
                    die();
                }
                         
                
                if (!preg_match('/^(\d{4})-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/', $dataInizio)) {


                    echo '<script>alert("formato data non valido");window.history.back();</script>';
                    die(1);
                }
            

                $data_corrente = date("Y-m-d");

                if($dataInizio<$data_corrente){

                    echo '<script>alert("impossibile creare un torneo per una data passata");window.history.back();</script>';
                    die(1);
                }



                //inserisco il torneo
                $sqlIns = "INSERT INTO tornei (torneo, numeroSquadre, dataInizio) VALUES (:nuovoTorneo, :numeroSquadre, :dataInizio)";
                $stmtIns = $pdo->prepare($sqlIns);
                $stmtIns->bindValue(':nuovoTorneo', $nuovoTorneo);
                $stmtIns->bindValue(':numeroSquadre', $numeroSquadre);
                $stmtIns->bindValue(':dataInizio', $dataInizio, PDO::PARAM_STR);
                $stmtIns->execute();

                echo '<script> alert("Torneo creato non successo!");window.history.back();</script>';
            
            }   
           
            catch (PDOException $e) {
                die($e->getMessage());
            }
        }
        else{
             echo '<script>alert("Campi vuoti o mancanti!");window.history.back();</script>';
             die(1);
        }
    }
?>