<?php

// Formularet jashte panelit.
abstract class FormPage extends Page
{
    use FormFields;

    protected array $scripts = ['klientet.js', 'validimi.js'];
}
