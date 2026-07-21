<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$users = $db->query('select * from users')->get();

$openModal = false;

view("users.view.php", [
  'heading' => 'Users',
  'users' => $users,
  'openModal' => $openModal
]);
