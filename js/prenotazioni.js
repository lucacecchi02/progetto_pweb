"use strict";
function mostra() { //funzione per mostrare le prenotazioni vecchie o nuove a seconda del link premuto

    let vecchie = document.getElementsByClassName("vecchio"); //recupero riferimento alle vecchie prenotazioni
    let msg=document.getElementById("msg"); //recupero riferimento al 
    let msg2=document.getElementById("msg2");
    for (let v of vecchie) {
        v.classList.toggle("nascondi"); //se stavo nascondendo quelle vecchie adesso le mostro
    }
   
    msg2.classList.toggle("invisible"); //mostro/nascondo il link corretto
    
    msg.classList.toggle("invisible");
    
   
   
}
let resultSet;
let resultSet2;

function disabilita(){ //funzione per nascondere le prenotazioni vecchie
    
    fetch('../php/recupera_prenotazioni.php',{ //effettuo una richiesta per ottenere le prenotazioni dell'utente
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
        // Accedi ai risultati delle prenotazioni passate
         resultSet = data.passate;
        console.log('Prenotazioni passate:', resultSet);

        // Accedi ai risultati delle prenotazioni future
         resultSet2 = data.future;
        console.log('Prenotazioni future:', resultSet2);

        // Ora puoi fare qualcosa con i risultati

        let boxes=document.getElementsByClassName("box"); //recupero riferimento ai box prenotazioni
 

        
        if(boxes.length>0){ 
       
            //se ci sono prenotazioni elimino testo e immagine del caso senza prenotazioni
            let section=document.getElementsByTagName("section");
            section=Array.from(section);
            let ness=document.getElementById("ness");
            if(ness)
            section[0].removeChild(ness);
            let img=document.getElementsByTagName("img");
            if(img.length>0){
                
            section[0].removeChild(img[0]);
            }

            for(let i=boxes.length-1; i>=boxes.length-resultSet.length; i--){//scorro i box relativi alle prenotazioni vecchie
            
            let bcancella=boxes[i].querySelector("button");
            bcancella.disabled=true; //disabilito i loro bottoni cancella
            boxes[i].classList.add("vecchio"); //nascondo
            boxes[i].classList.add("nascondi");
    
            }
            let array=resultSet.concat(resultSet2) //concateno i due array delle prenotazioni
            for(let j=0; j<array.length; j++){ //scorro tutte le prenotazioni e sistemo grafica orario e numero ore
              
                let p=boxes[j].querySelectorAll("p");
            
                p=Array.from(p);
                let data=array[j]['dataP']
                let orario=array[j]['orario']
                let orario2=orario.split('.');
                let numore=array[j]['numeroOre']
                let numore2=numore.split('.');
                if(numore2.length>1){ //1.5 lo scrivo come 1h:30min
                    let ore=numore2[0];
                    let minuti=numore2[1]*6;
                    numore2=ore+'h'+':'+minuti+'min';
                }else{
                    numore2=numore2+'h';
                }
                p[3].innerText=numore2;
                if(orario2.length>1){ //11.5 lo scrivo come 11:30
                let ore=orario2[0];
                let minuti=orario2[1]*6;
                orario2=ore+':'+minuti;
                p[2].innerText=orario2;
                }
        
                if(j<resultSet2.length){  
                    const dataCorrente = new Date();
                    let anno = dataCorrente.getFullYear();
                    let mese = dataCorrente.getMonth() + 1; 
                    let giorno = dataCorrente.getDate();
                    if(mese<10){
                        mese='0'+String(mese);
                    }
                    if(giorno<10){
                        giorno='0'+String(giorno);
                    }
                    let dataC = anno+'-'+mese+'-'+giorno;
                    
                    let dataCObj = new Date(dataC); //creo gli oggetti date
                    let dataObj = new Date(data);   
                    
                    
                    let hours = dataCorrente.getHours();
                    let minutes = dataCorrente.getMinutes();
                
                    // Calcolo la parte decimale dei minuti
                    let decimalMinutes = minutes / 60;
            
            
                    // Combino le ore e la parte decimale dei minuti
                    let decimalTime = hours + decimalMinutes;
                    //disabilito il bottone cancella per le prenotazioni di oggi mezz'ora prima dell'orario
                    if(dataCObj.getTime()===dataObj.getTime() && parseFloat(orario)-0.5<=decimalTime) {
                    
                
                        let bcancella=boxes[j].querySelector("button");
                        bcancella.disabled=true;
            
                    }
                }
            }
    
    
    
        
            //se ci sono prenotazioni vecchie aggiungo il sottotitolo Prenotazioni Passate
            let vecchi=document.getElementsByClassName("vecchio");
            let h=document.createElement("h2");
            h.innerText="Prenotazioni Passate";
            if(vecchi[0])
                vecchi[0].insertBefore(h , vecchi[0].firstChild);
            
            if(vecchi.length>0 && boxes.length===vecchi.length){//se ci sono solo prenotazioni vecchie aggiungo in cima 
                                                                //il sottotitolo non ci sono nuove prenotazioni
                
                let ness=document.createElement("p");
                ness.id="ness-nuove";
                ness.innerText="Non ci sono nuove Prenotazioni";
                let section=document.getElementsByTagName("section");
                section=Array.from(section);
                section[0].insertBefore(ness, section[0].childNodes[2]); 
            }else if(vecchi.length!==boxes.length){ //se ci sono nuove prenotazioni rimuovo la scritta 
                    let nessNuove=document.getElementById("ness-nuove"); 
                
                    if(nessNuove){ 
                        let section=document.getElementsByTagName("section");
                        section=Array.from(section);
                        section[0].removeChild(nessNuove)
            
                    }
            }
         
        }else{
        
        
            //se non ci sono prenotazioni aggiungo la scritta Non ci sono prenotazioni e l'immagine
            let msg=document.getElementById("msg");
            msg.style.display="none";
            let ness=document.createElement("p");
            ness.id="ness";
            ness.innerText="Non ci sono Prenotazioni";
            let section=document.getElementsByTagName("section");
            section=Array.from(section);
            section[0].appendChild(ness);    
            let img=document.createElement("img");
            img.src="../img/nessuna_prenotazione.jpg"; 
            img.style.width="100%";
            img.alt="nessunaPrenotazione";
            section[0].appendChild(img);
        }
    
      
    })
    .catch(error => {
        console.error('Si è verificato un errore:', error);
    });
}

  

