"use strict";
document.addEventListener('DOMContentLoaded', function(){
  disabilitaDateVecchie()
  mostraPopUp()
  stato();


});
function controlli(e){

    let form=e.target;

    let campo=form.querySelector("select[name='campo']").value;
    let orario=form.querySelector("select[name='orario']").value;
    let data=form.querySelector("input[name='invio_data']").value;
    let ore=form.querySelector("select[name='numero_ore']").value;

  if (campo != 'Campo da calcetto a 5' && campo != 'Campo da calcetto a 5 coperto' && campo != 'Campo da calcio a 7') {
   
    alert("Campo non valido");
    
    return false;
  }

  if (!/^([1][0-9]|2[0-2])(\.5)?$/.test(orario)) {
    alert("Orario non valido");
    
    return false;
  }

  if (!/^(\d{4})-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/.test(data)) {
    alert("Formato data non valido");
    
    return false;
  }

  if (ore !== "1" && ore !== "2" && ore !== "1.5") {
    
    alert("Numero di ore non valido");
    
    return false;
  }
  return true;
}
function disabilitaDateVecchie(){ //funzione per disabilitare date passate nell'input data
let oggi = new Date(); //recuepro la data di oggi

let anno = oggi.getFullYear(); //recupero l'anno corrente
let mese = oggi.getMonth() + 1; //calcolo il mese corretto
let giorno = oggi.getDate(); //recupero il giorno
                              //creo la stringa data corretta
if(mese<10)mese='0'+mese; 
if(giorno<10)giorno='0'+giorno;

let dataC=anno+'-'+mese+'-'+giorno;
        
  // Imposto la data minima per l'input
  document.getElementById("invio_data").min = dataC;
}




function fcambiato(e, prenotazione){ //funzione che individua gli elementi che sono stati cambiati e chiama la copriOccupati
    //aggiungo all'elemento cambiato una classe
    if(e.target.id==="campo" && prenotazione===true)
       mostraImmagine(e.target.value);

    if(e.target.value!==''){
      
        e.target.classList.add("cambiato")
        
    }else{
        e.target.classList.remove("cambiato");

    }
    //recupero gli input
    let input1=document.getElementById("campo");
    
    let input2=document.getElementById("invio_data");
    
    let input3=document.getElementById("numero_ore");
    //recupero tutti  gli elementi cambiati
    let cambiati=document.getElementsByClassName("cambiato");
    cambiati=Array.from(cambiati);

    //se sono cambiati campo data e numero di ore mostro gli orari disponibili
    if(cambiati.indexOf(input1)>=0 && cambiati.indexOf(input2)>=0 && cambiati.indexOf(input3)>=0){
        copriOccupati();
    }
}

  
            
function copriOccupati(){ //funzione che disabilita gli orari non disponibili
    let campo=document.getElementById("campo").value;
    
    let data=document.getElementById("invio_data").value;
    
    let numero_ore=document.getElementById("numero_ore").value;

    let inserisciSfida=document.querySelector('input[name="inserisci_sfida"]');
    let url;
    //creo l'url corretto a seconda che l'utente invii una prenotazione o una sfida
    if(inserisciSfida){
   
      url="../php/prenotazioni.php?campo="+ campo +"&invio_data=" + data+"&numero_ore="+ numero_ore+"&inserisci_sfida=1";
    }else{
      url="../php/prenotazioni.php?campo="+ campo +"&invio_data=" + data+"&numero_ore="+ numero_ore;
    }


    fetch(url,{
    method: 'GET',
    headers: {
      'Content-Type': 'application/json',
    },
  })
//recupero gli orari da disabilitare
  .then((response) => {
  console.log(response);
 return response.json();})
  .then((data) => {
    console.log(data);
    let orario=document.getElementById("orario");
    
    let orari=orario.options;
    for(let o of orari){
        
        o.disabled=false; //riabilito gli orari disabilitati dalla precedente selezione di input
    }
    for(let d of data){
        
        
        let oraroDaDisabilitare=orario.querySelector('option[value="' + d + '"]');
      
     
     
        oraroDaDisabilitare.disabled=true; //disabilito gli orari
        }
        
    })
  .catch((error) => {
    console.error('Si è verificato un errore durante la richiesta:', error);
  });
   }
  
   function mostraPopUp() {
    let urlParams = new URLSearchParams(window.location.search);
  
    // Recupero i valori dei parametri dall'URL
    let inserisciSfida = urlParams.get('inserisci_sfida');
    let campo = urlParams.get('campo');
    let data = urlParams.get('data');
    let orario = urlParams.get('orario');
    if(orario){
    let PartiOrario=orario.split('.');
    if(PartiOrario.length>1){
      orario=PartiOrario[0]+':'+PartiOrario[1]*6;
    }
  }
    let numOre = urlParams.get('numOre');

    if (inserisciSfida === "0") { //se ho una prenotazione creo la finestra di riepilogo
      let nuovaFinestra = window.open("", "_blank", "width=700,height=400,top=100,left=100");
      nuovaFinestra.document.open();
      // Scrivi del testo nella nuova finestra
      nuovaFinestra.document.write("<html><head><title>Nuova Finestra</title></head><body>");
  
      nuovaFinestra.document.write("<h2>Prenotazione avvenuta con successo!</h2>");
      nuovaFinestra.document.write("<h1>Riepilogo Prenotazione</h1>");
      nuovaFinestra.document.write("<p>Data: " + data + "</p><p>Campo: " + campo + "</p><p>Orario: " + orario + "</p><p>Ore: " + numOre + "</p>");
      nuovaFinestra.document.write("<p>La cancellazione può essere effettuata fino a 30 minuti prima dell'orario prenotato.</p>");
      nuovaFinestra.document.write("</body></html>");
  
      // Chiudo il flusso di scrittura
      nuovaFinestra.document.close();
      setTimeout(function () {
        nuovaFinestra.close();
      }, 5000);
      
    // Rimuovo tutti i parametri dall'URL
history.replaceState(null, null, window.location.pathname);
    }

  }
  
  

function stato(){ //funzione che disabilita lato client i campi non disponibili
 
  fetch("../php/stato_campi.php",{ //richiedo con una fetch i campi disponibili
  method: 'GET',
  headers: {
    'Content-Type': 'application/json',
  },
})

.then((response) => {
  if (!response.ok) {
    throw new Error('Errore durante la richiesta al server');
  }
  return response.json()})

.then((data) => {
  console.log(data);
  let campi=data;
  let options=document.getElementById("campo").querySelectorAll("option");
  options=Array.from(options);
 
  for(let i=0; i<campi.length; i++){
    if(campi[i].campo===options[i+1].textContent.trim()){ //se il campo corrispondente è non disponibile lo disabilito
                                                        // l'opzione è un indice superiore perché la prima è quella di default
      options[i+1].disabled = (campi[i].disponibile !== "1");
    }
    

  }

      
  })
.catch((error) => {
  console.error('Si è verificato un errore durante la richiesta:', error);
});
 }
