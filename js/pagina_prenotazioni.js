document.addEventListener('DOMContentLoaded', function(){
  let username=sessionStorage.getItem('username');
  if(username==='admin'){
     creaFormAdmin();
  }
  })
  
 function mostraImmagine(campo){ //funzione che mostra un'immagine corrispondente al campo selezionato dall'utente
    let img;                      //chiamata ogni volta che cambia il valore nel select per la selezione del campo da prenotare
   
    if(campo==="Campo da calcetto a 5"){ //recupero un riferimento all'immagine
      img=document.getElementById("calcioa5");
      
    }else if(campo==="Campo da calcetto a 5 coperto"){
      img=document.getElementById("coperto")
    }else if(campo==="Campo da calcio a 7"){
      img=document.getElementById("calcioa7")
    }
    let campi=document.getElementsByClassName("campo");
    for(let c of campi){//rendo invisibili tutte le immagini
      c.style.display="none";
    }

    img.style.display="inline"; //mostro solo l'immagine corrispondente al campo selezionato
    
  }

  function modificaBottone(e){ //funzione che modifica il bottone in base allo stato del campo, 
      //viene chiamata ogni volta che cambio il valore nel select per modificare lo stato di un campo
  let val=e.target.value; //recupero il valore del select corrente
  updateButtonStatus(val);
}

function updateButtonStatus(val){//funzione che modifica il testo del bottone

  let options=document.getElementById("campo").querySelectorAll("option");
  options=Array.from(options); //creo un array a partire dalla lista delle options
  for(let o of options){ //scorro le opzioni, quando trovo quella che corrisponde al valore corrente modifico il testo del bottone in base al suo stato
    if (o.textContent.trim()===val){
      let bStato=document.getElementById("bStato");

      bStato.textContent=(o.disabled===true)?'Abilita':'Disabilita';
    }
  }

}





function creaFormAdmin() { 
let form = document.createElement("form"); 
form.id = "formStato";
let modificaC = document.createElement("select");
let option0=document.createElement("option");
let option1=document.createElement("option");
let option2=document.createElement("option");
let option3=document.createElement("option");


option0.value="";
option0.disabled="true";
option0.selected = true;
option0.hidden = true;
option0.textContent = "seleziona campo";

option1.textContent="Campo da calcetto a 5";
option2.textContent="Campo da calcetto a 5 coperto"
option3.textContent="Campo da calcio a 7";

modificaC.appendChild(option0);
modificaC.appendChild(option1);
modificaC.appendChild(option2);
modificaC.appendChild(option3);

modificaC.id = "campoD";

modificaC.onchange= function(event) {
modificaBottone(event);
};
let label = document.createElement("label");
label.innerText = "Modifica stato del campo:";
let b = document.createElement("button");
b.type="button";
b.id="bStato";
b.textContent = "Invia";
b.onclick = modificaStato; 
form.appendChild(label);
form.appendChild(modificaC);

form.appendChild(b);

let testoIniziale = document.getElementById("testoIniziale");

console.log(testoIniziale)
testoIniziale.insertAdjacentElement("afterend", form);
}

function modificaStato() { // funzione admin che modifica lo stato di un campo
    
  let select=document.getElementById("campoD"); //recupero riferimento al campo
  let campo=select.value;
  
  let options=document.getElementById("campo").querySelectorAll("option");
  options=Array.from(options);
  let formData = new FormData();
  formData.append('campo', campo); //invio il campo con una fetch a un file php


  fetch("../php/stato_campi.php",{
    method: 'POST',
   
    body:formData
  })
.then(response => {
  return response.text(); // Otteniamo il testo della risposta
})
.then(data => {
  console.log(data); 
  if (data === "success"){
  for(let o of options){
    if(o.textContent.trim()===campo){
      o.disabled=!o.disabled; //modifico lo stato del campo
      updateButtonStatus(campo)
      if(o.disabled===true){
        
        alert("Campo disabilitato con successo!")

      }else{

        alert("Campo abilitato con successo!")

      }
      break;
      
  }}
  

  }  
})
.catch((error) => {
  console.error('Si è verificato un errore:', error);

});
}