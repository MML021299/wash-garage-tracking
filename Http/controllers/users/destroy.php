<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// $currentUserId = 3;

// $note = $db->query('select * from users where id = :id', [
//     'id' => $_POST['id']
// ])->findOrFail();

// authorize($note['user_id'] === $currentUserId);

// dd($_POST);

$db->query('delete from users where id = :id', [
  'id' => $_POST['item_id']
]);

header('location: /users');
exit();
