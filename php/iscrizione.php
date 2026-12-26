
<?php


require "database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') { //controllo input
    if(!isset($_POST["nome"]) || !isset($_POST["cognome"]) || !isset($_POST["username"]) || !isset($_POST["email"]) || !isset($_POST["password"]) || !isset($_POST["telefono"]) || !isset($_POST["codicefiscale"])){
        echo '<script>alert("Inserire tutti i valori");window.history.back();</script>';
        die();
    }

    $nome= $_POST["nome"];
    $cognome= $_POST["cognome"];
    $username=$_POST["username"];
    $email= $_POST["email"];
    $password= $_POST["password"];
    $telefono= $_POST["telefono"];
    $codiceFiscale=$_POST['codicefiscale'];


    if(empty($nome) || empty($cognome) || empty($username) || empty($email) || empty($password) || empty($telefono) || empty($codiceFiscale)){
        echo '<script>alert("Inserire tutti i valori");window.history.back();</script>';
        die();
    }
    

    if(!preg_match('/^[A-Z][a-z]+$/', $nome)){
        echo '<script>alert("nome non valido");window.history.back();</script>';
        die();
    }


    if(!preg_match('/^[A-Z][a-z]+$/', $cognome)){
        echo '<script>alert("cognome non valido");window.history.back();</script>';
        die();
    }


    if(!preg_match('/[0-9]{10}/', $telefono)){
        echo '<script>alert("numero di telefono non valido");window.history.back();</script>';
        die();
    }


    if(!preg_match('/(.+)@([^\.].*)\.([a-z]{2,})/', $email)){
        echo '<script>alert("email non valida");window.history.back();</script>';
        die();
    }

    if(!preg_match('/^(?=.*[A-Z])(?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]).{8,}$/', $password)){
        echo '<script>alert("password non valida, deve contenere almeno 8 caratteri, una maiuscola e un carattere speciale: ?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]");window.history.back();</script>';
        die();
    }

    if(!preg_match('/^.{4,}$/', $username)){
        echo '<script>alert("username non valido");window.history.back();</script>';
        die();
    }

    if(!preg_match('/^[A-Z]{6}\d{2}[ABCDEHLMPRST]\d{2}[A-Z]\d{3}[A-Z]$/', $codiceFiscale)){
        echo '<script>alert("Codice Fiscale non valido");window.history.back();</script>';
        die();
    }

    try {
        $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);


        $sql = "SELECT COUNT(*) as iscritto FROM iscritti WHERE codiceFiscale = :codiceFiscale";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':codiceFiscale', $codiceFiscale);
        $stmt->execute();

        $count = $stmt->fetchColumn();
        //se esiste già un utente con quel codice fiscale, blocco l'iscrizione
        if ($count > 0) {
            echo '<script>alert("C\'è già un iscritto con lo stesso codice fiscale");window.history.back();</script>';
        
            die();
        }

        
        
        //se esiste già un utente con quela email, blocco l'iscrizione
        $sqlMail = "SELECT COUNT(*) as iscritto FROM iscritti WHERE email = :email";
        $stmtMail = $pdo->prepare($sqlMail);
        $stmtMail->bindValue(':email', $email);
        $stmtMail->execute();

        $countMail = $stmtMail->fetchColumn();
        
        if ($countMail > 0) {
            echo '<script>alert("C\'è già un iscritto con la stessa email");window.history.back();</script>';
            die();
        }



    
        
        //se esiste già un utente con quell'username, blocco l'iscrizione
        $sqlUs = "SELECT COUNT(*) as iscritto FROM iscritti WHERE username = :username";
        $stmtUs = $pdo->prepare($sqlUs);
        $stmtUs->bindValue(':username', $username);
        $stmtUs->execute();

        $countUs = $stmtUs->fetchColumn();
        
        if ($countUs > 0) {
            echo '<script>alert("C\'è già un iscritto con lo stesso username");window.history.back();</script>';
            die();
        }
          //se esiste già un utente con quell'username, blocco l'iscrizione
          $sqlTel = "SELECT COUNT(*) as iscritto FROM iscritti WHERE telefono = :telefono";
          $stmtTel = $pdo->prepare($sqlTel);
          $stmtTel->bindValue(':telefono', $telefono);
          $stmtTel->execute();
  
          $countTel = $stmtTel->fetchColumn();
          
          if ($countTel > 0) {
              echo '<script>alert("C\'è già un iscritto con lo stesso numero di telefono");window.history.back();</script>';
              die();
          }
    } catch (PDOException $e) {
        die($e->getMessage());
    }

    $hash =  password_hash($password, PASSWORD_BCRYPT);
    //inserisco l'utente
    $sqlIns = "INSERT INTO iscritti (nome, cognome, username, email, `hash`, telefono, codiceFiscale) 
    VALUES (:nome, :cognome, :username, :email, :hashP, :telefono, :codiceFiscale)";


    $stmtIns = $pdo->prepare($sqlIns);

    $stmtIns->bindValue(':nome', $nome);
    $stmtIns->bindValue(':cognome', $cognome);
    $stmtIns->bindValue(':username', $username);
    $stmtIns->bindValue(':email', $email);
    $stmtIns->bindValue(':hashP', $hash);
    $stmtIns->bindValue(':telefono', $telefono);
    $stmtIns->bindValue(':codiceFiscale', $codiceFiscale);

    $stmtIns->execute();

    $countIns = $stmtIns->rowCount();
    //se l'inserimento ha successo creo la sessione, la variabile di sessione username e il cookie
    if($countIns==1){
        session_start(); 

        
        $_SESSION['username'] = $username; 
        $_SESSION['primo_accesso']=true;
        setcookie('loggato', 'true',0, '/');
        
        //rediercto alla home
        header("Location: ../html/index.html");
        exit();
    }else {
      echo '<script>alert("Errore: non inserito");window.history.back();</script>';
      die();
    }

}
?>