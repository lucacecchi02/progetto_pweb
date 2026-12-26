<?php
session_start();

if(isset($_SESSION['username'])){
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
        $PrenotazioniPass = $stmtPass->fetchAll(PDO::FETCH_ASSOC);
        
    
        // Query per le prenotazioni future
        $sqlFut = "SELECT campo, dataP, orario, numeroOre FROM prenotazioni WHERE username = :username AND (dataP > :dataC OR (dataP = :dataC AND orario > :oraC)) ORDER BY dataP, orario";
        $stmtFut = $pdo->prepare($sqlFut);
        $stmtFut->bindValue(':username', $username);
        $stmtFut->bindValue(':dataC', $data_corrente, PDO::PARAM_STR);
        $stmtFut->bindValue(':oraC', $orario_corrente);
        $stmtFut->execute();
        $PrenotazioniFut = $stmtFut->fetchAll(PDO::FETCH_ASSOC);
        
        
    
        // Unisci i risultati
        $prenotazioni = array_merge($PrenotazioniFut, $PrenotazioniPass);
        

    } 
    
     
     catch (PDOException $e) {
        die($e->getMessage());
    }
    }else{
        header("Location:../html/index.html?prenotazione=0");
        die(1);
    }
    
?>
<!DOCTYPE html>
<html lang="it">
    <head>
    <title>4 Strade Sports Centre-Area Personale-Prenotazioni</title>

        <meta charset="utf-8">
        <meta name="author" content="Luca Cecchi">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/area_personale.css">
        <link rel="icon" href="../icons/calcio.ico" type="image/ico">
    
    
        <script src="../js/prenotazioni.js"></script>
    
        
    </head>
    <body class="prenotazioni" onload="disabilita()">

        
        <header>
            <nav>
                <a class="navigazione" href="area_personale.php"> > Dati Personali</a>
                <a class="navigazione" href="le_tue_prenotazioni.php"> > le tue prenotazioni</a>
                <a class="navigazione" href= "i_tuoi_tornei.php">> I tuoi tornei</a>
                <a class="navigazione" id="home" href="../html/index.html"> > Home</a>
               
            </nav>
       </header>
       <section id="prenotazioni">
       <h1>
           Le tue prenotazioni
       </h1>

       <?php
       $i=0;
        foreach ($prenotazioni as $p): ?>
       <div class="box" id=<?php echo $i ?>>
           <div class="elem">
          
           <h3>Data Prenotazione: </h3> 
           <p>
           <?php echo $p['dataP']; ?>
        </p>
          </div>
      
          
           <div class="elem">
           <h3>Campo: </h3>
           <p>
           <?php echo $p['campo']; ?>
        </p>
          </div>
    

           <div class="elem">
           <h3>Orario: </h3>
          <p>
               <?php echo $p['orario']; ?>
        </p>
          </div>
    

          
           <div class="elem">
           <h3>Num. ore:</h3>
          <p>
               <?php echo $p['numeroOre']; ?>
        </p>

          </div>
          <button onclick="cancella('<?php echo $p['dataP']; ?>', '<?php echo $p['campo']; ?>', '<?php echo $p['orario']; ?>')" id="cancella-<?php echo $i ?>"> Cancella </button>

          <hr>
       </div>
       
     
       <?php $i++; endforeach; ?>
       <a id="msg" onclick="mostra(); return false;" href="#">Mostra tutte le tue prenotazioni &#9660; </a>
       <a id="msg2" class="invisible" onclick="mostra()" href="#top">Mostra meno &#9650;</a>
</section>
<form id="cancellaForm" action="cancella_prenotazioni.php" method="post">
   
   <input type="hidden" id="dataPInput" name="invio_data" value="">
   <input type="hidden" id="campoInput" name="campo" value="">
   <input type="hidden" id="orarioInput" name="orario" value="">
   
</form>

    </body>
</html>