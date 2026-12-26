<?php
require "database.php";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //controllo input
        
    if( !isset($_POST["username1"]) || !isset($_POST["password1"]) ){
        echo '<script>alert("Inserire tutti i valori");window.history.back();</script>';
        die(1);
    }
    $username=$_POST["username1"];

    $password=$_POST["password1"];



    if( empty($username)  || empty($password)){
        echo '<script>alert("Inserire tutti i valori");window.history.back();</script>';
        die(1);
    }

    if(!preg_match('/^.{4,}$/', $username)){
        echo '<script>alert("email non valida");window.history.back();</script>';
        die(1);
    }

    if(!preg_match('/^(?=.*[A-Z])(?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]).{8,}$/', $password)){
        echo '<script>alert("password non valida, deve contenere almeno 8 caratteri, una maiuscola e un carattere speciale: ?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]");window.history.back();</script>';
        die(1);
    }

    try {
        $pdo = new PDO(CONN_STRING, DBUSER, DBPASS);

    
        //cerco l'hash dell'utente
        $sql = "SELECT hash FROM iscritti WHERE username = :username ";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':username', $username);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row){
            $hash = $row['hash'];
        }else{ // se non la trovo blocco il login
            echo "<script>alert('Username non trovato'); 
                window.history.back();
                </script>";
            die();
        }
        //verifico la password
        if(!password_verify($password, $hash)){
            echo "<script>alert('Password Errata'); 
                window.history.back();
                </script>";
            die();

        }
        else{
            //se coincide, avvio la sessione e creo il cookie
            session_start(); 
        
        $_SESSION['username'] = $username; 
        
        $_SESSION['primo_accesso']=true;

        header("Location: ../html/index.html");
        exit();
        }

    } catch (PDOException $e) {
        echo ("<script>alert('Login fallito'); 
            window.history.back();
            </script>");
        die($e->getMessage());
    }




}
?>