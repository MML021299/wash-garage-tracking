<?php

$router->get('/', '/index.php')->only('guest');

$router->get('/users', '/users/index.php')->only('admin');
$router->post('/users/update', '/users/update.php')->only('admin');
$router->post('/users/delete', '/users/delete.php')->only('admin');

$router->get('/home', '/home/index.php')->only('auth');

// Transactions routes
$router->get('/transactions', '/transactions/index.php')->only('auth');
$router->get('/transactions/filter', '/transactions/filter.php')->only('auth');
$router->post('/transactions/create', '/transactions/create.php')->only('auth');
$router->post('/transactions/update', '/transactions/update.php')->only('auth');
$router->post('/transactions/delete', '/transactions/delete.php')->only('admin');
$router->get('/transactions/export', '/transactions/export.php')->only('auth');

$router->get('/payroll', '/payroll/index.php')->only('admin');
$router->post('/payroll/employee-add', '/payroll/employee-add.php')->only('admin');
$router->post('/payroll/attendance-update', '/payroll/attendance-update.php')->only('admin');

$router->post('/services/create', '/services/create.php')->only('auth');
$router->post('/services/delete', '/services/delete.php')->only('auth');

$router->post('/car-models/create', '/car-models/create.php')->only('auth');
$router->post('/car-models/delete', '/car-models/delete.php')->only('auth');

// Analytics route
$router->get('/analytics', '/analytics/index.php')->only('admin');
$router->get('/analytics/chart-data', '/analytics/chart-data.php')->only('admin');

// $router->get('/register', '/registration/create.php')->only('guest');
$router->post('/register', '/registration/store.php')->only('guest');

// $router->get('/login', '/session/create.php')->only('guest');
$router->post('/session', '/session/store.php')->only('guest');
$router->delete('/session', '/session/destroy.php')->only('auth');