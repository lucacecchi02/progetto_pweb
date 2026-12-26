<?php
session_start();
//se si entra senza essere loggati come admin esco e redirecto al login
if(isset($_SESSION['username']) && $_SESSION['username']==='admin' &&  $_SERVER["REQUEST_METHOD"] === "POST"){
    //se gli input non ci sono o sonoi vuoti, restituisco un errore
    if(isset($_POST['squadra1']) && isset($_POST['squadra2'])&& isset($_POST['goal1'])&& isset($_POST['goal2'])&& isset($_POST['tipo'])&& isset($_POST['dataPartita'])&& isset($_POST['orarioPartita'])
       &&(!empty($_POST['squadra1']) && !empty($_POST['squadra2'])&& !empty($_POST['tipo'])&& !empty($_POST['dataPartita'])&& !empty($_POST['orarioPartita']))){
            require "database.php";
            //controllo se il risultato è numerico
            $goal1=intval($_POST['goal1']);
            $goal2=intval($_POST['goal2']); //intval da 0 se non lo è, quindi nel caso di 0 controllo se era effettivamente 0 o lettere
            if(($goal1===0 && $_POST['goal1']!=='0') || ($goal2===0 && $_POST['goal2']!=='0')  ){
                
            echo "errore: campi goal non numerici";
            exit();

            }

            try {
            
                $admin="admin";
                $squadra1=$_POST['squadra1'];
                $squadra2=$_POST['squadra2'];
                $goal1=$_POST['goal1'];
                $goal2=$_POST['goal2'];
            
                $tipo = $_POST['tipo'];
                $dataP=$_POST['dataPartita'];
                $orarioP=$_POST['orarioPartita'];

            
                $tipo = str_replace('"', '', $tipo);
                
                $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);
                //verifica input

                //verifico che esita il torneo
                $sqlTipo = "SELECT COUNT(*) AS count FROM tornei WHERE torneo=:torneo";
                $stmtTipo = $pdo->prepare($sqlTipo);
                $stmtTipo->bindValue(':torneo', $tipo);
                $stmtTipo->execute();
                $countTipo = $stmtTipo->fetchColumn();

                if($countTipo==0){
                    echo "torneo non esistente!";
                    die(1);
                }
                //verifico i valori dei goal e dell'orario

                if($goal1<0 || $goal2<0 || is_nan($goal1) || is_nan($goal2)) {
                    echo "goal NAN o < 0";
                    die(1);
                }
                if($orarioP!=21 && $orarioP!=22){
                    echo "orario errato";
                    die(1);
                }

                //verifico che esistano le squadre
                $sqlSq1= "SELECT COUNT(*) FROM partecipazione WHERE squadra = :squadra1 and torneo=:torneo";
                $stmtSq1= $pdo->prepare($sqlSq1);
                $stmtSq1->bindValue(':squadra1', $squadra1);
                
                $stmtSq1->bindValue(':torneo', $tipo);

                $stmtSq1->execute();
                $countSq1= $stmtSq1->fetchColumn();
                
                $sqlSq2 = "SELECT COUNT(*) FROM partecipazione WHERE squadra = :squadra2 and torneo=:torneo";
                $stmtSq2 = $pdo->prepare($sqlSq2);
                $stmtSq2->bindValue(':squadra2', $squadra2);
                
                $stmtSq2->bindValue(':torneo', $tipo);
                $stmtSq2->execute();
                $countSq2 = $stmtSq2->fetchColumn();
            
                if ($countSq1== 1 && $countSq2 == 1) {  
                    
                    //verifico il formato della data
                    if (!preg_match('/^(\d{4})-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/', $dataP)) {

                        echo "Formato data non corretto";
                        die(1);
                    } 

                    //verifico che la partita sia già stata disputata(almeno un'ora dopo dalla data della partita)
                    
                    $data_corrente = date("Y-m-d");
                    $orario_corrente = date("H");
                
                    if($dataP>$data_corrente || ($dataP==$data_corrente && $orarioP+1> $orario_corrente)){

                    echo "Partita non ancora disputata";
                    die(1);

                    }

                
                    //verifico se già esisteva un risultato per questa partita
                    $sqlPartita = "SELECT COUNT(*) FROM partite WHERE squadra1 = :squadra1 and squadra2=:squadra2 and torneo=:torneo";
                    $stmtPartita = $pdo->prepare($sqlPartita);
                    
                    $stmtPartita->bindValue(':squadra1', $squadra1);
                    $stmtPartita->bindValue(':squadra2', $squadra2);
                    
                    $stmtPartita->bindValue(':torneo', $tipo);
                    $stmtPartita->execute();
                    $countPartita = $stmtPartita->fetchColumn();

                    $punti1=($goal1>$goal2?3:($goal1<$goal2?0:1));
                
                    
                    $punti2=($goal2>$goal1?3:($goal2<$goal1?0:1));

                    
                    if($countPartita > 0){ //se esiste aggiorno il risultato
                        
                        $sql = "UPDATE partite set goal1=:goal1, goal2=:goal2 where squadra1=:squadra1 and squadra2=:squadra2 and torneo=:torneo";
                        $stmt = $pdo->prepare($sql);
                        $stmt->bindValue(':squadra1', $squadra1);
                        $stmt->bindValue(':squadra2', $squadra2);
                        $stmt->bindValue(':goal1', $goal1);
                        $stmt->bindValue(':goal2', $goal2);
                        $stmt->bindValue(':torneo', $tipo);     
                        
                        $stmt->execute();

                    
                    }else{


                        //altrimenti inserisco la partita
                        $sqlInsPartita = "INSERT INTO partite(squadra1, squadra2, goal1,goal2, torneo) values(:squadra1, :squadra2, :goal1, :goal2,:torneo)";
                        $stmtInsPartita = $pdo->prepare($sqlInsPartita);
                        $stmtInsPartita->bindValue(':squadra1', $squadra1);
                        $stmtInsPartita->bindValue(':squadra2', $squadra2);
                        $stmtInsPartita->bindValue(':goal1', $goal1);
                        $stmtInsPartita->bindValue(':goal2', $goal2);
                        $stmtInsPartita->bindValue(':torneo', $tipo);
                    
                        
                        $stmtInsPartita->execute();

                        //recupero i punti della squadra                    
                        $sqlPunti = "SELECT squadra,punti from partecipazione where (squadra=:squadra1 or squadra=:squadra2)  and torneo=:torneo ";
                        $stmtPunti = $pdo->prepare($sqlPunti);
                        $stmtPunti->bindValue(':squadra1', $squadra1);
                        $stmtPunti->bindValue(':squadra2', $squadra2);
                        $stmtPunti->bindValue(':torneo', $tipo);
                    
                        $stmtPunti->execute();
                        $resultSet = $stmtPunti->fetchAll(PDO::FETCH_ASSOC);

                    
                        //calcolo i nuovi punti
                        foreach($resultSet as $r){
                            if($r['squadra']===$squadra1){
                                $punti1+=$r['punti'];

                            }else if($r['squadra']===$squadra2){
                                $punti2+=$r['punti'];
                            }
                        }
                    }

                    //aggiorno i punti
                    $sqlUpdatePunti1 = "UPDATE partecipazione set punti=:punti1 where squadra=:squadra1  and torneo=:torneo ";
                    $stmtUpdatePunti1 = $pdo->prepare($sqlUpdatePunti1);
                    $stmtUpdatePunti1->bindValue(':squadra1', $squadra1);
                    $stmtUpdatePunti1->bindValue(':punti1', $punti1);
                    $stmtUpdatePunti1->bindValue(':torneo', $tipo);
                
                    $stmtUpdatePunti1->execute();

                    
                    $sqlUpdatePunti2 = "UPDATE partecipazione set punti=:punti2 where squadra=:squadra2  and torneo=:torneo";
                    $stmtUpdatePunti2 = $pdo->prepare($sqlUpdatePunti2);
                    $stmtUpdatePunti2->bindValue(':squadra2', $squadra2);
                    $stmtUpdatePunti2->bindValue(':punti2', $punti2);
                    $stmtUpdatePunti2->bindValue(':torneo', $tipo);
                
                
                    
                    $stmtUpdatePunti2->execute();
                    //restituisco la risposta alla fetch
                    echo "success";
                    exit();




                }else{
                echo "insuccess";
                exit();

                }
        
        
            }
                
            catch (PDOException $e) {
                die($e->getMessage());
            }
    }else{
    echo "errore: campi vuoti";
    exit();
    }
}else{
    header("Location:../html/index.html?prenotazione=0");
    die(1);
}


?>