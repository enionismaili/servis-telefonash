<?php
$pageTitle = 'Shërbimet';
$currentPage = 'services';
include 'includes/header.php';
?>

<main class="container">
    <section class="page-intro">
        <h1>Shërbimet dhe çmimet</h1>
        <p>Më poshtë janë disa nga riparimet që ofron servisi.</p>
    </section>

    <section class="section">
        <h2>Lista e shërbimeve</h2>
        <p id="price-note" class="note">Çmimet janë orientuese për projektin. Çmimi përfundimtar varet nga modeli dhe gjendja e telefonit.</p>
        <div class="table-wrapper" role="region" aria-label="Çmimorja e shërbimeve" tabindex="0">
            <table aria-describedby="price-note">
                <caption>Çmimorja e riparimeve</caption>
                <thead>
                    <tr>
                        <th scope="col">Shërbimi</th>
                        <th scope="col">Përshkrimi</th>
                        <th scope="col">Çmimi nga</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Ndërrim ekrani</th>
                        <td>Zëvendësimi i ekranit të dëmtuar.</td>
                        <td>30 €</td>
                    </tr>
                    <tr>
                        <th scope="row">Ndërrim baterie</th>
                        <td>Zëvendësimi i baterisë së konsumuar.</td>
                        <td>15 €</td>
                    </tr>
                    <tr>
                        <th scope="row">Riparim i portës së karikimit</th>
                        <td>Kontrolli dhe riparimi i portës së karikimit.</td>
                        <td>15 €</td>
                    </tr>
                    <tr>
                        <th scope="row">Rregullim i softuerit</th>
                        <td>Kontrolli i problemeve me sistemin dhe aplikacionet.</td>
                        <td>10 €</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
