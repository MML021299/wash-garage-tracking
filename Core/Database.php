<?php

namespace Core;

use PDO;

class Database
{
    public $connection;
    public $statement;

    public function __construct($config, $username = 'root', $password = '')
    {
        $dsn = 'mysql:' . http_build_query($config, '', ';');
        $this->connection = new PDO($dsn, $username, $password, [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        // Update last activity automatically if user is logged in
        $this->updateLastActivity();
    }

    private function updateLastActivity()
    {
        // if (session_status() === PHP_SESSION_NONE) {
        //     session_start();
        // }

        // if (isset($_SESSION['user']['user_id'])) {
        //     $stmt = $this->connection->prepare("UPDATE users SET last_activity = NOW() WHERE id = ?");
        //     $stmt->execute([$_SESSION['user']['user_id']]);
        // }
    }

    public function query($query, $params = [])
    {
        $this->statement = $this->connection->prepare($query);
        $this->statement->execute($params);
        return $this;
    }

    public function lastInsertId()
    {
        return $this->connection->lastInsertId();
    }

    public function get()
    {
        return $this->statement->fetchAll();
    }

    public function find()
    {
        return $this->statement->fetch();
    }

    public function findOrFail()
    {
        $result = $this->find();
        if (!$result) {
            abort();
        }
        return $result;
    }
}