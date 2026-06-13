# 🛒 Too Good To Trash

Piattaforma e-commerce per dare una seconda vita agli oggetti inutilizzati.
Gli utenti pubblicano annunci, i revisori moderano i contenuti prima della pubblicazione, con sistema di etichette (Novità, Popolare, Vetrina) per valorizzare i prodotti migliori.

![PHP](https://img.shields.io/badge/PHP_8-777BB4?style=flat&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat&logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4E56A6?style=flat&logo=livewire&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=flat&logo=bootstrap&logoColor=white)

---

## Screenshot

**Homepage** — hero section, articoli in evidenza e ultimi annunci pubblicati

![Homepage](screenshots/homepage.png)

**Lista annunci** — catalogo completo con etichette Novità / Popolare / Vetrina e filtro per categoria

![Annunci](screenshots/articles.png)

**Dashboard utente** — pannello personale con i propri annunci e contatore views/like

![Dashboard Utente](screenshots/user-dashboard.png)

**Bacheca Revisori** — gestione annunci in attesa di approvazione, accettati e rifiutati

![Bacheca Revisori](screenshots/revisor-dashboard.png)

---

## Funzionalità

- Autenticazione completa — registrazione, login, gestione profilo
- Pubblicazione annunci con upload immagine, resize automatico e watermark tramite job asincrono
- Due ruoli distinti: **Utente** e **Revisore**
- Flusso di moderazione: in attesa → accettato / rifiutato
- Etichette editoriali: Novità, Popolare, Vetrina (assegnabili dal revisore)
- Dashboard utente con contatori views e like per ogni annuncio
- Sistema di candidatura per diventare Revisore
- Filtro annunci per categoria — Immobiliare, Veicoli, Elettronica, Lavoro e servizi
- Galleria immagini con carousel nel dettaglio annuncio
- Interfaccia responsive con Bootstrap

---

## Tech Stack

| Layer | Tecnologie |
|-------|-----------|
| Backend | PHP 8, Laravel |
| Frontend | Blade, Livewire, Bootstrap, JavaScript |
| Database | MySQL |
| Job Queue | Laravel Queue (resize + watermark immagini) |
| Storage | Laravel Storage |

---

### Credenziali di test

| Ruolo | Email | Password |
|-------|-------|----------|
| Revisore | revisore@example.com | password |
| Utente | utente@example.com | password |

> Modifica i valori nel seeder se differenti.

---

## Struttura del progetto

```
app/
├── Http/Controllers/     # ArticleController, UserController...
├── Livewire/             # Componenti real-time
├── Models/               # Article, User, Category, Image
└── Jobs/                 # ResizeImage (queue job)

resources/views/
├── articles/             # Index, show, create
├── dashboard/            # Pannello utente
└── revisor/              # Bacheca moderazione
```

---

## Galleria

<table>
  <tr>
    <td align="center"><b>Dettaglio annuncio (revisore)</b></td>
    <td align="center"><b>Dettaglio annuncio (pubblico)</b></td>
  </tr>
  <tr>
    <td><img src="screenshots/revisor-show.png" alt="Dettaglio revisore"/></td>
    <td><img src="screenshots/article-detail.png" alt="Dettaglio pubblico"/></td>
  </tr>
  <tr>
    <td align="center" colspan="2"><b>Pubblica annuncio</b></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><img src="screenshots/create-article.png" alt="Crea annuncio" width="60%"/></td>
  </tr>
</table>

---

## Note

Progetto sviluppato in team durante il bootcamp Aulab. Questo repository contiene la mia versione personale con fix e miglioramenti, tra cui la correzione del bug sul prefisso delle immagini nel job di resize.

---

## Autore

**Riccardo Federico La Rosa**
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0077B5?style=flat&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/riccardo-federico-la-rosa-4999551ab/)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=flat&logo=github&logoColor=white)](https://github.com/RiccardoLaRosa)
