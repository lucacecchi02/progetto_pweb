<?php
session_start();
require "database.php";
try {
    
    $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);

  

    $sql = "SELECT username,campo,orario, dataP, numeroOre  FROM sfide where dataP>=current_date() or( dataP=current_date() and (HOUR(CURRENT_TIME()) + MINUTE(CURRENT_TIME()) / 60) + 0.5)  order by dataP, orario";
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute();
    
    $sfide = $stmt->fetchAll(PDO::FETCH_ASSOC);
    

    

} catch (PDOException $e) {
    die($e->getMessage());
}




?>

<!DOCTYPE html>
<html lang="it">
    <head>
        
        
    <title>4 Strade Sports Centre-Sfide</title>

        <meta charset="utf-8">
        <meta name="author" content="Luca Cecchi">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="../js/calcetto_5_7.js"></script>
        <script src="../js/sfida.js"></script>
        <link rel="icon" href="../icons/calcio.ico" type="image/ico">        
        <link rel="stylesheet" type="text/css" href="../css/sfida.css">
        <link rel="preload" href="../css/sfida.css" as="style">
</head>
<body>
    
<form method="POST" id="formLanciaSfida" action="invia_prenotazioni.php" onsubmit="return controlli(event)">
<h2>
        Lancia una nuova sfida!
   </h2>
    
            <label>
                Campo:
            </label>
            <select name="campo" id="campo" onchange="fcambiato(event, false)">
            <option value="" disabled selected hidden>seleziona campo</option>
            
              <option>
                    Campo da calcetto a 5
                </option>
                <option>
                    Campo da calcetto a 5 coperto
                </option>
                <option>
                    Campo da calcio a 7
                </option>
            </select>
            
            
        
                <label>
                    Data:
                </label>
                
                <input id="invio_data" name="invio_data" type="date" min="" onchange="fcambiato(event, false)">
                
                <label>
                Numero di ore:
            </label>
            <select name="numero_ore" id="numero_ore" onchange="fcambiato(event, false) ">
            <option value="" disabled selected hidden>seleziona il numero di ore</option>
            
             <option value="1">
                    1h
                </option>
                <option value="1.5">
                    1h:30min
                </option>
                <option value="2">
                    2h
                </option>
            </select>

       
            <label>
                Ora:
            </label>
            <select name="orario" id="orario">
            <option value="" disabled selected hidden>Seleziona un orario</option>
                <option value="10">
                    10:00
                </option>
                <option value="10.5">
                    10:30
                </option>
                <option value="11">
                   11:00
                </option>
                <option value="11.5">
                11:30
               </option>
               <option value="12">
                12:00
               </option>
               <option value="12.5">
                12:30
               </option>
               <option value="13">
                13:00
               </option>
               <option value="13.5">
                13:30
               </option>
               <option value="14">
                14:00
               </option>
               <option value="14.5">
                14:30
               </option>
               <option value="15">
                15:00
               </option>
               <option value="15.5">
                15:30
               </option>
               <option value="16">
                16:00
               </option>
               <option value="16.5">
                16:30
               </option>
               <option value="17">
                17:00
               </option>
               <option value="17.5">
                17:30
               </option>
               <option value="18">
                18:00
               </option>
               <option value="18.5">
                18:30
               </option>
               <option value="19">
                19:00
               </option>
               <option value="19.5">
                19:30
               </option>
               <option value="20">
                20:00
               </option>
               <option value="20.5">
                20:30
               </option>
               <option value="21">
                21:00
               </option>
               <option value="21.5">
                21:30
               </option>
               <option value="22">
                22:00
               </option>
               <option value="22.5">
                22:30
               </option>
            </select>

            <input type="hidden" name="inserisci_sfida" value="1">

         
            
            <button type="submit" id="prenota">  <i>&#x2713;</i> Lancia Sfida</button>
          
            
       </form>
     


       <section id="sfide">
       <h1>
           
          Bacheca Sfide
       </h1>

       <?php
       $i=0;
        foreach ($sfide as $s): ?>
       <div class="box" id=<?php echo $i ?>>
       <div class="elem">
          
          <h3>Sfidante: </h3> 
          <p>
          <?php echo $s['username']; ?>
       </p>
         </div>
           <div class="elem">
          
           <h3>Data: </h3> 
           <p>
           <?php echo $s['dataP']; ?>
        </p>
          </div>
      
          
           <div class="elem">
           <h3>Campo: </h3>
           <p>
           <?php echo $s['campo']; ?>
        </p>
          </div>
    

           <div class="elem">
           <h3>Orario: </h3>
          <p>
               <?php echo $s['orario']; ?>
        </p>
          </div>
    

          
           <div class="elem">
           <h3>Num. ore:</h3>
          <p>
               <?php echo $s['numeroOre']; ?>
        </p>

          </div>
          <button onclick="sfida('<?php echo $s['username']; ?>', '<?php echo $s['dataP']; ?>', '<?php echo $s['campo']; ?>', '<?php echo $s['orario'];?>', '<?php echo $s['numeroOre']; ?>')" class="accetta" id="butt-<?php echo $i ?>"> Accetta</button>
          <hr>
       </div>
       
     
       <?php $i++; endforeach; ?>

        </section>
        <form id="accetta_rifiutaForm" action="invia_prenotazioni.php" method="post">
   
    <input type="hidden" id="usernameInput" name="username" value="">
    <input type="hidden" id="dataPInput" name="invio_data" value="">
    <input type="hidden" id="campoInput" name="campo" value="">
    <input type="hidden" id="orarioInput" name="orario" value="">
    <input type="hidden" id="numeroOreInput" name="numero_ore" value="">
    <input type="hidden" id="sfida" name="sfida" value="1">
</form>

</body>
<html>