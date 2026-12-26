"use strict";
let pos = 1;//indice per le foto
function ScorriFoto(n, auto=1){ //funzione per scorrere le foto, se auto è 1 scorrimento automatico, altrimenti manuale
    let foto = document.getElementsByClassName("immagini_scorrevoli");//recupero riferimento alle foto

    if(auto===0) // se auto==0 imposto lo scorrimento manuale
    clearInterval(timerid);

    //se 
    if (n> foto.length) {
        pos = 1;
    }

    if (n < 1) {
        pos= foto.length;
    }
    for (let t = 0; t < foto.length; t++) {
        if (t === pos-1) { //imposto visibile la foto corrente
            foto[t].classList.add("visible");
        } else { //rendo le altre foto invisibili
            foto[t].classList.remove("visible");
        }
    }
    if(auto===0)//se avevo disattivato lo scorrimento automatico, dopo uno scorrimento manuale lo riattivo
    timerid=setInterval(() => {
        ScorriAutomaticamente(1); 
    }, 5000);
}

function ScorriF(i,auto=1) {
    pos+=i;
    ScorriFoto(pos, auto);
}
    

function ScorriAutomaticamente(auto) {
    if (auto === 1) {
        ScorriF(1, 1); 
    }
}
let posP=1;

function ScorriScritta(n){
    let scritta=document.getElementsByClassName("scritta_scorrevole");

if (n> scritta.length) {
    posP = 1;
}

if (n< 1) {
    posP= scritta.length;
}
for (let t = 0; t < scritta.length; t++) {
    if (t === posP-1) {
        scritta[t].classList.add("visibile");
    } else {
        scritta[t].classList.remove("visibile");
    }
}
}

function ScorriP(i) {
    posP+=i;
    ScorriScritta(posP);
}
    

function ScorriScrittaauto(auto){
    if (auto === 1) {
        ScorriP(1, 1); 
    }
}
// Avvia lo scorrimento automatico ogni 5 secondi
let timerid=setInterval(() => {
    ScorriAutomaticamente(1); 
}, 5000);

let timerid2=setInterval(() => {
    ScorriScrittaauto(1); 
}, 3000);

let username;
let loggato=false;

function loggatof(){ //funzione che modifica la home se l'utente è loggato
  

        fetch("../php/username.php",{ //recupero l'username
            method: 'GET'
        })


        .then((response) => {
            console.log(response);
            return response.json();})
        .then((data) => {
            console.log(data);
            if(data.loggato){
            username=data.username;
            loggato=true;
                    
            let blog=document.getElementById("accedi");

        
            blog.onclick=logout;
            blog.innerText="Logout";
           
            
      
      

            if (!sessionStorage.getItem('primoAccesso')) { //evito che refreshando la pagina o tornando alla home si ripresenti il messaggio
                
            
                alert('Benvenuto ' + username);
            
                sessionStorage.setItem('primoAccesso', 'true');
                sessionStorage.setItem('username', username );
                
            }
        }
        })


        .catch((error) => {
            console.error('Si è verificato un errore durante la richiesta:', error);
        });
    }

   
   
        






function logout(){ //funzione per il logout
    fetch("../php/logout.php",{ //fetch al file php che elimina la var di sessione e il cookie
        method: 'GET'
    })

    .then((response)=>{
        console.log("Successo:", response);
        
        let blog=document.getElementById("accedi"); //reimposto il bottone per l'accesso
        blog.onclick=accedi;
        blog.innerText="Accedi";
        loggato=false;
        sessionStorage.removeItem('primoAccesso'); //elimino la variabile session storage che bloccava il messaggio di accesso
        sessionStorage.removeItem('username');
        alert("Logout effettuato con successo!");
        username='';

    })
    
   
    .catch((error) => {
    console.error('Si è verificato un errore durante la richiesta:', error);
    });
        
}

       

       
function accedi() { //funzione per aprire il form di login
        
    clearInterval(timerid); //blocco lo scorrimento automatico di immagini e scritte
    clearInterval(timerid2);  
    let p=document.getElementById("login1"); //recupero riferimento al form nascosto per il login

    p.style.display= "block"; //rendo visibile il form

           
    let sfondo=document.getElementById("sfondo"); //recupero riferimento al div sfondo

    sfondo.style.filter="blur(200px)"; //imposto un effetto di blur per sfocare lo sfondo
    let form=document.getElementById("formlogin");
    form.style.backgroundColor="white";
  
}

window.onclick= function(e){ //funzione per tornare indietro senza loggarsi
  
    let login=document.getElementById("login1"); //rif al login
    let button=document.getElementById("accedi"); //rif al bottone per il submit dei dati per il login
    let sfondo=document.getElementById("sfondo"); //rif allo sfondo

    //se clicco fuori dal form torno alla home e riparte lo scorrimento automatico
    if(login!== e.target && !login.contains(e.target) && e.target!==button){
        login.style.display="none";
    
        sfondo.style.filter="none";
        timerid=setInterval(ScorriAutomaticamente, 5000);

        timerid2=setInterval(ScorriScrittaauto, 3000);

        let QueryString = new URLSearchParams(window.location.search);
        if (QueryString.has('prenotazione')){ //se sono ritornato nella finestra del login perché ho tentato di prenotare senza essere loggato, cancello la query string

            let prenotazione = decodeURIComponent(QueryString.get('prenotazione'));
            if (prenotazione==="0"){
        
                            
                let url = new URL(window.location.href);

                let strings = new URLSearchParams(url.search);


                strings.delete('prenotazione');

                url.search = strings.toString();

                window.location.replace(url.toString());


        
            }
        }
            
   
    }
}
    
      
function login(){ //funzione per il login
    //recupero riferimenti agli input 
    let username=document.getElementById("Username1").value;
    let password=document.getElementById("Password1").value;

    //controllo che username e password rispettino i parametri
    let regex=/^(.*[a-zA-Z]){4,}.*$/;
    if(username === "" ||  username ===' '){
      alert("Errore: username vuoto");
      return;
    }
    const b=regex.test(username)
    if(!b){
      alert("Errore: username non valido, deve contenere almeno 4 lettere");
      return;
    }

    if (password === "" || password===' '){
        alert("Errore: password vuota, inserire una password di almeno 8 caratteri");
        return;
    }else if(password.length<8){
        alert("Errore: password troppo corta, inserire una password di almeno 8 caratteri");
        return;
    }
    regex=/^(?=.*[A-Z])(?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]).{8,}$/;
  
    const b1=regex.test(password)
    if(!b1){
        alert("Errore: la password deve contenere almeno 8 caratteri, una lettera maiuscola e un carattere speciale: ?=.*[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]")
        return;
    }


}


function areaPersonale() { //funzione che blocca l'accesso o meno all'area personale in base al login
    
    
    if (username !== '' && loggato === true) {
        window.location.href = "../php/area_personale.php";
    } else {
       
        
        alert("Effettuare il login per accedere ad Area Personale");
        

    }
}


document.addEventListener("DOMContentLoaded", prenotazioneFallita);

function prenotazioneFallita(){ //se ritorno alla home perché ho tentato di fare determiante azioni da non loggato,
                                //lancio un alert e apro il form del login

    
    let QueryString = new URLSearchParams(window.location.search);

    if (QueryString.has('prenotazione')){

        let prenotazione = decodeURIComponent(QueryString.get('prenotazione'));
        if (prenotazione==="0"){
        alert("Effettuare il login");
        accedi();

        }

    }
}