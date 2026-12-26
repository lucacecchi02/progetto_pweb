# 4 Strade Sports Centre

Applicazione web per gestire un centro sportivo: prenotazione dei campi, sfide tra utenti e tornei di calcetto e calcio a 7.

Progetto finale di **Progettazione Web** (prof. Alessio Vecchio), di Luca Cecchi, aprile 2024.

## Funzionalità

**Utenti**
- Registrazione, login e logout, con password salvate come hash bcrypt.
- Prenotazione di un campo per 1, 1:30 o 2 ore, con inizio ogni 30 minuti dalle 10:00 alle 22:30. Gli orari occupati vengono disabilitati.
- Cancellazione di una prenotazione fino a 30 minuti prima dell'inizio.
- Bacheca sfide: si può lanciare, accettare o cancellare una sfida. Una prenotazione ha la precedenza e rimuove le sfide sovrapposte.
- Iscrizione di una squadra a un torneo tramite il file della rosa.
- Consultazione di gironi, classifiche e risultati.
- Area personale con dati, prenotazioni e tornei.

**Amministratore**
- Abilitare e disabilitare i campi.
- Creare tornei da 16 o 20 squadre.
- Inserire e modificare i risultati delle partite.

## Tecnologie

HTML, CSS, JavaScript (senza framework, con `fetch`), PHP con PDO, MySQL.

## Struttura

Le immagini sono in `img/` e la favicon in `icons/`. `cecchi_636085.sql` contiene schema e dati di esempio.

| File | Cosa fa |
|---|---|
| `index.php` | Reindirizza alla home |
| `html/index.html` | Home con slideshow, menu e login |
| `html/guida.html` | Guida per l'utente |
| `html/dati.html` | Dati di prova |
| `php/database.php` | Credenziali del database |
| `php/registrazione.php`, `php/iscrizione.php` | Form di registrazione e creazione dell'account |
| `php/login.php`, `php/logout.php`, `php/username.php` | Accesso, uscita e stato della sessione |
| `php/calcetto_5_7.php` | Pagina di prenotazione |
| `php/prenotazioni.php` | Restituisce gli orari non disponibili |
| `php/invia_prenotazioni.php` | Salva prenotazioni e sfide, accetta le sfide |
| `php/cancella_prenotazioni.php` | Cancella prenotazioni e sfide |
| `php/le_tue_prenotazioni.php`, `php/recupera_prenotazioni.php` | Prenotazioni passate e future |
| `php/sfida.php`, `php/recupera_sfide.php` | Bacheca sfide |
| `php/tornei.php` | Elenco tornei e iscrizione |
| `php/upFile.php` | Carica la rosa e iscrive la squadra |
| `php/crea_torneo.php` | Creazione di un torneo |
| `php/dettagli_torneo.php` | Gironi, classifiche e calendario |
| `php/inserisci_risultato.php`, `php/ricerca_risultato.php` | Salvataggio e lettura dei risultati |
| `php/stato_campi.php` | Legge e modifica la disponibilità dei campi |
| `php/area_personale.php`, `php/i_tuoi_tornei.php` | Dati personali, squadra, rosa e tornei |

| JavaScript (`js/`) | Cosa fa |
|---|---|
| `progetto_pweb.js` | Slideshow, login e logout in home |
| `registrazione.js` | Controlli sul form di registrazione |
| `calcetto_5_7.js` | Controlli, orari disponibili e riepilogo |
| `pagina_prenotazioni.js` | Foto dei campi e funzioni admin |
| `prenotazioni.js` | Gestione delle proprie prenotazioni |
| `sfida.js` | Pulsanti e messaggi della bacheca |
| `tornei.js` | Form di iscrizione e creazione tornei |
| `dettagli_torneo.js` | Calendario e risultati |

Fogli di stile in `css/`: `progetto_pweb.css`, `registrazione.css`, `calcetto5_7.css`, `sfida.css`, `tornei.css`, `dettagli_torneo.css`, `area_personale.css`.

## Database

