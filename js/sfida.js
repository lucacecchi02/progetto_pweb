"use strict";
document.addEventListener("DOMContentLoaded", function(){
    modificaAzione(); 
    lanciaSfida();
    nessuna();
})
let Username = sessionStorage.getItem('username'); //recupero l'username


let cancellaB=false; //variabile che determina se il bottone deve cancellare o no

function modificaAzione(){ //funzione per settare il bottone a cancella o accetta 

      fetch('../php/recupera_sfide.php',{ //effettuo una richiesta per ottenere le sfide dell'utente
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },

    })
    .then((response) => {
        console.log(response);
       return response.json();})
    .then(data => {
        console.log(data)
        
        let resultSet;

        // Accedi ai risultati delle prenotazioni passate
         resultSet = data;
         
        
    
    
        for(let i=0; i<resultSet.length; i++){ //scorro i resultSet delle sfide
          
            let user=resultSet[i]['username']; //recupero l'username del record sfida
            let button=document.getElementById("butt-"+i); //recupero riferimento al bottone del box corrispondente al record
    
            if(user===Username){ //se gli username sono uguali setto il bottone a cancella
                
                button.setAttribute("class", "cancella");
                button.innerText="Cancella";
                cancellaB=true;
                
            }else{ //altrimenti setto il bottone a accetta
                button.setAttribute("class", "accetta");
                button.innerText="Accetta";
            

            }
        }
        
    })
        
.catch((error) => {
    console.error('Si è verificato un errore durante la richiesta:', error);
  });

}




function lanciaSfida(){ //funzione che ripristina il form dopo il lancio della sfida e manda una conferma
        
    let urlParams = new URLSearchParams(window.location.search);
   
    // Recupera il valore del parametro inserisci_sfida
    let inserisci_sfida= urlParams.get('inserisci_sfida');
  
    if(inserisci_sfida==="1"){ //se è 1 lancio l'alert di conferma e tolgo il parametro dall'url per evitare che rilanci l'alert
        alert("Sfida lanciata!");
       
        let url = new URL(window.location.href);
        let strings = new URLSearchParams(url.search);
        strings.delete('inserisci_sfida');
        url.search = strings.toString();
        window.location.replace(url.toString());

    }
   
}



function sfida(user, dataP, campo,orario,ore){ //funzione per accettare/rifiutare le sfide
 
    

    document.getElementById('usernameInput').value = user;
    document.getElementById('dataPInput').value = dataP;
    document.getElementById('campoInput').value = campo;
    document.getElementById('orarioInput').value = orario;
    document.getElementById('numeroOreInput').value = ore;

    if(cancellaB){
        document.getElementById('accetta_rifiutaForm').action="../php/cancella_prenotazioni.php";
        
    }
    document.getElementById('accetta_rifiutaForm').submit();



}

function nessuna(){ //funzione per lo stile della bacheca
    let boxes=document.getElementsByClassName("box"); //recupero riferimento ai box sfide
    if(boxes.length===0){ //se non ce ne sono aggiungo un p di testo
        
        let msg=document.createElement("p");
        msg.id="msg";
        msg.innerText="Non ci sono sfide disponibili per i prossimi giorni";
        let section=document.getElementById("sfide");
        section.appendChild(msg);

    }else{ //altrimenti lo cancello se c'era e ne è stata aggiunta un'altra
      
        let msg=document.getElementById("msg");
        if(msg){
            let section=document.getElementById("sfide");
        section.removeChild(msg);

        }
    }
}

