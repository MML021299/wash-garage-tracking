<?php

namespace Core\middleware;

class Admin
{
  public function handle()
  {
    if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] !== 1) {
      header('location: /home');
      exit();
    }
  }
}