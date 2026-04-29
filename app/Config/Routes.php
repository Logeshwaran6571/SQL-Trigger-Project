<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'TriggerDemoController::index');
$routes->get('tasks/(:num)', 'TriggerDemoController::view/$1');
$routes->get('tasks/quick-delete/fees/by-student/(:num)', 'TriggerDemoController::quickDelete/fees/$1');
$routes->get('tasks/quick-delete/(:any)/(:num)', 'TriggerDemoController::quickDelete/$1/$2');
$routes->post('tasks/update-mentor/(:num)', 'TriggerDemoController::updateMentor/$1');
$routes->post('tasks/execute/(:num)', 'TriggerDemoController::execute/$1');
