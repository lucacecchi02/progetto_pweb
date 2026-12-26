<?php
session_start();
if(isset($_SESSION['username']) && !empty($_SESSION['username'])){
    $username=$_SESSION['username'];
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        require "database.php";
        
        try {
        
            $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);
            $id=0;

            $sql = "SELECT COUNT(*) FROM tornei";
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute();

            $count = $stmt->fetchColumn();
            $id=0;

        
        for($i=1; $i<=$count; $i++){
        
            if (isset($_POST["submit$i"])) { //setto la variabile id in base a quale torneo l'utente si sta iscrivendo, per recuperare i dati dal suo form
                $id=$i;
                break;
                
            }
        
        }

            
            
            // Controlla se sono stati inviati sia il nome della squadra che il file
            if (isset($_POST["squadra$id"]) && isset($_FILES["file$id"]) && !empty($_POST["squadra$id"]) && !empty($_FILES["file$id"]) ) {
                $squadra = $_POST["squadra$id"];
                $fileContent = file($_FILES["file$id"]["tmp_name"]);
                $torneo = $_POST["torneo$id"];

                if(!preg_match("/^[a-zA-Z]{2,}[a-zA-Z\s'-]*$/", $squadra)){
                   echo'<script>alert("Nome squadra non valido");window.history.back();</script>';
                   die();
                }
                   

                $sqlData = "SELECT dataInizio FROM tornei WHERE torneo = :torneo";
                $stmtData = $pdo->prepare($sqlData);
                $stmtData->bindValue(':torneo', $torneo);
                $stmtData->execute();
                
                $dataInizio = $stmtData->fetchColumn();

                $dataMin = new DateTime($dataInizio); // Creo un oggetto DateTime dalla stringa della data di inizio

              
                $dataMin->modify("-3 months");   // Sottraggo 3 mesi dalla data per avere la data di inizio iscrizioni

                $dataMax = new DateTime($dataInizio);

                $dataMax->modify("-10 days"); //sotraggo dieci giorni per avere la data massima per le iscrizioni




                $currentDate = new DateTime();
                // Controllo se la data corrente è oltre la data massima o prima della data minima
                if ($currentDate > $dataMax) {
                  
                    echo "<script>alert('Troppo Tardi! Ci dispiace, le iscrizioni per questo torneo sono già chiuse'); window.history.back();</script>";
                    die();
                }
                if($currentDate < $dataMin){
                    echo "<script>alert('Le iscrizioni per questo torneo non sono ancora aperte!'); window.history.back();</script>";
                    // Interrompi l'esecuzione dello script
                    die();

                }

           

                $fileInfo = pathinfo($_FILES["file$id"]['name']);
                $fileExtension = strtolower($fileInfo['extension']);

                //controllo il formato del file
                if($fileExtension !== 'txt') {
                    echo '<script>alert("formato file errato, inserire un file .txt");window.history.back();</script>';
                    die();
                }
                
                //controllo che il numero di squadre non superino il limite massimo del torneo
                $sqlContaSq = "SELECT COUNT(DISTINCT squadra) AS count_squadre FROM partecipazione WHERE torneo = :torneo";
                $stmtContaSq = $pdo->prepare($sqlContaSq);
                $stmtContaSq->bindValue(':torneo', $torneo);
                $stmtContaSq->execute();
                
                $NsquadreTorneo = $stmtContaSq->fetchColumn();
                
                $sqlMaxSq = "SELECT `numeroSquadre` FROM tornei WHERE torneo = :torneo";
                $stmtMaxSq = $pdo->prepare($sqlMaxSq);
                $stmtMaxSq->bindValue(':torneo', $torneo);
                $stmtMaxSq->execute();
                
                $numeroSquadre = $stmtMaxSq->fetchColumn();
                
                if ($NsquadreTorneo >= $numeroSquadre) {
                    echo '<script>alert("Limite massimo di squadre raggiunto");window.history.back();</script>';
                    die();
                }

                //recupero il codice fiscale dell'utente 
                $sqlCf = "SELECT codiceFiscale
                FROM iscritti
                WHERE username = :username";


                $stmtCf = $pdo->prepare($sqlCf);
                $stmtCf->bindValue(':username', $username);

                $stmtCf->execute();
                $result = $stmtCf->fetch(PDO::FETCH_ASSOC);
                $codiceFiscaleC = $result['codiceFiscale'];
            

                //controllo se esiste già la squadra
                $sqlSq = "SELECT COUNT(*)
                FROM squadre
                WHERE squadra=:squadra";

                $stmtSq = $pdo->prepare($sqlSq);
                $stmtSq->bindValue(':squadra', $squadra);

                $stmtSq->execute();

                $countSq = $stmtSq->fetchColumn();

                if ($countSq > 0) {
                    //se si, verifico se l'utente che sta caricando al rosa ne è il capitano
                    $sqlCap = "SELECT codiceFiscale
                    FROM giocatori g
                    WHERE squadra=:squadra and capitano=1";

                    $stmtCap = $pdo->prepare($sqlCap);
                    $stmtCap->bindValue(':squadra', $squadra);

                    $stmtCap->execute();
                    
                    $resultCap = $stmtCap->fetchAll(PDO::FETCH_ASSOC);
                    if(!empty($resultCap) && $resultCap[0]['codiceFiscale']!=$codiceFiscaleC){

                    echo '<script>alert("Nome squadra già utilizzato!"); window.history.back(); </script>';
                
                    die();
                    }
                } //controllo se l'utente è capitano di un'altra squadra
                $sqlSqGiaIscritta = "SELECT COUNT(DISTINCT squadra)
                    FROM giocatori
                    WHERE squadra != :squadra AND codiceFiscale = :codiceFiscale AND capitano = 1";


                    $stmtSqGiaIscritta = $pdo->prepare($sqlSqGiaIscritta);
                    $stmtSqGiaIscritta->bindValue(':squadra', $squadra);
                    $stmtSqGiaIscritta->bindValue(':codiceFiscale', $codiceFiscaleC);

                    $stmtSqGiaIscritta->execute();
                    
                    $countSqGiaIscritta = $stmtSqGiaIscritta->fetchColumn();
                    if($countSqGiaIscritta>0){ //se si, blocco

                    echo '<script>alert("Hai già iscritto una squadra!"); window.history.back(); </script>';
                
                    die();
                    }


                

            
                $counterCap=0;
                $codiceFiscaleCap;
                foreach($fileContent as $line) { //controllo se nel file è presente correttamente il capitano
                    if (trim($line) !== '') {
                    // Suddividi la riga in base agli spazi
                        $parts = explode('-', $line);
                        
                        
                        
                        if (count($parts) >= 3) {
                        $nome = trim($parts[0]);
                        $cognome = trim($parts[1]);
                        $codiceFiscale=trim($parts[2]);
                        if (count($parts) > 3 && trim($parts[3]) === "capitano") {
                           
                            $codiceFiscaleCap=$codiceFiscale;
                            $counterCap++;
                        }
                        }else{
                            echo'<script>alert("dati mancanti nel file");window.history.back();</script>';
                            die();
                        }
                        if($counterCap>1){
                            break;
                        }
                        
                       
                    }
                }
                if($counterCap===0){
                    echo'<script>alert("capitano assente");window.history.back();</script>';
                    die();
                }else if($counterCap>1){
                    echo'<script>alert("Ci deve essere solo un capitano, che deve corrispondere all\'utente che registra la squadra");window.history.back();</script>';
                    die();
                }else{
                    
                    if($codiceFiscaleCap!==$codiceFiscaleC){
                        echo'<script>alert("Solo il capitano della squadra può iscriverla!"); window.history.back(); </script>';
                        die();
                    }
                }

                
                $giocatoriDoppi=[];
                
                foreach($fileContent as $line) { //controllo che i giocatori nella lista non facciano già parte di una squadra
                    if (trim($line) !== ''){
                        // Suddividi la riga in base agli spazi
                            $parts = explode('-', $line);
                        
                           
                        $capitano= false;
                        if (count($parts) >= 3) {
                        $nome = trim($parts[0]);
                        $cognome = trim($parts[1]);
                        $codiceFiscale=trim($parts[2]);
                       
                        }

                            $sqlGiocDoppi = "SELECT COUNT(*)
                            FROM giocatori g
                            where g.CodiceFiscale=:codiceFiscale  and squadra!=:squadra";
                        
                            $stmtGiocDoppi = $pdo->prepare($sqlGiocDoppi);
                            $stmtGiocDoppi->bindValue(':codiceFiscale', $codiceFiscale);
                            $stmtGiocDoppi->bindValue(':squadra', $squadra);
                    

                            
                            $stmtGiocDoppi->execute();

                            $countGiocDoppi = $stmtGiocDoppi->fetchColumn();
                          

                            if ($countGiocDoppi > 0) { //se si, riempio l'array con i giocatori doppi
                                array_push($giocatoriDoppi, "$nome $cognome $codiceFiscale");
                        }
                    }
                

                        
                }
                
                foreach( $giocatoriDoppi as $g){
                    
                // Genero una stringa con tutti gli elementi dell'array separati da uno spazio
                $giocatoriDoppiString = implode(' ', $giocatoriDoppi);

                //sistemo eventuali caratteri speciali in modo che non interferiscano con il codice JavaScript
                $giocatoriDoppiString = htmlspecialchars($giocatoriDoppiString, ENT_QUOTES);

                // Stampo l'alert con la stringa generata
                echo "<script>alert('I seguenti giocatori sono già iscritti in altre squadre allo stesso torneo: $giocatoriDoppiString'); window.history.back(); </script>";
                die();


                    
                }
                //controllo se l'utente ha già iscritto la squadra una volta e sta aggiornando la rosa
                $sqlAgg = "SELECT COUNT(DISTINCT squadra)as NumSquadre
                FROM giocatori
                WHERE squadra=:squadra and codiceFiscale=:codiceFiscale and capitano=1 ";

                $stmtAgg = $pdo->prepare($sqlAgg);
                $stmtAgg->bindValue(':squadra', $squadra);
                $stmtAgg->bindValue(':codiceFiscale', $codiceFiscaleC);
                
                $stmtAgg->execute();

                $resultAgg = $stmtAgg->fetchColumn();
            
                if($resultAgg>0){
                    // se si, cancello i giocatori precedenti                  
                    

                        $sqlDelG = "DELETE from giocatori where squadra=:squadra";
                        $stmtDelG = $pdo->prepare($sqlDelG);
                        $stmtDelG->bindValue(':squadra', $squadra);
                       
                        $stmtDelG->execute();   
                        $sqlDelGi = "DELETE FROM giocatoriiscritti WHERE codiceFiscale IN (SELECT codiceFiscale FROM giocatori WHERE squadra = :squadra)";
                        $stmtDelGi = $pdo->prepare($sqlDelGi);
                        $stmtDelGi->bindValue(':squadra', $squadra);
                        $stmtDelGi->execute();

                        $stmtDelGi->execute();                 
                
                    }else{
                    //se no, inserisco la squadra                        
                 
                    $sqlInsSq = "INSERT INTO squadre (squadra) VALUES (:squadra)";
                    $stmtInsSq = $pdo->prepare($sqlInsSq);
                    
                    $stmtInsSq->bindValue(':squadra', $squadra);
                    
                    $stmtInsSq->execute();
                        

                    }
                
               
                foreach($fileContent as $line) { //scorro il file per linee
                    if (trim($line) !== '') {
                        // Suddividi la riga in base agli spazi
                        $parts = explode('-', $line);

                    
                    
                        $capitano=false;
                        if (count($parts) >= 3) {
                            $nome = trim($parts[0]);
                            $cognome = trim($parts[1]);
                            $codiceFiscale=trim($parts[2]);
                            if (count($parts) > 3 && trim($parts[3]) === "capitano") {
                                $capitano = true;
                            }
                        }
                        //cerco eventuali giocatori già iscritti nel db (il capitano necessariamente)
                        $sqlCercaGiocIscritti="SELECT username
                                               from iscritti
                                               where codiceFiscale=:codiceFiscale";
                        $sqlCercaGiocIscritti = $pdo->prepare($sqlCercaGiocIscritti);
                        $sqlCercaGiocIscritti->bindValue(':codiceFiscale', $codiceFiscale);
                        $sqlCercaGiocIscritti->execute();
                        $usernameGiocIscr=$sqlCercaGiocIscritti->fetchAll(PDO::FETCH_ASSOC);
                        
                        
                                                
                        
                        // Salva i giocatori nel database
                        $sqlInsG = "INSERT INTO giocatori (codiceFiscale, squadra, nome,cognome,capitano) VALUES (:codiceFiscale, :squadra, :nome, :cognome, :capitano)";
                        $stmtInsG = $pdo->prepare($sqlInsG);
                    
                        $stmtInsG->bindValue(':codiceFiscale', $codiceFiscale);
                        
                        $stmtInsG->bindValue(':nome', $nome);
                        
                        $stmtInsG->bindValue(':cognome', $cognome);
                        
                        $stmtInsG->bindValue(':squadra', $squadra);
                        
                        $stmtInsG->bindValue(':capitano', $capitano);
                     
                        $stmtInsG->execute();

                        if(!empty($usernameGiocIscr)){//se ci sono, salvo i giocatori iscritti nel db(il capitano necessariamente)
                            $sqlInsGi = "INSERT INTO giocatoriiscritti (codiceFiscale, username) VALUES (:codiceFiscale, :username)";
                            $stmtInsGi = $pdo->prepare($sqlInsGi);
                        
                            $stmtInsGi->bindValue(':codiceFiscale', $codiceFiscale);
                                                    
                            $stmtInsGi->bindValue(':username', $username);
                         
                            $stmtInsGi->execute();

                        }
                        
                    }
                }
                
                   
                    
                
                //controllo se la squadra era già nella tabella partecipazione
                $sqlSqInTorneo = "SELECT COUNT(*)
                                  from partecipazione
                                  where torneo=:torneo and squadra=:squadra";

                $stmtSqInTorneo = $pdo->prepare($sqlSqInTorneo);
                
                $stmtSqInTorneo->bindValue(':squadra', $squadra);
                $stmtSqInTorneo->bindValue(':torneo', $torneo);
                
                $stmtSqInTorneo->execute();
                
                $countSqInTorneo = $stmtSqInTorneo->fetchColumn();
                
                if($countSqInTorneo==0){//se no, la inserisco, inserendola nel primo girone libero              
                    
                
                    $squadrePerGirone=($numeroSquadre===20)?5:4;

                    $girone=$NsquadreTorneo/$squadrePerGirone; //calcolo il girone dividendo il numero di squadre presenti nel torneo
                                                                //e il numero di squadre per ogni girone
                    $girone=$girone+1;
                    $lettera = chr(64 + $girone);
                    
                    $sqlInsPart = "INSERT INTO partecipazione(squadra, torneo, girone) VALUES (:squadra, :torneo, :girone)";
                    $stmtInsPart = $pdo->prepare($sqlInsPart);
                    
                    $stmtInsPart->bindValue(':squadra', $squadra);
                    $stmtInsPart->bindValue(':torneo', $torneo);
                    $stmtInsPart->bindValue(':girone', $lettera);

                    
                    $stmtInsPart->execute();
                        

                }

                //salvo i dati in var di sessione per stampare la rosa al termine dell'elaborazione
                $_SESSION['submit_success']=true;
                $_SESSION['id']=$id;
                $_SESSION["squadra$id"]=$squadra;
                $_SESSION["fileContent$id"]= file($_FILES["file$id"]['tmp_name']);

               
                   
            
                

                echo'<script>alert("iscrizione squadra avvenuta con successo!"); window.history.back();</script>';
                die();
            
                }else{
                    echo'<script>alert("campi squadra o file vuoti");window.history.back();</script>';
                    die();
                }
            
            

            }   
        catch (PDOException $e) {
            die($e->getMessage());
        }
    
}
}else{
    
    header("Location:../html/index.html?prenotazione=0");
    die(1);
}
?>