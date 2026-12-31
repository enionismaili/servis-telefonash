<?php

class HomePage extends Page
{
    protected string $title = 'Ballina';

    protected function content(): void
    {
        ?>
        <section class="customer-hero" aria-labelledby="hero-title">
            <div class="hero-copy">
                <h1 id="hero-title">Riparim për <em>telefonin tënd.</em></h1>
                <p>Shiko çmimet orientuese, dërgo një kërkesë dhe ndiq statusin e riparimit nga llogaria jote.</p>
                <div class="hero-actions">
                    <a class="button" href="kerkesa.php">Kërko riparim <span aria-hidden="true">↗</span></a>
                    <a class="button button-outline" href="sherbimet.php">Shiko shërbimet</a>
                </div>
            </div>
            <div class="hero-photo">
                <img class="hero-image" src="assets/images/riparim-telefoni.jpg" width="1199" height="1312"
                    alt="Teknik duke riparuar një telefon të hapur me kaçavidë precize" fetchpriority="high">
            </div>
        </section>

        <section class="section repair-steps" aria-labelledby="steps-title">
            <h2 id="steps-title">Si bëhet riparimi?</h2>
            <ol>
                <li><strong>Dërgo kërkesën</strong><p>Shkruaj modelin e telefonit dhe përshkruaj problemin.</p></li>
                <li><strong>Mirato çmimin</strong><p>Servisi e përcakton çmimin pas kontrollit të telefonit.</p></li>
                <li><strong>Ndiq statusin</strong><p>Shiko përditësimet e riparimit te <a href="profili.php">llogaria jote</a>.</p></li>
            </ol>
        </section>

        <section class="section tips" aria-labelledby="tips-title">
            <h2 id="tips-title">Këshilla për telefonin</h2>
            <div class="tip-slider" aria-live="polite">
                <p class="tip">Mbaje baterinë mes 20% dhe 80% që të zgjasë më shumë.</p>
                <p class="tip" hidden>Përdor mbrojtës ekrani dhe mbështjellës që thyerjet të jenë më të rralla.</p>
                <p class="tip" hidden>Bëj kopje rezervë të të dhënave para se ta sjellësh telefonin për riparim.</p>
            </div>
            <div class="tip-buttons">
                <button type="button" class="button button-outline" id="prev-tip">Para</button>
                <button type="button" class="button button-outline" id="next-tip">Pas</button>
            </div>
        </section>
        <?php
    }
}
