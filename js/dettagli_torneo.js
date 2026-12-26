"use strict";
class Partita{
    constructor(squadra1, squadra2){
        this.squadra1=squadra1;
        this.squadra2=squadra2;
    }
}
function giorniNelMese(anno, mese) { //funzione per determianre i giorni del mese dato mese e anno
    switch (mese) {
      
        case 3:
        case 5:
        case 8:
        case 10:
            return 30;
        case 1:

            if ((anno % 4 === 0 && anno % 100 !== 0) || anno % 400 === 0) { //verifico se l'anno è bisestile
                return 29; 
            } else {
                return 28; 
            }
        default:
            return 31;
    }
}

function validaForm(form) {//funzione per verificare la validità del form
        //recupero i valori del form
    let goal1 = form.querySelector('input[name="goal1"]').value;
   
    let goal2 = form.querySelector('input[name="goal2"]').value;
    let squadra1=form.querySelector('input[name="squadra1"]').value;
    let squadra2=form.querySelector('input[name="squadra2"]').value;
    let dataP=form.querySelector('input[name="dataPartita"]').value;
    let orarioP=form.querySelector('input[name="orarioPartita"]').value;
    let dateFormatRegex = /^(\d{4})-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/;
    
    let oggi = new Date();
    const [anno, mese, giorno] = dataP.split('-').map(Number); //creo un array con anno mese e giorno della data della partita
    let [ore, minuti] = orarioP.split(':').map(Number);
   
    if(!minuti)minuti=0;
    
    // Creo un nuovo oggetto Date con la data e l'orario partita
    let unOraDopo = new Date(anno, mese - 1, giorno, ore,minuti);
    
    unOraDopo.setHours(unOraDopo.getHours() + 1);
   
   

    return  dateFormatRegex.test(dataP) && unOraDopo<=oggi && goal1!='' && goal2!='' && !isNaN(goal1) && !isNaN(goal2) && goal1 >= 0 && goal2 >= 0 && squadra1!=='' && squadra2!=='';
}


    function sonoStessePartite(partita1, partita2) { //funzione per verificar se 2 partite sono uguali
        return (partita1.squadra1 === partita2.squadra1 && partita1.squadra2 === partita2.squadra2) ||
            (partita1.squadra1 === partita2.squadra2 && partita1.squadra2 === partita2.squadra1);
    }




let partitegiocate=[];


