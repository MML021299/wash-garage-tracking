<?php

use Core\Session;

// $notes = $db->query('select * from users')->get();

// dd($notes);

view("index.view.php", [
    'heading' => 'Login',
    'errors' => Session::get('errors')
]);