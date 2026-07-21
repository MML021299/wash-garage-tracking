<?php

namespace Core;

class Authenticator {
    public function attempt($username, $password) {
        $user = App::resolve(Database::class)->query('SELECT * from users WHERE username = :username', [
            'username' => $username
        ])->find();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $this->login([
                    'username' => $username,
                    'id' => $user['id']
                ]);
            
                return true;
            }
        }

        return false;
    }

    public function login($user) {
        $_SESSION['user'] = [
            'username' => $user['username'],
            'user_id' => $user['id']
        ];
    
        session_regenerate_id(true);
    }

    public function logout() {
        Session::destroy();
    }
}