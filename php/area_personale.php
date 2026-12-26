<?php
session_start();
require "database.php";

if(isset($_SESSION['username'])){ //se loggato reucpero i suoi dati dal db
    
    try {
        
        $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);
    
      
        $username=$_SESSION['username'];
    
        $sql = "SELECT username,nome,cognome,email,telefono  FROM iscritti WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':username', $username);
        $stmt->execute();
        
        $resultSet = $stmt->fetchAll(PDO::FETCH_ASSOC);
     
    
    
    }
    catch (PDOException $e) {
        die($e->getMessage());
    }
}else{ //altrimenti redirect al login
    header("Location:../html/index.html?prenotazione=0");
    die(1);
}
    
    
?>

<!DOCTYPE html>
<html lang="it">
    <head>
    <title>4 Strade Sports Centre-Area Personale</title>

        <meta charset="utf-8">
        <meta name="author" content="Luca Cecchi">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/area_personale.css">
        <link rel="icon" href="../icons/calcio.ico" type="image/ico">
 
        
    </head>
    <body class="area-personale">
        <header>
            <nav>
                <a class="navigazione" href="area_personale.php"> > Dati Personali</a>
                <a class="navigazione" href="le_tue_prenotazioni.php"> > le tue prenotazioni</a>
                <a class="navigazione" href="i_tuoi_tornei.php"> > I tuoi tornei</a>
                <a class="navigazione" id="home" href="../html/index.html"> > Home</a>
               
            </nav>
       </header>
       <section id="dati_personali">
       <h1>
           Dati Personali
       </h1>

       <div class="box">
           <div class="elem">
           <h3>Username </h3>
           <?php print_r($resultSet[0]['username'] )?>
          </div>
          <div class="box">
           <div class="elem">
           <h3>Email </h3>
           <?php print_r($resultSet[0]['email'] )?>
          </div>

          <div class="box">
           <div class="elem">
           <h3>Nome </h3>
           <?php print_r($resultSet[0]['nome'] )?>
          </div>

          <div class="box">
           <div class="elem">
           <h3>Cognome</h3>
           <?php print_r($resultSet[0]['cognome'] )?>
           <div class="box">
           <div class="elem">
           <h3>Telefono </h3>
           <?php print_r($resultSet[0]['telefono'] )?>
          </div>

          </div>



      </div>
</section>

    </body>
</html>

