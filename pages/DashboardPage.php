<?php

class DashboardPage extends AdminPage
{
    protected string $title = 'Paneli';

    protected function content(): void
    {
        ?>
        <section class="page-intro">
            <h1>Paneli i administratorit</h1>
            <p>Mirë se erdhe, <?= $this->escape($this->session->userName()) ?>.</p>
        </section>

        <section class="section" aria-labelledby="summary-title">
            <h2 id="summary-title">Gjendja e servisit</h2>
            <?php $this->showSafely(fn() => $this->summary()); ?>
            <div class="row-actions">
                <a class="button" href="kerkesat.php">Menaxho kërkesat</a>
                <a class="button" href="sherbimet.php">Menaxho shërbimet</a>
                <a class="button" href="perdoruesit.php">Menaxho përdoruesit</a>
            </div>
        </section>
        <?php
    }

    private function summary(): void
    {
        ?>
            <ul class="summary">
<?php foreach ($this->numbers() as $label => $number): ?>
                <li><strong><?= $number ?></strong> <?= $label ?></li>
<?php endforeach; ?>
            </ul>
        <?php
    }

    private function numbers(): array
    {
        $statistics = new Statistics(Database::connect());

        return [
            'Kërkesa gjithsej' => $statistics->requests(),
            'Kërkesa të hapura' => $statistics->openRequests(),
            'Shërbime' => $statistics->services(),
            'Përdorues' => $statistics->users(),
        ];
    }
}
