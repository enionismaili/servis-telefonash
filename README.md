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

Ballina dhe faqja publike e shërbimeve janë implementuar. Funksionet me përdorues dhe databazë janë ende të planifikuara.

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

Për faqet aktuale nevojitet vetëm PHP. Hapni terminalin në folderin e projektit dhe ekzekutoni:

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

Databaza, hyrja e përdoruesve dhe kërkesat për riparim ende nuk janë implementuar.
Mos ngarkoni fjalëkalime ose të dhëna reale të klientëve në GitHub.
