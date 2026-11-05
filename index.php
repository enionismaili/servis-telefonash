<?php
$pageTitle = 'Ballina';
$currentPage = 'home';
include 'includes/header.php';
?>

<main class="container">
    <section class="intro">
        <h1>Riparime dhe mirëmbajtje për telefonin tuaj</h1>
        <p>Ndërrim ekrani, baterie dhe riparime të tjera për telefona. Shikoni shërbimet për të mësuar më shumë.</p>
        <a class="button" href="sherbimet.php">Shiko shërbimet</a>
    </section>

    <section class="section">
        <h2>Shërbimet kryesore</h2>
        <div class="service-list">
            <article class="service-card">
                <h3>Ndërrim ekrani</h3>
                <p>Zëvendësimi i ekranit të thyer ose i ekranit që nuk reagon në prekje.</p>
            </article>
            <article class="service-card">
                <h3>Ndërrim baterie</h3>
                <p>Zëvendësimi i baterisë kur telefoni fiket ose e humb shpejt ngarkesën.</p>
            </article>
            <article class="service-card">
                <h3>Probleme me karikimin</h3>
                <p>Kontrolli i portës së karikimit dhe riparimi sipas problemit të gjetur.</p>
            </article>
        </div>
    </section>

    <section class="section about">
        <h2>Si bëhet riparimi?</h2>
        <ol>
            <li>Përshkruhet problemi dhe kontrollohet telefoni.</li>
            <li>Përcaktohet çmimi në varësi të modelit dhe defektit.</li>
            <li>Pas miratimit të klientit, kryhet riparimi dhe testohet telefoni.</li>
        </ol>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