let admin=false;

    
function creaGiornate(squadre, tipo, numeroSquadre, dataInizio){ //funzione che crea le giornate all'interno dei gironi
  
    
    let username=sessionStorage.getItem('username');
    if(username==='admin')
        admin=true;
        
    dataInizio=new Date(dataInizio);
    let giorno=dataInizio.getDate();
    let meseC=dataInizio.getMonth()+1;
    let anno=dataInizio.getFullYear();
    let squadrePerGirone=(numeroSquadre===16)?4:5;
    
    if(squadre.length<numeroSquadre){ //se non ho abbastanza squadre metto squadre fittizie
        while(squadre.length<numeroSquadre){
            squadre.push("Squadra "+ (squadre.length+1));
        }
    }
    



    
    for(let i=0; i<4; i++){
      
        let lettera=String.fromCharCode(i+65);
        let girone=document.getElementById("girone-"+lettera);
        let squadreGirone=squadre.slice(i*squadrePerGirone, i*squadrePerGirone+squadrePerGirone); //seleziono le squadre del giore corrente
        
        let numG=squadrePerGirone;
        numG=(squadrePerGirone===4)?3:numG;
       

        for(let j=1; j<=numG; j++){
            giorno=dataInizio.getDate();
            meseC=dataInizio.getMonth()+1;
            giorno+=i;
          
        let giornata=document.createElement("div");
        giornata.setAttribute("class", "giornata");
        girone.appendChild(giornata);
        let etichetta=document.createElement("h3");
        etichetta.style.color="white";
        etichetta.innerText=j+"° Giornata";
        giornata.appendChild(etichetta);

       
            let oggi = new Date();
                let annoCorrente = oggi.getFullYear();
    
                let giorniMese=giorniNelMese(annoCorrente,meseC);
             
               
                giorno+=10*j-10;
                if(giorno>giorniMese ){//se supero i giorni del mese vado a quello successivo
                   giorno=giorno-giorniMese;
                   meseC++;            
               }
                if(meseC===13){//se supero dicembre torno a gennaio dell'anno dopo
                   meseC=1;
                   anno++;
                }
            
      
        
        for (let h = 0; h < 2; h++) { //ciclo per creare le 2 partite di ogni giornata
           
            let  squadra1= squadreGirone[h];
            let squadra2 = squadreGirone[squadrePerGirone -1 - h];
            let partitaObj=new Partita(squadra1, squadra2);


           while(partitegiocate.some(partita => sonoStessePartite(partita, partitaObj))){ //controllo che non si ripetano le partite
            
            let ElementoDaScambiare =(squadrePerGirone===5)?squadreGirone.pop():squadreGirone.splice(-2, 1); // Rimuove il penultimo elemento
            
            squadreGirone.unshift(ElementoDaScambiare); //rimetto in cima la squadra tolta
            //seleziono le nuove squadre
            squadra1= squadreGirone[h];
            squadra2 = squadreGirone[squadrePerGirone -1 - h];
            
        
           }
           partitegiocate.push(partitaObj); //aggiungo la partita all'array di partite giò effettuate

           let partitaDiv=document.createElement("div"); //creo l'elemento partita
           partitaDiv.setAttribute("class", "partita");
           partitaDiv.id="partita-"+i+'-'+j+'-'+(h+1);
           let r=document.createElement("div"); //creo un div per contenere il testo della partita
           r.setAttribute("class", "r");
           r.id="r-"+i+'-'+j+'-'+(h+1);
           giornata.appendChild(partitaDiv);
           partitaDiv.appendChild(r);
           let dataP=document.createElement("p");
           
           let orario=(h===0)?" ore 21:00":" ore 22:00";
           let meseStr=(meseC<10)?'0'+meseC:meseC;
           let giornoStr=(giorno<10)?'0'+giorno:giorno;
           
           dataP.innerText=anno+'-'+meseStr+'-'+giornoStr+orario;
           let dataPI=anno+'-'+meseStr+'-'+giornoStr;
         
           let orarioP=orario.split(':')[0].split(' ')[2];
           r.appendChild(dataP);

                
            let partita=document.createElement("p");
            partita.innerText=squadra1+'-'+squadra2;
            r.appendChild(partita);
        
            partitaDiv.appendChild(r);
            let id=i+'-'+j+'-'+(h+1);
            if(admin){
                
                let form=creaForm(squadra1, squadra2, tipo, dataPI, orarioP, id);
                partitaDiv.appendChild(form);
            }
            cercaRisultato(partitaDiv, squadra1, squadra2, tipo, id)
      

        }

   
        let ElementoDaScambiare =(squadrePerGirone===5)?squadreGirone.pop():squadreGirone.splice(-2, 1); // Rimuove l'elemento penultimo;
            
        // Aggiungi l'elemento rimosso all'inizio dell'array
        squadreGirone.unshift(ElementoDaScambiare);
        // Restituisci l'array modificato
        }      
    }

   
}
function cercaRisultato(partitaDiv, squadra1, squadra2, tipo, id){
    
    
    fetch("../php/ricerca_risultato.php?squadra1="+squadra1+"&squadra2="+squadra2+"&tipo="+tipo,{ //cerco se c'è un risultato per quella partita
        method: 'GET'
    })
    
       .then((response)=>{
       
        return response.text();})
       
    .then(data => {
      
        if (data!=="insuccess" && data!=="error") {
           
           let risultato=document.getElementById("risultato-"+id);
         
            if(risultato){
                partitaDiv.removeChild(risultato);
            }
            risultato=document.createElement("p");
            risultato.setAttribute("class", "risultato");
            risultato.id="risultato-"+id;
            risultato.innerText=data;
            let form=partitaDiv.querySelector("form");
            partitaDiv.insertBefore(risultato, form);
          
           
        }else if(data==="error"){
                throw new Error('Errore, risultato non disponibile o assente');
            }
           
         }
         
        )
        
    .catch((error) => {
        console.error('Si è verificato un errore durante la richiesta:', error);
      });
     
   
}



        function creaForm(squadra1,squadra2, tipo, dataP, orarioP, id){
            
            let form=document.createElement("form");
            form.setAttribute("class","invia_risultato");
            form.id="form|"+id;
        form.method="POST";
        form.action="../php/inserisci_risultato.php";

        let tipoI=document.createElement("input");
       
        tipoI.type="hidden";
        tipoI.name="tipo";
       
        tipoI.value=tipo;
        
        
        let goal1=document.createElement("input");
        goal1.type="number";
        goal1.name="goal1";
        
        goal1.min=0;
        goal1.onchange=function(){
            if(validaForm(form)){
                form.querySelector("button").disabled=false;

            }
        }
        

        let goal2=document.createElement("input");
        goal2.type="number";
        goal2.name="goal2";
        goal2.onchange=function(){
            if(validaForm(form)){
                form.querySelector("button").disabled=false;

            }
        }
        
        goal2.min=0;
       if(!admin){
           form.style.display="none";

       }

        let squadra1I=document.createElement("input");
        let squadra2I=document.createElement("input");
        squadra1I.name="squadra1";
        squadra1I.value=squadra1;
       

        squadra2I.name="squadra2";
      
        squadra2I.value=squadra2;

        squadra1I.type="hidden";
        
        squadra2I.type="hidden";

        let dataI=document.createElement("input");
        dataI.name="dataPartita";
        dataI.type="hidden";
        dataI.value=dataP;

        
        let orarioI=document.createElement("input");
        orarioI.name="orarioPartita";
        orarioI.type="hidden";
        orarioI.value=orarioP;



       
        let butt=document.createElement("button");
        butt.type="button";
        butt.innerText="Invia";
        form.appendChild(tipoI);
        form.appendChild(goal1);
        form.appendChild(goal2);
        form.appendChild(squadra1I);
        form.appendChild(squadra2I);
        form.appendChild(dataI);
        form.appendChild(orarioI);
        form.appendChild(butt);
        
        
        if(!admin)  butt.disabled=true;
            butt.onclick = (e) => invia(e);
        if(!validaForm(form))
            form.querySelector('button').disabled=true;
        
  
        return form;
        }

  

 

function invia(e) {
                    
    let form=e.target.form;
    if (validaForm(form)) {

    let formData = new FormData(form);
  
                        
    fetch("../php/inserisci_risultato.php", {
    method: 'POST',
    body: formData
    })
            
    .then(response => {
        return response.text(); // Otteniamo il testo della risposta
    })
    .then(data => {
        console.log(data); // Vediamo il contenuto della risposta
        if (data === "success"){
                    
                alert("Risultato inserito con successo!");
                let Formid=form.id;
                let ids=Formid.split('|');
                let id=ids[1];
                
                let partitaDiv=document.getElementById("partita-"+id);
                
                
                let tipo=form.querySelector("input[name='tipo']").value
                let squadra1=form.querySelector("input[name='squadra1']").value
                let squadra2=form.querySelector("input[name='squadra2']").value


                cercaRisultato(partitaDiv, squadra1, squadra2, tipo, id);
                }
            else if(data==="insuccess"){
                alert("una delle due squadre non esiste");
            }else{
                alert(data);
            }
                
                
            
            
        })
                
            .catch((error) => {
                console.error('Si è verificato un errore durante la richiesta:', error);
            });
            
    }
    else {
        form.querySelector('button').disabled=true;
        
         
    }
}


        
        