| Tabella | Contenuto |
|---|---|
| `iscritti` | Account (username, email, telefono e codice fiscale univoci) |
| `campi` | Campi e disponibilità |
| `prenotazioni` | Prenotazioni |
| `sfide` | Sfide in attesa |
| `tornei` | Nome, numero di squadre e data di inizio |
| `squadre` | Squadre |
| `giocatori` | Rose e capitani |
| `giocatoriiscritti` | Collega i giocatori agli account |
| `partecipazione` | Squadre iscritte, girone e punti |
| `partite` | Risultati |

## Regole di registrazione

- **Nome e cognome:** una sola parola, iniziale maiuscola e almeno 2 lettere, senza accenti.
- **Username:** almeno 4 lettere.
- **Password:** almeno 8 caratteri, con una maiuscola e un carattere speciale.
- **Telefono:** 10 cifre.
- **Codice fiscale:** formato standard, in maiuscolo.

## Installazione

Serve un ambiente con Apache, PHP e MySQL (per esempio XAMPP).

1. Copia la cartella del progetto nella root del server (`htdocs` in XAMPP).
2. Avvia Apache e MySQL.
3. Importa `cecchi_636085.sql` da phpMyAdmin, oppure da terminale:
   ```bash
   mysql -u root < cecchi_636085.sql
   ```
   **Attenzione:** lo script elimina e ricrea il database `cecchi_636085`.
4. Se necessario, modifica le credenziali in `php/database.php` (predefinite: utente `root`, password vuota).
5. Apri `http://localhost/<nome-cartella>/`.

## Dati di esempio

1 amministratore, 16 utenti, 16 squadre, 3 campi, 7 partite giocate, prenotazioni, una sfida e 4 tornei:

| Torneo | Inizio |
|---|---|
| campionato a 7 | 10/01/2024 |
| campionato calcetto | 10/01/2024 |
| estivo a 7 | 10/06/2024 |
| estivo calcetto | 10/06/2024 |

## Account di prova

| Username | Password |
|---|---|
| `admin` (amministratore) | `Utenteadmin!` |
| `luchino02` | `Lucapweb!` |
| `elinator2002` | `Eliapweb!` |
| `mario` | `Password123!` |
| `giuseppe` | `Password456!` |
| `paolo` | `Password789!` |
| `anna` | `PasswordABC!` |
| `luigi` | `PasswordDEF!` |
| `giovanna` | `PasswordGHI!` |
| `carla` | `PasswordMNO!` |
| `marco` | `PasswordPQR!` |
| `simona` | `PasswordSTU!` |
| `alessandro` | `PasswordVWX!` |
| `laura` | `PasswordEFG!` |
| `sara` | `PasswordKLM!` |
| `alberto` | `PasswordNOP!` |
| `chiara` | `PasswordQRS!` |

## Iscrizione a un torneo

Le iscrizioni aprono 3 mesi prima dell'inizio e chiudono 10 giorni prima. La rosa è un file `.txt` con un giocatore per riga:

```
Nome-Cognome-CodiceFiscale-capitano
Nome-Cognome-CodiceFiscale
```

Deve esserci un solo capitano, con lo stesso codice fiscale dell'utente che carica il file.

I tornei di esempio hanno date del 2024, quindi le iscrizioni sono chiuse. Per provarle, accedi come `admin` e crea un torneo che inizi tra più di 10 giorni e meno di 3 mesi. Il nome non può contenere numeri.

Il nome della squadra deve iniziare con 2 lettere e può contenere solo lettere, spazi, apostrofi e trattini. Un capitano può avere una sola squadra, e un giocatore non può stare in due squadre. Ricaricando il file con lo stesso nome, il capitano aggiorna la rosa.

## Svolgimento dei tornei

- Le squadre sono divise in 4 gironi da 4 o 5, in ordine di iscrizione.
- Le partite sono alle 21:00 e alle 22:00, con giornate a 10 giorni di distanza.
- Vittoria 3 punti, pareggio 1, sconfitta 0.
- I risultati li inserisce l'amministratore dopo che la partita è stata giocata.

## Guida

La guida per l'utente è in `html/guida.html`.
