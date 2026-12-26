<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    if(!isset($_SESSION['username'])){
        header("Location: ../html/index.html?prenotazione=0");
        die(1);
    } 


    require "database.php";

    $inserisci_sfida=0;
    //se sto inserendo una sfida setto la variabile a 1

    if(isset($_POST['inserisci_sfida']) && $_POST['inserisci_sfida']==1){
      $inserisci_sfida=1;
    }
    //controllo input
    if(!isset($_POST["campo"]) || !isset($_POST["orario"]) || !isset($_POST["invio_data"]) || !isset($_POST["numero_ore"])){

        echo '<script>alert("Inserire tutti i valori");window.history.back();</script>';

        die(1);
    }


    $username=$_SESSION['username'];
    $campo=$_POST['campo'];
    $orario=$_POST['orario'];
    $data=$_POST['invio_data'];
    $ore=$_POST['numero_ore'];

    //controllo input
    if(empty($username) || empty($campo) || empty($orario) || empty($data) || empty($ore)){

        echo '<script>alert("Inserire tutti i valori");window.history.back();</script>';

        die(1);
    }


    if(!preg_match('/^.{4,}$/', $username)){

        echo '<script>alert("username non valida");window.history.back();</script>';
        die(1);
    }

    if($campo!='Campo da calcetto a 5' && $campo!='Campo da calcetto a 5 coperto' && $campo!='Campo da calcio a 7'){

        echo '<script>alert("campo non valido");window.history.back();</script>';
        die(1);
    }

    if( !preg_match('/^([1][0-9]|2[0-2])(\.5)?$/', $orario)){

        echo '<script>alert("orario non valido");window.history.back();</script>';
        die(1);
    }

    if (!preg_match('/^(\d{4})-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/', $data)) {


        echo '<script>alert("formato data non valido");window.history.back();</script>';
        die(1);
    }

    if($ore != 1 && $ore != 2 && $ore!=1.5){

        echo '<script>alert("numero di ore non valido");window.history.back();</script>';
        die(1);
    }


    try {
        $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);

        $sqlDisp = "SELECT disponibile FROM campi WHERE campo = :campo";
        $stmtDisp = $pdo->prepare($sqlDisp);

        $stmtDisp->bindValue(':campo', $campo);
      
        $stmtDisp->execute();
        $row = $stmtDisp->fetch(PDO::FETCH_ASSOC);

        $disponibile = $row['disponibile'];
        if($disponibile==0){
            
            echo '<script>alert("Campo non disponibile");window.history.back();</script>';
            die(1);
        }

       


        //verifico se il campo è già stato prenotato
        $sql = "SELECT COUNT(*)  FROM prenotazioni WHERE campo = :campo and dataP=:dataP and (orario=:orario or (:orario > orario and :orario < orario +numeroOre) or (:orario<orario and :orario+:numOre > orario))" ;
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':campo', $campo);
        $stmt->bindValue(':orario', $orario);
        $stmt->bindvalue(':dataP', $data, PDO::PARAM_STR);
        $stmt->bindValue(':numOre', $ore);

        $stmt->execute();

        $count = $stmt->fetchColumn();

        if ($count > 0) {
            
        
            echo '<script>alert("Campo già prenotato");window.history.back();</script>';
            die(1);
        }



        $data_corrente = date("Y-m-d");
        $orario_corrente = date('H') + date('i') / 60;

        if($data<$data_corrente){

            echo '<script>alert("impossibile effettuare una prenotazione per una data passata");window.history.back();</script>';

            die(1);
        }
        //controllo l'orario della prenotazione
        if($data_corrente==$data && $orario_corrente+0.5>=$orario){

            echo '<script>alert("La prenotazione può essere effettuata fino a mezz\'ora prima dell\'orario"); window.history.back();</script>';

            die(1);

        }
        //se sto accettando una sfida, recupero l'username di chi l'ha inviata
        if(isset($_POST['sfida']) && $_POST['sfida']==1){
        $sqlRecuperaSfidante = "SELECT username from sfide where campo=:campo and dataP=:dataS and orario=:orario";
        $stmtRecuperaSfidante = $pdo->prepare($sqlRecuperaSfidante);
        
        $stmtRecuperaSfidante->bindValue(':campo', $campo);
        $stmtRecuperaSfidante->bindValue(':orario', $orario);
        $stmtRecuperaSfidante->bindValue(':dataS', $data, PDO::PARAM_STR);
       

        $stmtRecuperaSfidante->execute();
        
        $ResultSfidante = $stmtRecuperaSfidante->fetchAll(PDO::FETCH_ASSOC);
        $sfidante=$ResultSfidante[0]['username'];
        $username=$sfidante;

        }

        //se non sto inserendo una sfida inserisco la prenotazione
        if($inserisci_sfida===0){

            $sqlIns = "INSERT INTO prenotazioni VALUES (:username, :campo, :orario, :dataS, :ore)";
            $stmtIns = $pdo->prepare($sqlIns);
            $stmtIns->bindValue(':username', $username);
            $stmtIns->bindValue(':campo', $campo);
            $stmtIns->bindValue(':orario', $orario);
            $stmtIns->bindValue(':dataS', $data, PDO::PARAM_STR);
            $stmtIns->bindvalue(':ore', $ore);

            $stmtIns->execute();
            
            $countIns = $stmtIns->rowCount();

            //se sto accettando una sfida, cancello la sfida dalla tabella sfide e inserisco una prenotazione
            if(isset($_POST['sfida'])){
                            
                if($_POST['sfida']==1){
                    $sqlDelSfida = "DELETE FROM sfide WHERE campo = :campo and dataP=:dataP and orario=:orario and numeroOre=:ore";
                
                    $stmtDelSfida = $pdo->prepare($sqlDelSfida);
                    $stmtDelSfida->bindValue(':campo', $campo);
                    $stmtDelSfida->bindValue(':orario', $orario);
                    $stmtDelSfida->bindValue(':dataP', $data, PDO::PARAM_STR);
                    $stmtDelSfida->bindValue(':ore', $ore);

                    $stmtDelSfida->execute();

                    $resultDelSfida = $stmtDelSfida->fetchAll(PDO::FETCH_ASSOC);

                }
            }


            if ($countIns == 1) { //se l'inserimento ha successo sistemo il formato del numero di ore nel caso di 1.5
                   
                
                    $parts = explode('.', $ore);
                    $h = $parts[0];
                    if(count($parts)>1){
                        $minuti = $parts[1] * 6;
                        if($minuti!=0){
                         $numore = $h . 'h' . ':' . $minuti . 'min';
                    
                        }else {
                        $numore = $ore . 'h';
                         }
                    }else $numore = $ore . 'h';

            }
        }

        if($inserisci_sfida===1){
            //se sto inserendo una sfida, verifico che non ci sia già una sfida per quell'orario

            $sql = "SELECT COUNT(*)  FROM sfide WHERE campo = :campo and dataP=:dataP and orario=:orario" ;
            $stmt = $pdo->prepare($sql);

            $stmt->bindValue(':campo', $campo);
            $stmt->bindValue(':orario', $orario);
            $stmt->bindValue(':dataP', $data, PDO::PARAM_STR);
            $stmt->execute();

            $count = $stmt->fetchColumn();

            if ($count > 0) {
                echo '<script> alert("C\'è già una sfida lanciata in quel campo a quella data per quell\'orario"); window.history.back();</script>';

                die(1);
            }
            //inserisco la sfida

            $sqlInsSfida = "INSERT INTO sfide VALUES (:username, :campo, :orario, :dataS, :ore)";
            $stmtInsSfida = $pdo->prepare($sqlInsSfida);
            $stmtInsSfida->bindValue(':username', $username);
            $stmtInsSfida->bindValue(':campo', $campo);
            $stmtInsSfida->bindValue(':orario', $orario);
            $stmtInsSfida->bindValue(':dataS', $data, PDO::PARAM_STR);
            $stmtInsSfida->bindValue(':ore', $ore);

            $stmtInsSfida->execute();
            
            header("Location:sfida.php?inserisci_sfida=1");
            exit();


        }else{
            $sql = "DELETE FROM sfide WHERE campo = :campo AND dataP = :dataP AND ((:orario = orario) OR (:orario > orario AND :orario < orario + numeroOre) OR (:orario < orario AND :orario + :numOre > orario))";
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindValue(':campo', $campo);
            $stmt->bindValue(':orario', $orario);
            $stmt->bindValue(':dataP', $data, PDO::PARAM_STR);
            $stmt->bindValue(':numOre', $ore);
            $stmt->execute();
            

        }


        if($inserisci_sfida===0){

            if(isset($_POST['sfida']) && $_POST['sfida']==1){
                header("Location:sfida.php?inserisci_sfida=0&campo=$campo&data=$data&orario=$orario&numOre=$numore");

            }else{
                header("Location:calcetto_5_7.php?inserisci_sfida=0&campo=$campo&data=$data&orario=$orario&numOre=$numore");
        
            }
            exit();
    
        }
    }

    catch (PDOException $e) {
        die($e->getMessage());
        }
}




?>