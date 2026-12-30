<?php

use App\Core\Request;
use App\Core\Router;

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';
require_once RACINE . '/app/helpers.php';

register_shutdown_function('journaliser');

$routeur = new Router(require RACINE . '/config/routes.php');
$routeur->repartir(new Request());
