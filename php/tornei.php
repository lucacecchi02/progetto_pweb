<?php
session_start();
require "database.php";


try {
    $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);
  
    $sql = "SELECT DISTINCT torneo FROM tornei";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
   
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

}
 
catch (PDOException $e) {
   die($e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="it">
    <head>
        
        <title>4 Strade Sports Centre-Tornei</title>

    
        <meta charset="utf-8">
        <meta name="author" content="Luca Cecchi">
        <meta name="viewport" content="width=device-width">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../css/tornei.css">
        <link rel="icon" href="../icons/calcio.ico" type="image/ico">
        <script src="../js/tornei.js"></script>
    </head>
    <body>
        <h1>Tornei</h1>
       <p id="testo">Iscriversi ai nostri tornei oggi è ancora più semplice! 
           <br>
           <br>
           Una volta registrato sul nostro sito il capitano della squadra
           dovrà caricare la rosa attraverso un file di testo con righe del tipo
           nome-cognome-codice fiscale e aggiungere la voce capitano accanto al suo codice fiscale
           <br>
           <br>
           Le iscrizioni aprono 3 mesi prima l'inizio del torneo e terminano 10 giorni prima
       </p>
       <figure><img class="coppa" src="../img/coppa-tornei-vicofertile.png" alt ="coppa-torneo" > </figure>
       <div class="table">
     
       <?php
       $id=1;
       
       foreach($result as $r): ?>
       
        <div class="titolo-container">
        <p class="etichetta" id="etichetta-<?php echo $id ?>">
            <?php
            $tipo = $r['torneo'];
            $stringa = "estivo";
            if (strpos($tipo, $stringa) !== false) {
                $tipo = 'Torneo ' . $tipo;
            }
            $tipo = ucfirst($tipo);
            echo $tipo;
            ?>
        </p> 
        <form class="dettagli-form" id="tipoform-<?php echo $id ?>" method="POST" action="dettagli_torneo.php">
            <input type="hidden" id="tipo-<?php echo $id ?>" name="tipo" value="<?php echo $r['torneo'] ?>">
            <button type="submit" class="dettagli">Visualizza Dettagli</button>
        </form>
    </div>


        <div class="container" id="container-<?php echo $id ?>">
        
        <button class="iscriviti" id="iscriviti-<?php echo $id ?>" onclick="mostraForm(event)">Iscriviti</button>
        
        <form class="nascondi" id="form<?php echo $id ?>" enctype="multipart/form-data" method="post" action="upFile.php" onsubmit="return controlli(event)">
        <input type="hidden" name="torneo<?php echo $id ?>" value="<?php echo $r['torneo'] ?>">
        <label for="squadra<?php echo $id ?>">Inscerisci il nome della Squadra</label>
        <input class="squadra" type="text" name="squadra<?php echo $id ?>" id="squadra<?php echo $id ?>"pattern="^[a-zA-Z]{2,}[a-zA-Z\s'-]*$" required>
        <label for="file<?php echo $id ?>">Inserisci la rosa</label>
        <input class="file" type="file" name="file<?php echo $id ?>" id="file<?php echo $id ?>">
        <input type="submit" value="Carica rosa" name="submit<?php echo $id ?>">
       </form>
       <div id="tabella-container-<?php echo $id ?>"></div>

        </div>

        <?php $id++; endforeach; ?>

        </div>
     
    <button class="scritta-cliccabile" onclick="creaTorneo()"> <span class="piu">+</span> Crea Torneo </button>
</div>

    </body>

    


</html>
<?php
       if(isset($_SESSION['submit_success']) && $_SESSION['submit_success']===true){
           
           if(isset($_SESSION['id'])){
            
               $id=$_SESSION['id'];
              
        $squadra = $_SESSION["squadra$id"];
        $fileContent = $_SESSION["fileContent$id"];
       
        

        echo "<table class='rosa' id=$id>";
        echo "<tr><th></th><th></th><th>$squadra</th><th></th></tr>";
        
        foreach($fileContent as $line) {
            if (trim($line) !== ''){
                // Suddividi la riga in base agli spazi
                $parts = explode('-', $line);

                echo "<tr>";
                foreach ($parts as $p) {
            
            
                    echo "<td>$p</td>";
                }
                if(count($parts)<4){
                    echo "<td></td>";

                }
                echo "</tr>";
        }   }
        echo "</table>";
        echo '<script>
        allineaTabella(' . $id . ');
    </script>';
    
       
    }
       }
    
       ?>