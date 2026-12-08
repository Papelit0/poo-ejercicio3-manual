<?php

use Controller\BancoController;
use View\BancoView;

spl_autoload_register(function (string $class) {
    $path = str_replace("\\", "/", $class) . ".php";
    $path = 'src/' . $path;
    require $path;
});

$vista = new BancoView();
$controller = new BancoController($vista);

echo $controller->mostrarBanco();
