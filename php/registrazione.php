<!DOCTYPE html>
<html lang="it">
    <head>
        
        
    <title>4 Strade Sports Centre-Registrazione</title>

        <meta charset="utf-8">
        <meta name="author" content="Luca Cecchi">
        <meta name="viewport" content="width=device-width">
        <link rel="stylesheet" type="text/css" href="../css/registrazione.css">
        <script src="../js/registrazione.js"></script>
        <link rel="icon" href="../icons/calcio.ico" type="image/ico">
        


    </head>
    <body>

        <h1>
            Registrati qua per prenotare il campo per il tuo sport preferito con un click!
        </h1>
    

    <form method="POST"  onsubmit="return controlli()"action="iscrizione.php" >
        
        <label>
            Nome:
        </label>
        <input id="nome" name="nome" type="text" pattern="^[A-Z][a-z]+$" required placeholder="Marco">
        
        <label>
            Cognome:
        </label>
        <input id="cognome" name="cognome" type="text" pattern="^[A-Z][a-z]+$" required placeholder="Rossi">
        
        <label>
            email:
        </label>
        <input id="email" name="email" type="email" pattern="(.+)@([^\.].*)\.([a-z]{2,})"required placeholder="example@exaple.com">
        
        <label>
            telefono:
        </label>
        <input id="telefono" name="telefono" type="tel" pattern="[0-9]{10}" required placeholder="3333333333">
        <label>
            Username:
        </label>
        <input id="username2" name="username" type="text" pattern="^(.*[a-zA-Z]){4,}.*$" required autocomplete="username" placeholder="MarcoRossi02">
        
        <label>
            Password:
        </label>
        <input id="Password2" name="password" type="password" pattern="^(?=.*[A-Z])(?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]).{8,}$" required autocomplete="current-password" placeholder="Password!">
        
        <label>
            Codice Fiscale
        </label>
        <input id="codicefiscale" name="codicefiscale" type="text" pattern="^[A-Z]{6}\d{2}[ABCDEHLMPRST]\d{2}[A-Z]\d{3}[A-Z]$" required placeholder="Inserisci il codice fiscale">
        <button id="button2">Registrati</button>
       
    </form>

</body>

</html>