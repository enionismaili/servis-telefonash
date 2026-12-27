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
            <?php $this->summary(); ?>
        </section>
        <?php
    }

    private function summary(): void
    {
        try {
            $numbers = $this->numbers();
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            echo '<p class="note" role="alert">Të dhënat nuk mund të lexohen për momentin.</p>';
            return;
        }
        ?>
            <ul class="summary">
<?php foreach ($numbers as $label => $number): ?>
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
