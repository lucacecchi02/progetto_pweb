<?php
session_start();

if( $_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['squadra1']) && isset($_GET['squadra2']) && isset($_GET['tipo']) && !empty($_GET['squadra1']) && !empty($_GET['squadra2']) && !empty($_GET['tipo'])){
    require "database.php";
    $squadra1=$_GET['squadra1'];
    $squadra2=$_GET['squadra2'];
    
    $tipo=$_GET['tipo'];
       
    $tipo = str_replace('"', '', $tipo);
    

    try {
        $admin="admin";
        
        $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);

        //se non esiste il torneo, restituisco una risposta di insuccesso al client
        $sqlTipo = "SELECT COUNT(*) AS count FROM tornei WHERE torneo=:torneo";
        $stmtTipo = $pdo->prepare($sqlTipo);
        $stmtTipo->bindValue(':torneo', $tipo);
        $stmtTipo->execute();
        $countTipo = $stmtTipo->fetchColumn();

        if($countTipo==0){
            echo "insuccess";
            die(1);
        }

        //se una delle due squadre non esiste, restituisco una risposta di insuccesso al client
        $sqlSq1 = "SELECT COUNT(*) FROM partecipazione WHERE squadra = :squadra1 and torneo=:torneo";
        $stmtSq1 = $pdo->prepare($sqlSq1);
        $stmtSq1->bindValue(':squadra1', $squadra1);
        
        $stmtSq1->bindValue(':torneo', $tipo);

        $stmtSq1->execute();
        $countSq1 = $stmtSq1->fetchColumn();
        
        $sqlSq2 = "SELECT COUNT(*) FROM partecipazione WHERE squadra = :squadra2 and torneo=:torneo";
        $stmtSq2 = $pdo->prepare($sqlSq2);
        $stmtSq2->bindValue(':squadra2', $squadra2);
        
        $stmtSq2->bindValue(':torneo', $tipo);
        $stmtSq2->execute();
        $countSq2 = $stmtSq2->fetchColumn();
    
        if ($countSq1 ==0 ||  $countSq2 ==0 ) {  
            echo "insuccess";
            die(1);
        }


    


        

        //ricerco la partita
        $sqlPartita = "SELECT COUNT(*) FROM partite WHERE squadra1 = :squadra1 and squadra2=:squadra2  and torneo=:torneo";
        $stmtPartita = $pdo->prepare($sqlPartita);
        $stmtPartita->bindValue(':squadra1', $squadra1);
        $stmtPartita->bindValue(':squadra2', $squadra2);
        $stmtPartita->bindValue(':torneo', $tipo);

        $stmtPartita->execute();
        $countPartita = $stmtPartita->fetchColumn();
    
        
        if ($countPartita>0) { 
            //se esiste, recupero i goal
            
        $sqlGoal = "SELECT goal1, goal2 FROM partite WHERE squadra1 = :squadra1 and squadra2=:squadra2  and torneo=:torneo";
        $stmtGoal = $pdo->prepare($sqlGoal);
        $stmtGoal->bindValue(':squadra1', $squadra1);
        $stmtGoal->bindParam(':squadra2', $squadra2);
        $stmtGoal->bindParam(':torneo', $tipo);

        $stmtGoal->execute();

        $goals = $stmtGoal->fetchAll(PDO::FETCH_ASSOC);
        $goal1=$goals[0]['goal1'];
        $goal2=$goals[0]['goal2'];

        $risultato=$goal1.'-'.$goal2;     

        //restituisco il risultato al client
        echo $risultato;
        exit();




        }else{
            echo "insuccess";
            die(1);
            
        }
  
 
    }
    catch (PDOException $e) {
        die($e->getMessage());
    }
}else{
    echo "error";
    die(1);
}


?>
