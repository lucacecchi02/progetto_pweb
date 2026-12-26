<?php
session_start();


require "database.php";
$tipo='';
$torneo = '';
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['tipo']) && !empty($_POST['tipo']) ){
   
    $torneo=$_POST['tipo'];

    
    $tipo=$torneo;
    
    $stringa="estivo";
    //aggiungo la stringa Torneo per il titolo nella pagina
    if (strpos($tipo, $stringa) !== false){
       
        $tipo='Torneo '.$tipo;
    }
    //metto la prima lettera maiuscola
    $tipo = ucfirst($tipo);
   


    
    try {
        //verifico se il torneo esiste
        $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);
        
        $sql = "SELECT COUNT(*) AS count FROM tornei WHERE torneo=:torneo";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':torneo', $torneo);
        $stmt->execute();
        $count = $stmt->fetchColumn();

        if($count==0){
            echo '</script>alert("torneo non esistente!");</script>';
            die(1);
        }

        //recupero le squadre in ordine per girone e data di iscrizione
        $sqlSq = "SELECT squadra, girone, punti, username FROM partecipazione natural join giocatori natural join giocatoriiscritti WHERE torneo=:torneo and capitano=1 order by girone,DataIscrizione";
        $stmtSq = $pdo->prepare($sqlSq);
        $stmtSq->bindValue(':torneo', $torneo);
        $stmtSq->execute();
        $resultSet = $stmtSq->fetchAll(PDO::FETCH_ASSOC);



        //recupero le squadre in ordine di girone e di punti per la classifica del girone
        $sqlSqPunti = "SELECT squadra, girone, punti, username FROM partecipazione natural join giocatori natural join giocatoriiscritti WHERE torneo=:torneo and capitano=1 order by girone,punti DESC";
        $stmtSqPunti = $pdo->prepare($sqlSqPunti);
        $stmtSqPunti->bindValue(':torneo', $torneo);
        $stmtSqPunti->execute();
        $squadrePerPunti = $stmtSqPunti->fetchAll(PDO::FETCH_ASSOC);
        

        

        $sql2 = "SELECT `numeroSquadre`, dataInizio FROM tornei WHERE torneo=:torneo";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->bindValue(':torneo', $torneo);
        $stmt2->execute();
        $resultSet2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);

        $numeroSquadre=$resultSet2[0]['numeroSquadre'];
        $dataInizio=$resultSet2[0]['dataInizio'];

        
      
      
       
        

        $squadre = []; 
    

        $limit= ($numeroSquadre === 20 )? 5 : 4;
       
       //metto la squadra di ogni record nell'array squadre

        foreach ($resultSet as $row) {
            $squadra = str_replace('"', '', $row['squadra']);
            $squadre[] = $squadra; 
        }

    


echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            let squadre = ' . json_encode($squadre) . ';
            let torneo = ' . json_encode($torneo) . ';
            let numeroSquadre = ' . $numeroSquadre . ';
            let dataInizio = ' . json_encode($dataInizio) . ';
            creaGiornate(squadre, torneo, numeroSquadre, dataInizio);
        });
      </script>';

    }
    catch (PDOException $e) {
        die($e->getMessage());
    }
}


?>
<!DOCTYPE html>
<html lang="it">
    <head>
  
    <title>4 Strade Sports Centre-Tornei-Dettagli</title>

        <meta charset="utf-8">
        <meta name="author" content="Luca Cecchi">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../css/dettagli_torneo.css">
        <link rel="icon" href="../icons/calcio.ico" type="image/ico">
    
        <script src="../js/dettagli_torneo.js"></script>
    </head>
    <body>
        <h1><?php echo $tipo ?></h1>
            
        <h2>Tabellone</h2>
        <div id="up">
            
        <?php for($j=1; $j<=4; $j++) :?>
        <?php  $lettera = chr(64 + $j); ?>
                <div class="girone" id="girone-<?php echo $lettera;?>">
                    <h3  class="etichetta-girone">Girone <?php echo $lettera;?> </h3>
                    <table>
                        <?php
                       
                            // Iterazione attraverso le squadre del girone corrente
                            for($i = ($j-1)*$limit; $i <$j*$limit; $i++) {
                                //creo la classfica del girone
                                if($i < count($squadrePerPunti)  ) {
                                    echo '<tr>';
                                    echo '<td class="squadra' . (isset($_SESSION['username']) && $_SESSION['username'] === $squadrePerPunti[$i]['username'] ? ' utente' : '') . '">' . $squadrePerPunti[$i]['squadra'] . '</td>';
                                    echo '<td class="punti">' . $squadrePerPunti[$i]['punti'] . '</td>';
                                    echo '</tr>';
                                    //se non esistono abbastanza squadre, riempio così
                                }else{  echo '<tr>'.'<td class="squadra">'. "Squadra ".($i+1).'</td>';
                                        echo '<td class="punti">0</td></tr>';
                                }
                            }
                        
                
                        ?>
                    </table>
                </div>
            <?php endfor; ?>
        </div>
    </body>
</html>
            

           