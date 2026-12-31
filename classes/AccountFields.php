<?php

trait AccountFields
{
    protected function accountInputs(bool $register): void
    {
        ?>
                <label for="email">Emaili</label>
                <input type="email" id="email" name="email" data-rule="email" autocomplete="<?= $register ? 'email' : 'username' ?>"
                    maxlength="254" value="<?= $this->escape($this->values['email']) ?>" required>
                <?php $this->error('email'); ?>

                <label for="password">Fjalëkalimi</label>
                <input type="password" id="password" name="password" data-rule="password"
                    autocomplete="<?= $register ? 'new-password' : 'current-password' ?>" minlength="8" maxlength="72" required>
                <?php $this->error('password'); ?>

                <button type="button" class="button button-outline" id="toggle-password"
                    aria-controls="<?= $register ? 'password confirmation' : 'password' ?>">Shfaq fjalëkalimin</button>
        <?php
    }

    protected function guestOnly(): void
    {
        if ($this->session->isLoggedIn()) {
            $this->redirect('profili.php');
        }
    }
}
