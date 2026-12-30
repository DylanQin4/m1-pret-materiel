<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';
require_once RACINE . '/app/helpers.php';

register_shutdown_function('journaliser');

Flight::set('flight.views.path', RACINE . '/app/Views');

require RACINE . '/config/routes.php';

Flight::set('flight.log_errors', true);

Flight::map('notFound', function (): void {
    erreur(404, 'Page introuvable.');
});
Flight::map('methodNotFound', function (): void {
    erreur(405, 'Methode non autorisee pour cette adresse.');
});

Flight::start();
