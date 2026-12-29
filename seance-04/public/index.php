<?php
require_once __DIR__ . '/../config/config.php';
require_once RACINE . '/app/autoload.php';
require_once RACINE . '/app/helpers.php';

// TODO: delete after the migration
require_once RACINE . '/src/db.php';
require_once RACINE . '/src/actions.php';
require_once RACINE . '/src/router.php';

use App\Core\Request;
use App\Core\Router;

register_shutdown_function('journaliser');


$routeur = new Router(require RACINE . '/config/routes.php');
$routeur->repartir(new Request());
