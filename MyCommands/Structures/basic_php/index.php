<?php

$Core = new Core();

//This is not safe for production, but I find it useful for development
$url = $_SERVER['REQUEST_URI'];
$parts = explode('/', $url);

$Core->view(($parts[1] != "") ? $parts[1] : 'index');

class Core
{
    public function view(string $view, array $data = [])
    {
        require_once 'Assets/Views/' . $view . '.php';
    }

    public function component(string $component, array $data = [])
    {
        require 'Assets/Components/' . $component . '.php';
    }
}
