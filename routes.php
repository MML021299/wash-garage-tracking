<?php

$router->get('/', '/index.php')->only('guest');

$router->get('/users', '/users/index.php')->only('auth');
$router->delete('/users', '/users/destroy.php')->only('auth');
$router->patch('/users/update', '/users/update.php')->only('auth');
$router->get('/user/check-admin', '/users/check-admin.php')->only('auth');
$router->post('/user/role-update', '/users/role-update.php')->only('auth');

$router->get('/home', '/home/index.php')->only('auth');

// $router->get('/register', '/registration/create.php')->only('guest');
$router->post('/register', '/registration/store.php')->only('guest');

// $router->get('/login', '/session/create.php')->only('guest');
$router->post('/session', '/session/store.php')->only('guest');
$router->delete('/session', '/session/destroy.php')->only('auth');