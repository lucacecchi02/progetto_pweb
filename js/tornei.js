
"use strict";

document.addEventListener("DOMContentLoaded", function() {
    let username=sessionStorage.getItem('username');
    if(username==='admin'){    
            let scrittaCliccabile = document.getElementsByClassName("scritta-cliccabile");
            for (let s of scrittaCliccabile) {
                s.style.display = "flex";
            }
    }
});


function mostraForm(e){ //funzione che apre/chiude il form per le iscrizioni e 
    let id=e.target.id; //dall'id del bottone premuto recupero il form da aprire
    let ids=id.split('-');
    let numero=ids[1];
    let form=document.getElementById("form"+numero);
   form.classList.toggle("nascondi"); //aggiungo/elimino la classe che nasconde il form a seconda se era presente o meno
   form.classList.toggle("formFile");
   let rosa=document.getElementById(numero); //se esiste un elemento rosa, lo rendo visibile o lo  a seconda se era presente o meno 
   if(rosa){
       
       if(rosa.style.display==='none')
            rosa.style.display='table';
       else
            rosa.style.display='none';
   }


}

function allineaTabella(id) { 
    // Ottieni la tabella e il relativo container
    let tabella = document.getElementById(id);
    let container = document.getElementById("tabella-container-" + id);

    // Se entrambi esistono
    if (tabella && container) {
        // Rimuovi la tabella  se esiste già
        if (tabella.parentNode === container) {
            container.removeChild(tabella);
        }

        // Aggiungi la tabella al container
        container.appendChild(tabella);
    }
}


function creaTorneo(){ //funzione che permette di creare un nuovo torneo
    let form=document.getElementById("creaTorneo");
    if(form!==null){ //se il form esiste già (ho già cliccato una volta precedentemente), ho cliccato
                    //il bottone per aprire/chiudere il form
        if(form.style.display!=="none"){
        form.style.display="none";
        }
        else form.style.display="flex"; 
    }else{ //altrimenti lo creo
        let form=document.createElement("form");
        form.id="creaTorneo";
        form.setAttribute("class", "creaTorneo")
        let torneo=document.createElement("input");
        let dataInizio=document.createElement("input");
        torneo.type="text";
        torneo.style.width="30%";
        torneo.name="nuovoTorneo";
        torneo.required=true;
        dataInizio.type="date";
        dataInizio.style.width="30%";
        dataInizio.name="dataInizio";

        //sistemo il formato della data
        let oggi = new Date();
        let anno = oggi.getFullYear();
        let mese = oggi.getMonth() + 1;
        let giorno = oggi.getDate();
        if(mese<10)mese='0'+mese;
        if(giorno<10)giorno='0'+giorno;

        dataInizio.min=anno+'-'+mese+'-'+giorno;
        form.style.display="flex";
        form.style.flexDirection="column";
        form.style.padding="2%";
    
        let numeroSquadre=document.createElement("select"); //creo un select per numero squadre
        let o1=document.createElement("option");
        let o2=document.createElement("option");
        o1.innerText = "16";
        o1.value = "16"; 
        o2.innerText = "20";
        o2.value = "20"; 
        numeroSquadre.appendChild(o1);
        numeroSquadre.appendChild(o2);
        numeroSquadre.name="numeroSquadre";
        numeroSquadre.style.width="5%";
        let button=document.createElement("button");
        button.innerText="Crea";
        button.style.width="5%";
        

        let label1=document.createElement("label");
        let label2=document.createElement("label");    
        let label3=document.createElement("label");
        label1.for="nuovoTorneo";
        label2.for="numeroSquadre";
        label3.for="dataInizio";
        label1.innerText="Inserisci il nome del nuovo torneo:";
        label2.innerText="Inserisci il numero di squadre del torneo(16 o 20):";
        label3.innerText="Inserisci la data di inizio del torneo:";



        form.appendChild(label1);
        form.appendChild(torneo);
        form.appendChild(label2);
        form.appendChild(numeroSquadre);
        form.appendChild(label3);
        form.appendChild(dataInizio);
        form.appendChild(button);
        form.onsubmit = function(event) {
            return controlli(event);
        };
        


        document.body.appendChild(form);

        form.method="POST";
        form.action="../php/crea_torneo.php";
        
        
    }
}
function controlli(event){
  
    let form=event.target;
  
    if(form.classList.contains("formFile")){
        let squadra=form.getElementsByClassName("squadra");
        
        if(!/^[a-zA-Z]{2,}[a-zA-Z\s'-]*$/.test(squadra[0].value)){
            alert("Nome squadra non valido")
            return false;
        }
        return true;
        
    }else if(form.classList.contains("creaTorneo")){
      
        let nuovoTorneo=form.querySelector("input[name='nuovoTorneo']").value;
        if(!/^[a-zA-Z]{2,}[a-zA-Z\s'-]*$/.test(nuovoTorneo)){
            alert("Nome torneo non valido")
            return false;
        }
        let dataInizio=form.querySelector("input[name='dataInizio']").value;
       
        if(!/^(\d{4})-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/.test(dataInizio)){
            alert("Formato data non valido");
            return false;

        }
        let numeroSquadre=Number(form.querySelector("select[name='numeroSquadre']").value)
       
        if(numeroSquadre!==20 && numeroSquadre!==16){
            alert("Numero squadre non valido");
            return false;
        }
        return true;
    }
        
}
    


    
