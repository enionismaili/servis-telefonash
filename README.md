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

Klientët mund të dërgojnë kërkesa dhe të shohin statusin te profili. Administratori menaxhon statusin e kërkesave dhe mund të shtojë, ndryshojë ose fshijë shërbime.

## Struktura

- `assets/css/` – stilet.
- `assets/js/` – JavaScript.
- `assets/images/` – fotografitë.
- `includes/` – pjesët e përbashkëta të faqeve.
- `html/` – skedarët HTML të pjesës së klientëve, që ngarkohen nga faqet PHP.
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
GRANT SELECT, INSERT, UPDATE (status) ON servis_telefonash.repair_requests TO 'servis_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON servis_telefonash.services TO 'servis_app'@'localhost';
```

Për një databazë të krijuar para shtimit të panelit, importoni sërish `schema.sql` dhe ekzekutoni `mysql -u root -p < database/add-user-role.sql` një herë për të shtuar kolonën `role`. Ekzekutoni edhe komandat `GRANT` më sipër. Llogaritë dhe kërkesat ekzistuese ruhen.

Nëse paneli tashmë punon dhe po shtoni menaxhimin e shërbimeve, importoni sërish `schema.sql` dhe ekzekutoni vetëm komandën `GRANT` për `services`.

Kopjoni `config/database.example.php` si `config/database.php` dhe vendosni fjalëkalimin e përdoruesit MySQL. Ky skedar përjashtohet nga Git.

Nisni serverin PHP:

```sh
php -S 127.0.0.1:8085
```

Pastaj hapni `http://127.0.0.1:8085` në shfletues. Serveri ndalet me `Ctrl+C`.
Ky server përdoret vetëm për zhvillim lokal.

## Llogaria e administratorit

Regjistroni një llogari me formularin e faqes. Në MySQL, caktojini rolin duke përdorur emailin e saj:

```sql
UPDATE servis_telefonash.users SET role = 'admin' WHERE email = 'admin@example.test';
```

Hyni përsëri me atë llogari dhe zgjidhni **Administrimi** në menu. Regjistrimet e reja marrin rolin e klientit.

## Gjendja aktuale

- `index.php` – ballina me shërbimet kryesore dhe hapat e riparimit.
- `sherbimet.php` – çmimorja me shërbimet që publikon administratori.
- `includes/header.php` dhe `includes/footer.php` – menuja dhe fundi i përbashkët i faqeve.
- `assets/css/style.css` – stilet dhe përshtatja për ekranet e vogla.
- `database/schema.sql` – tabelat e llogarive dhe të kërkesave.
- `regjistrimi.php`, `hyrja.php`, `profili.php` dhe `dalja.php` – krijimi i llogarisë, hyrja, profili dhe dalja.
- `kerkesa.php` – formulari për kërkesë riparimi. Statusi fillestar është “Në pritje”.
- `admin/index.php` – lista e kërkesave dhe përditësimi i statusit.
- `admin/services.php` – shtimi, ndryshimi dhe fshirja e shërbimeve në MySQL. Në një databazë të re, çmimorja është bosh derisa të shtohet shërbimi i parë.

Mos ngarkoni fjalëkalime ose të dhëna reale të klientëve në GitHub.
