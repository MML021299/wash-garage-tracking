<?php

namespace Core\middleware;

class Admin
{
  public function handle()
  {
    if (!isset($_SESSION['user']) || !isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] !== true) {
      header('location: /transactions');
      exit();
    }
  }
}