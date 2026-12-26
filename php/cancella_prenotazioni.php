<?php
session_start();

if(!isset($_SESSION['username'])){ //se l'utente non è loggato redirect al login
    header("Location: ../html/index.html?prenotazione=0");
    die(1);
} 

require "database.php";


//controllo gli input
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["campo"]) && isset($_POST["invio_data"])  && isset($_POST["orario"]) && !empty($_POST["campo"]) && !empty($_POST["invio_data"]) &&!empty($_POST["orario"])){
        
    $username=$_SESSION['username'];
    $campo=$_POST['campo'];
    $orario=$_POST['orario'];
    $data=$_POST['invio_data'];
    if($campo!='Campo da calcetto a 5' && $campo!='Campo da calcetto a 5 coperto' && $campo!='Campo da calcio a 7'){
        
        echo '<script>alert("campo non esistente");window.history.back();</script>';
        die(1);
    }

    if( !preg_match('/^([1][0-9]|2[0-2])(\.5)?$/', $orario)){
        
        echo '<script>alert("formato orario non corretto o fuori range");window.history.back();</script>';
        die(1);
    }

    if (!preg_match('/^(\d{4})-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/', $data)) {
        
        echo '<script>alert("formato data non corretto");window.history.back();</script>';
        die(1);
    }
    

    $data_corrente = date("Y-m-d");
    $orario_corrente = date('H') + date('i') / 60;

    if($data<$data_corrente){

        echo '<script>alert("impossibile cancellare una prenotazione per una data passata");window.history.back();</script>';

        die(1);
    }
    if($data_corrente==$data && $orario_corrente+0.5>=$orario){

        echo '<script>alert("La prenotazione può essere cancellata fino a mezz\'ora prima dell\'orario"); window.history.back();</script>';

        die(1);

    }


    
    try {
        
        $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);

        // query per cancellare la prenotazione/sfida
        
        $sql = "DELETE FROM prenotazioni WHERE dataP=:dataP and campo=:campo  and orario=:orario";
        
        
        if(isset($_POST['sfida'])&& $_POST['sfida']==1){
            $sql="DELETE FROM sfide WHERE dataP=:dataP and campo=:campo  and orario=:orario";
        }
        $stmt = $pdo->prepare($sql);
        
        $stmt->bindValue(':campo', $campo);
        $stmt->bindValue(':orario', $orario);
        $stmt->bindValue(':dataP', $data, PDO::PARAM_STR);

        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        
        
        if(isset($_POST['sfida'])&& $_POST['sfida']==1){

            

            echo '<script>setTimeout(function(){
                alert("sfida cancellata con successo!"); window.history.back();},500);</script>';

        }else
            echo '<script>alert("prenotazione cancellata con successo!"); window.history.back();</script>';
    
        exit();



                
    } catch (PDOException $e) {
            die($e->getMessage());
    }
}else{
    echo '<script>alert("input vuoti o non esistenti");window.history.back();</script>';
    die(1);
}


?>
