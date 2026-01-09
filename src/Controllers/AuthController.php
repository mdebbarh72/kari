<?php

namespace Ycode\kari\controllers;

use Ycode\Kari\validators\LoginValidator;
use Ycode\Kari\validators\SignupValidator;
use Ycode\Kari\Repositories\UserRepository;
use Ycode\Kari\Model\User;
use Exception;
use Ycode\Kari\core\Request;

class AuthController
{
    private UserRepository $users;
    private SignupValidator $signupValidator;
    private LoginValidator $loginValidator;

    public function __construct()
    {
        $this->users = new UserRepository();
        $this->signupValidator = new SignupValidator();
        $this->loginValidator = new LoginValidator();
    }

    public function signup(User $user): void
    {
        try {

            $validated = $this->signupValidator->validate($user);

            if ($this->users->findByEmail($validated->getEmail())) {
                throw new Exception("Email already exists.");
            }

            $this->users->addUser($validated);
            
            header("Location: /views/login.php");
            exit;

        } catch (Exception $e) {
            
            echo $e->getMessage();
        }
    }

    public function login(User $data): void
    {
        try {
            
            $credentials = $this->loginValidator->validate($data);

            
            $user = $this->users->findByEmail($credentials->getEmail());

             
            if (!$user || !password_verify($credentials->getPassword(), $user->getPassword())) {
                throw new Exception("Invalid email or password.");
            }

            $sessionLifetime = 60 * 60 * 24;

            ini_set('session.gc_maxlifetime', $sessionLifetime);
            session_set_cookie_params([
                'lifetime' => $sessionLifetime,
                'path'     => '/',
                'domain'   => '',
                'secure'   => false,   
                'httponly' => true,
                'samesite' => 'Strict'
            ]);

            session_start();
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['login_time']= time();
            $_SESSION['user']=  serialize($user);

            if($user->getRole()==='admin') { header("Location: /kari/dashboard.php"); exit();}
            else { header('Location: /views/my_rentals.php'); exit();}
            
            

        } catch (Exception $e) {
            echo $e->getMessage();
        
    }
    }
    public function logout(): void
    {
        session_unset();
        session_destroy();
        header("Location: /kari/index.php");
        exit;
    }
}

