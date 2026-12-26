"use strict"
  function controlli() {
    

    const pass = document.getElementById("Password2"); //recupero rif all'input per la password
    
    let password = pass.value; //recupero il valore
    let nome= document.getElementById("nome").value;
    let cognome=document.getElementById("cognome").value;
    let regex=/^[A-Z][a-z]+$/
    
    if(nome==='' || !regex.test(nome)){
      alert("Errore: nome vuoto o errato(la prima lettera deve essere maiuscola e almeno 2 lettere)");
      return false
    }
    if(cognome==='' || !regex.test(cognome)){
      alert("Errore: cognome vuoto o errato(la prima lettera deve essere maiuscola e almeno 2 lettere)");
      return false
    }
    if (password === "" || password===' '){
      alert("Errore: password vuota, inserire una password di almeno 8 caratteri");
      return false;

    }else if(password.length<8){
       alert("Errore: password troppo corta, inserire una password di almeno 8 caratteri");
        return false;
    }
    regex=/^(?=.*[A-Z])(?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]).{8,}$/;
    
    const b=regex.test(password)
    if(!b){
        alert("Errore: la password deve contenere almeno 8 caratteri, una lettera maiuscola e un carattere speciale: ?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]")
        return false;
    }

    const mail = document.getElementById("email").value;
    
    if (mail === "" ||  mail ===' '){
      alert("Errore: email vuota");
      return false;
    }
    regex=/(.+)@([^\.].*)\.([a-z]{2,})/;
    
    const b1=regex.test(mail)
    if(!b1){
        alert("Errore: email non valida");
        return false;
    }

    const telefono=document.getElementById("telefono").value;

    if(telefono === "" ||  telefono ===' '){
      alert("Errore: numero di telefono vuoto");
      return false;
    }

    regex= /[0-9]{10}/;
    const b2=regex.test(telefono)
    if(!b2){
      alert("Errore: numero di telefono non valido, deve contenere 10 cifre");
      return false;
    }

    const username=document.getElementById("username2").value;

    if(username === "" ||  username ===' '){
      alert("Errore: username vuoto");
      return false;
    }
    regex=/^(.*[a-zA-Z]){4,}.*$/;
    
    const b3=regex.test(username)
    if(!b3){
      alert("Errore: username non valido, deve contenere almeno 4 lettere");
      return false;
    }
    const codiceFiscale=document.getElementById("codicefiscale").value;
    if(codiceFiscale==='' || codiceFiscale===' '){
      alert("Errore: codice fiscale vuoto");
      return false;

    }
    regex= /^[A-Z]{6}\d{2}[ABCDEHLMPRST]\d{2}[A-Z]\d{3}[A-Z]$/
    const b4=regex.test(codiceFiscale);
    if(!b4){
      alert("Errore: codice fiscale non valido");
      return false;
    }
    return true;

}