<?php
session_start();
$_SESSION = array();
if(isset($_SESSION['username'])){  
    session_destroy();
        
    // Ritorno una risposta al client
    echo json_encode(['status' => 'success']);
}else{
    echo "errore: utente non loggato";
}

?>