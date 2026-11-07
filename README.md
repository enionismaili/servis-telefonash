# Servis telefonash

Projekt semestral në lëndën **Dizajni dhe Zhvillimi i Uebit**, UBT.
Projekti punohet nga dy studentë dhe synon menaxhimin e kërkesave për riparimin e telefonave.

## Teknologjitë

- HTML5 dhe CSS3 (Flexbox, dizajn responsive)
- JavaScript
- PHP me OOP bazik
- MySQL

Përdoren teknologjitë e syllabusit. Nuk janë përfshirë framework-e ose biblioteka të jashtme.

## Funksionet e planifikuara

- Paraqitja e shërbimeve dhe çmimeve orientuese.
- Regjistrimi dhe hyrja e klientit.
- Dërgimi i kërkesës për riparim.
- Shikimi i kërkesave personale dhe statusit të tyre.
- Menaxhimi i shërbimeve dhe kërkesave nga administratori.
- Statuset: Në pritje, Në riparim, Përfunduar.

Ballina, shërbimet dhe llogaritë e klientëve janë implementuar.

## Struktura

- `assets/css/` – stilet.
- `assets/js/` – JavaScript.
- `assets/images/` – fotografitë.
- `includes/` – pjesët e përbashkëta të faqeve.
- `classes/` – klasat bazike PHP.
- `config/` – konfigurimi lokal.
- `admin/` – faqet e administratorit.
- `database/` – struktura SQL e databazës.

## Ekzekutimi lokal

Nevojiten PHP 8 me `pdo_mysql` dhe `mbstring`, si dhe një server lokal MySQL. Hapni terminalin në folderin e projektit dhe importoni skemën:

```sh
mysql -u root -p < database/schema.sql
```

Në MySQL, krijoni një përdorues për aplikacionin me fjalëkalimin tuaj:

```sql
CREATE USER 'servis_app'@'localhost' IDENTIFIED BY 'vendos-fjalekalimin-tend';
GRANT SELECT, INSERT ON servis_telefonash.users TO 'servis_app'@'localhost';
```

Kopjoni `config/database.example.php` si `config/database.php` dhe vendosni fjalëkalimin e përdoruesit MySQL. Ky skedar përjashtohet nga Git.

Nisni serverin PHP:

```sh
php -S 127.0.0.1:8085
```

Pastaj hapni `http://127.0.0.1:8085` në shfletues. Serveri ndalet me `Ctrl+C`.
Ky server përdoret vetëm për zhvillim lokal.

## Gjendja aktuale

- `index.php` – ballina me shërbimet kryesore dhe hapat e riparimit.
- `sherbimet.php` – lista e shërbimeve me çmime orientuese, të shkruara në HTML.
- `includes/header.php` dhe `includes/footer.php` – menuja dhe fundi i përbashkët i faqeve.
- `assets/css/style.css` – stilet dhe përshtatja për ekranet e vogla.
- `database/schema.sql` – tabela e llogarive të klientëve.
- `regjistrimi.php`, `hyrja.php`, `profili.php` dhe `dalja.php` – krijimi i llogarisë, hyrja, profili dhe dalja.

Kërkesat për riparim dhe paneli i administratorit janë hapat e ardhshëm.
Mos ngarkoni fjalëkalime ose të dhëna reale të klientëve në GitHub.