function cancella(dataP, campo, orario){ //funzione per cancellare prenotazioni correnti
    
   
    let orarios=orario.split(':'); 
    let ore=Number(orarios[0]);
    let orarioD;
    if(orarios.length>1){
        let minuti=Number(orarios[1]);
        minuti=minuti/60; //parte decimale dei minuti
        orarioD=ore+minuti; //orario completo
    }else
        orarioD=ore;
    
       
        document.getElementById('dataPInput').value = dataP;
        document.getElementById('campoInput').value = campo;
        document.getElementById('orarioInput').value = orarioD;

        
        document.getElementById('cancellaForm').submit();
    

        let boxes=document.getElementsByClassName("box");
    
        
        if(boxes.length===0 || vecchi.length===boxes.length){ //inserisco immagine e/o sottotitoli
        
            let msg=document.getElementById("msg");
            msg.style.display="none";
            let ness=document.createElement("p");
            ness.id="ness";
            if(boxes.length===0)
            ness.innerText="Non ci sono prenotazioni";
            else
            ness.innerText="Non ci sono nuove prenotazioni"
            let section=document.getElementsByTagName("section");
            section=Array.from(section);
            section[0].appendChild(ness);  
            let img=document.createElement("img");
            img.src="nessuna_prenotazione.jpg";
            img.style.width="100%";
            section[0].appendChild(img);
        }

     


}
