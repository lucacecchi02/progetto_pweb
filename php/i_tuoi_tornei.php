<?php
session_start();
require "database.php";

if(isset($_SESSION['username'])){
    
    try {
        
        
        $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);
    
        $username = $_SESSION['username'];

        //recupero la squadra e i tornei a cui partecipa l'utente
        $sqlSq = "SELECT torneo,squadra  FROM partecipazione natural join giocatori natural join giocatoriiscritti WHERE capitano=1 and username=:username ";
        $stmtSq = $pdo->prepare($sqlSq);
        $stmtSq->bindValue(':username', $username);
        $stmtSq->execute();
        $squadreInTorneo = $stmtSq->fetchAll(PDO::FETCH_ASSOC);
           
        //recupero la rosa della squadra dell'utente
        if(!empty($squadreInTorneo)){
            $sqlRosa = "SELECT nome,cognome,codiceFiscale, capitano  FROM giocatori WHERE squadra=:squadra order by capitano DESC";
            $stmtRosa = $pdo->prepare($sqlRosa);
            $stmtRosa->bindValue(':squadra',$squadreInTorneo[0]['squadra']);
            $stmtRosa->execute();
            $rosa = $stmtRosa->fetchAll(PDO::FETCH_ASSOC);
        }
       


    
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
    <title>4 Strade Sports Centre-Area Personale-Tornei</title>
    <meta charset="utf-8">
    <meta name="author" content="Luca Cecchi">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/area_personale.css">
    <link rel="icon" href="../icons/calcio.ico" type="image/ico">
</head>
<body class="tornei">
    <header>
        <nav>
            <a class="navigazione" href="area_personale.php"> > Dati Personali</a>
            <a class="navigazione" href="le_tue_prenotazioni.php"> > le tue prenotazioni</a>
            <a class="navigazione" href="i_tuoi_tornei.php"> > I tuoi tornei</a>
            <a class="navigazione" id="home" href="../html/index.html"> > Home</a>
        </nav>
    </header>
    <section id="tornei">
        <h1>I tuoi tornei</h1>
        <?php if(empty($squadreInTorneo)): ?>
            <p>Non sei iscritto a nessuno dei nostri tornei!</p>
       
            <p>Fonda una squadra e raggiungi la vittoria!</p>
            <img src="../img/trofeo_alzato.jpg" alt="nessun_torneo">
        <?php else: ?>
            <div class="box" id="squadra"> 
                <div class="elem">
                    <h3>Squadra:</h3>
                    <?php echo $squadreInTorneo[0]['squadra']; ?>
                </div>
                <div class="elem">
                    <h3>Rosa:</h3>
                    <table id="rosa">
                        <?php foreach($rosa as $r): ?>
                            <tr>
                                <td><?php echo $r['nome']; ?></td>
                                <td><?php echo $r['cognome']; ?></td>
                                <td><?php echo $r['codiceFiscale']; ?></td>
                                <td><?php echo ($r['capitano'] ? "capitano" : ""); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
            <hr>
            <?php foreach($squadreInTorneo as $index => $result): ?>
                <div class="box" id="<?php echo $index; ?>">
                    <div class="elem">
                        <h3>Torneo:</h3>
                        <p class="torneo"><?php echo $result['torneo']; ?></p>
                    </div>
                </div>
                <hr>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</body>
</html>
