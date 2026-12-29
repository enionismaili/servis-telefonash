<?php

// Formularet e panelit: hapen vetem per adminin.
abstract class AdminFormPage extends AdminPage
{
    use FormFields;

    protected array $scripts = ['validimi.js'];
}
