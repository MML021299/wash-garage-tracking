<?php

namespace Core\middleware;

class Guest
{
    public function handle()
    {
        // if ($_SESSION['user'] && !str_starts_with($_SERVER['REQUEST_URI'], '/participant-registration') ?? false) {
        //     header('location: /matches');
        //     exit();
        // }

        if ($_SESSION['user'] ?? false) {
            header('location: /matches');
            exit();
        }
    }
}