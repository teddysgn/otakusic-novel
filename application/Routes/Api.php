<?php

$routes->get('/api/auth/(:any)/', 'Api\AuthController::$1');
$routes->post('/api/auth/(:any)/', 'Api\AuthController::$1');
$routes->get('/api/auth/(:any)/(:any)/', 'Api\AuthController::$1:$2');
$routes->post('/api/auth/(:any)/(:any)/', 'Api\AuthController::$1:$2');



$routes->get('/api/posts/(:any)/(:any)/(:any)/(:any)/paged/(:num)/', 'Api\PostsController::$1:$2:$3:$4:$5');
$routes->get('/api/posts/(:any)/(:any)/(:any)/(:any)/(:num)/', 'Api\PostsController::$1:$2:$3:$4:$5');
$routes->post('/api/posts/(:any)/(:any)/(:any)/(:any)/(:num)/', 'Api\PostsController::$1:$2:$3:$4:$5');
$routes->get('/api/posts/(:any)/(:any)/(:any)/(:num)/', 'Api\PostsController::$1:$2:$3:$4');
$routes->post('/api/posts/(:any)/(:any)/(:any)/(:num)/', 'Api\PostsController::$1:$2:$3:$4');
$routes->get('/api/(:any)/(:any)/(:any)/(:any)', 'Api\$1Controller::$2:$3:$4');
$routes->post('/api/(:any)/(:any)/(:any)/(:any)', 'Api\$1Controller::$2:$3:$4');
$routes->get('/api/(:any)/(:any)/(:any)', 'Api\$1Controller::$2:$3');
$routes->post('/api/(:any)/(:any)/(:any)', 'Api\$1Controller::$2:$3');
$routes->get('/api/(:any)/(:any)', 'Api\$1Controller::$2');
$routes->post('/api/(:any)/(:any)', 'Api\$1Controller::$2');

// dành cho file và auth controller không thông qua /
$routes->get('api/(:any)/(:any)', 'Api\$1Controller::$2');
$routes->post('api/(:any)/(:any)', 'Api\$1Controller::$2');
$routes->put('api/(:any)/(:any)', 'Api\$1Controller::$2');
$routes->delete('api/(:any)/(:any)', 'Api\$1Controller::$2');
