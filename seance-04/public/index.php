<?php
require_once __DIR__ . '/../src/config.php';
require_once RACINE . '/src/helpers.php';
require_once RACINE . '/src/db.php';
require_once RACINE . '/src/actions.php';
require_once RACINE . '/src/router.php';

register_shutdown_function('journaliser');

$routes = require RACINE . '/src/routes.php';
repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);