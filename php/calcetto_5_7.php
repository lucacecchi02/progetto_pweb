<?php
session_start();

?>
<!DOCTYPE html>
<html lang="it">
    <head>
        
    <title>4 Strade Sports Centre-Prenotazioni</title>

    <meta charset="utf-8">
    <meta name="author" content="Luca Cecchi">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../css/calcetto5_7.css">
        <link rel="icon" href="../icons/calcio.ico" type="image/ico">
        

        <script src=../js/calcetto_5_7.js> </script>
        
        <script src=../js/pagina_prenotazioni.js> </script>



    </head>
    <body>
        <p id="testoIniziale">
            Prenotare un campo per il tuo sport preferito oggi è più semplice che mai! Seleziona il tipo di campo che
            preferisci, la data e il numero di ore che vuoi giocare e ti verranno mostrati gli orari disponibili

        </p>
        <p class="domanda">
            Scegli il campo che vuoi prenotare:
        </p>
        <figure>
            <img class="campo" id="calcioa5" alt="campo a 5" src="../img/calcioa52.jpg" >
            <img class="campo" id="coperto" alt="campo coperto" src="../img/calcettocoperto.jpg" > 
            <img class="campo" id="calcioa7" alt="campo a 7" src="../img/campocalcioa7.jpg" > 
        </figure>
        <form method="POST" action="invia_prenotazioni.php" onsubmit="return controlli(event)">
            <label>
                Campo:
            </label>
            <select name="campo" id="campo" onchange="fcambiato(event, true)">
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
            
            
        
            <p class="domanda">
                Scegli il giorno in cui vuoi prenotare e il numero di ore che vuoi giocare:
            </p>
            
                <label>
                    Data:
                </label>
                
                <input id="invio_data" name="invio_data" type="date" min="" onchange="fcambiato(event, true)">
                
                <label>
                Numero di ore:
            </label>
            <select name="numero_ore" id="numero_ore" onchange="fcambiato(event, true) ">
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

           <p class="domanda">
            Le prenotazioni sono aperte dalle 10:00 alle 22:30.            
            Scegli l'orario in cui vuoi prenotare:
        </p>
       
            <label>
                Ora:
            </label>
            <select name="orario" id="orario">
            <option value="" disabled selected hidden>Seleziona un orario</option>
                <option id="10" value="10">
                    10:00
                </option>
                <option id="10.5" value="10.5">
                    10:30
                </option>
                <option id="11" value="11">
                   11:00
                </option>
                <option id="11.5" value="11.5">
                11:30
               </option>
               <option id="12" value="12">
                12:00
               </option>
               <option id="12.5" value="12.5">
                12:30
               </option>
               <option id="13" value="13">
                13:00
               </option>
               <option id="13.5" value="13.5">
                13:30
               </option>
               <option id="14" value="14">
                14:00
               </option>
               <option id="14.5" value="14.5">
                14:30
               </option>
               <option id="15" value="15">
                15:00
               </option>
               <option id="15.5" value="15.5">
                15:30
               </option>
               <option id="16" value="16">
                16:00
               </option>
               <option id="16.5" value="16.5">
                16:30
               </option>
               <option id="17" value="17">
                17:00
               </option>
               <option id="17.5" value="17.5">
                17:30
               </option>
               <option id="18" value="18">
                18:00
               </option>
               <option id="18.5" value="18.5">
                18:30
               </option>
               <option id="19" value="19">
                19:00
               </option>
               <option id="19.5" value="19.5">
                19:30
               </option>
               <option id="20" value="20">
                20:00
               </option>
               <option id="20.5" value="20.5">
                20:30
               </option>
               <option id="21" value="21">
                21:00
               </option>
               <option id="21.5" value="21.5">
                21:30
               </option>
               <option id="22" value="22">
                22:00
               </option>
               <option id="22.5" value="22.5">
                22:30
               </option>
            </select>
            
            <button type="submit" id="prenota"> <i> &#x2713; </i> Prenota Campo</button>
          
            
       </form>

       <p id="sfida-1"> Non riesci a trovare abbastanza giocatori? </p> <a id="sfida-2" href="sfida.php" >Lancia una sfida! </a>
      </div>

        

       
        

    </body>
   
   
  </html>

