# Servis telefonash

Faqe web per nje servis qe riparon telefona. Klienti dergon kerkesen per riparim dhe e ndjek statusin e saj, kurse administratori i menaxhon kerkesat, sherbimet dhe perdoruesit.

Projekt semestral ne lenden **Dizajni dhe Zhvillimi i Uebit**, UBT, i punuar nga dy studente.

**GitHub:** https://github.com/enionismaili/servis-telefonash

## Funksionet

- **Vizitori** i sheh sherbimet me cmime, i kerkon, i rendit dhe zgjedh sa rreshta shfaqen per faqe. Mund te krijoje llogari.
- **Klienti** dergon kerkese per riparim dhe e sheh statusin e saj te profili.
- **Administratori** shton, ndryshon dhe fshin kerkesa, sherbime dhe perdorues. Kerkesat i filtron sipas statusit dhe i rendit sipas dates.

Cdo kerkese, sherbim dhe perdorues mund te kete nje foto. Statuset e kerkeses jane: Ne pritje, Ne riparim, E perfunduar dhe E anuluar.

Te dhenat e formulareve kontrollohen dy here: ne shfletues me JavaScript dhe ne server me PHP.

## Teknologjite

- PHP i orientuar ne objekte (OOP), versioni 8.1 ose me i ri
- MySQL, permes PDO
- HTML5, CSS3 me Flexbox dhe dizajn responsiv
- JavaScript

Nuk perdoret asnje framework ose biblioteke e jashtme.

## Si niset

Duhen MySQL dhe PHP me `pdo_mysql`, `mbstring` dhe `fileinfo`. Komandat shkruhen ne terminal.

1. Merreni projektin nga GitHub. Nese e keni si ZIP, mjafton ta hapni terminalin ne folderin e tij.

   ```sh
   git clone https://github.com/enionismaili/servis-telefonash.git
   cd servis-telefonash
   ```

2. Importoni databazen. Kujdes: importi i fshin tabelat e vjetra te projektit.

   ```sh
   mysql -u root -p < servis_telefonash.sql
   ```

3. Hyni ne MySQL me `mysql -u root -p` dhe krijoni perdoruesin e projektit, me nje fjalekalim tuajin:

   ```sql
   CREATE USER 'servis_app'@'localhost' IDENTIFIED BY 'fjalekalimi-juaj';
   GRANT SELECT, INSERT, UPDATE, DELETE ON servis_telefonash.* TO 'servis_app'@'localhost';
   ```

4. Kopjoni konfigurimin dhe shkruani te njejtin fjalekalim te `config/database.php`:

   ```sh
   cp config/database.example.php config/database.php
   ```

5. Nisni serverin dhe hapni http://localhost:8000 ne shfletues:

   ```sh
   php -S localhost:8000
   ```

**Me XAMPP:** vendoseni folderin te `htdocs`, me emrin `servis-telefonash`, dhe importoni `servis_telefonash.sql` te phpMyAdmin. Pastaj kopjoni konfigurimin si ne hapin 4 dhe shkruani aty perdoruesin e MySQL-it tuaj, qe zakonisht eshte `root` pa fjalekalim. Faqja hapet te http://localhost/servis-telefonash/.

### Llogarite e proves

| Roli | Emaili | Fjalekalimi |
|---|---|---|
| Administratori | `admin@example.test` | `Servis2026` |
| Klienti | `klient@example.test` | `Servis2026` |

Keto llogari jane vetem per prove ne kompjuter.

## Struktura

| Vendi | Cfare permban |
|---|---|
| `index.php`, `sherbimet.php`, `kontakti.php`, `rreth-nesh.php`, `kerkesa.php` | Faqet e permbajtjes |
| `hyrja.php`, `regjistrimi.php`, `profili.php`, `dalja.php` | Llogaria e perdoruesit |
| `admin/` | Paneli, qe hapet vetem per administratorin |
| `pages/` | Klasa e seciles faqe |
| `classes/` | Klasat e perbashketa: databaza, sesioni, validimi, fotot |
| `assets/` | CSS, JavaScript dhe fotoja e ballines |
| `config/` | Shembulli i konfigurimit te databazes |
| `autoload.php` | I gjen vete skedaret e klasave |
| `servis_telefonash.sql` | Databaza me te dhenat e proves |

Fotot e ngarkuara ruhen te `uploads/`, qe krijohet vete dhe nuk shkon ne GitHub.
