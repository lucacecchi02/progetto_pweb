<?php
session_start();
require "database.php";


//controllo input
if( isset($_GET["campo"]) && isset($_GET["invio_data"])  &&  isset($_GET["numero_ore"])&& !empty($_GET["campo"]) && !empty($_GET["invio_data"]) && !empty($_GET['numero_ore'])){

    $campo=$_GET['campo'];
    $data=$_GET['invio_data'];
    $ore=$_GET['numero_ore'];

    if($campo!='Campo da calcetto a 5' && $campo!='Campo da calcetto a 5 coperto' && $campo!='Campo da calcio a 7'){

        die(1);
    }


    if (!preg_match('/^(\d{4})-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/', $data)) {

        die(1);
    }

    if($ore != 1 && $ore != 2 && $ore!=1.5){

        die(1);
    }


    try {
        $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);
        //se il campo è indisponibile,blocco
        
        $sqlDisp = "SELECT disponibile FROM campi WHERE campo = :campo";
        $stmtDisp = $pdo->prepare($sqlDisp);

        $stmtDisp->bindValue(':campo', $campo);
    
        $stmtDisp->execute();
        $row = $stmtDisp->fetch(PDO::FETCH_ASSOC);

        $disponibile = $row['disponibile'];
        if($disponibile==0){
            
            die(1);
        }

        //recupero gli orari e il numero di ore delle prenotazioni/sfide per quella data e quel campo
        $sqlPrenotazioni = "SELECT orario, numeroOre  FROM prenotazioni WHERE campo = :campo and dataP=:dataP";
        

        $stmtPrenotazioni = $pdo->prepare($sqlPrenotazioni);
        
        $stmtPrenotazioni->bindValue(':campo', $campo);
        
        $stmtPrenotazioni->bindValue(':dataP', $data, PDO::PARAM_STR);

        $stmtPrenotazioni->execute();

        $resultPrenotazioni = $stmtPrenotazioni->fetchAll(PDO::FETCH_ASSOC);

        $resultSfide=[];

        if(isset($_GET['inserisci_sfida']) && $_GET['inserisci_sfida']==1){


            $sql2 = "SELECT orario, numeroOre  FROM sfide WHERE campo = :campo and dataP=:dataP";
            

            $stmt2 = $pdo->prepare($sql2);
            
            $stmt2->bindValue(':campo', $campo);
            
            $stmt2->bindValue(':dataP', $data, PDO::PARAM_STR);

            $stmt2->execute();

            $resultSfide = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        }

        
    // Funzione per verificare se due periodi di tempo si sovrappongono
    function sonoOrariSovrapposti($inizio1, $fine1, $inizio2, $fine2) {
        return ($inizio1 < $fine2 && $fine1 > $inizio2);
    }
    $risposta=[];
    // Funzione per controllare se una prenotazione si sovrappone con quelle esistenti
    function sonoPrenotazioniSovrapposte($nuovoTempoInizio, $nuovoTempoFine, $prenotazioniEsistenti, &$risposta) {
    
        foreach ($prenotazioniEsistenti as $prenotazioni) {
            $TempoFinePrenotazione = $prenotazioni['orario'] + $prenotazioni['numeroOre'];
            
        
            if (sonoOrariSovrapposti($nuovoTempoInizio, $nuovoTempoFine, $prenotazioni['orario'],$TempoFinePrenotazione )) {
            if(!in_array($nuovoTempoInizio , $risposta)){
                
                array_push($risposta,$nuovoTempoInizio );
            }
            
            }
        }
        
    }
    $TempoInizio=10; //apertura centro sprotivo
   
    for ($i = 0; $i <= 25; $i++) {
        if($i!=0){
          
            $TempoInizio += 0.5; 
        }// ora di inizio
        $TempoFine = $TempoInizio + $ore; // ora di fine
        sonoPrenotazioniSovrapposte($TempoInizio, $TempoFine, $resultPrenotazioni, $risposta);
        
    
        if(isset($_GET['inserisci_sfida']) && $_GET['inserisci_sfida']==1){
            sonoPrenotazioniSovrapposte($TempoInizio, $TempoFine, $resultSfide, $risposta);
        }
    }

        
    $response = json_encode($risposta);

    header('Content-Type: application/json');

    echo $response;
        
    }
    catch (PDOException $e) {
        die($e->getMessage());
    }
}



?>
