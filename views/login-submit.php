<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Ycode\Kari\Core\Request;
use Ycode\Kari\controllers\AuthController;
use Ycode\Kari\Model\User;

$user= new User(null,
                null,
                null,
                null,
                null,
                $_POST['email'],
                $_POST['password'],
                null,
                null,
                null,
                null,
                null
);

$controller = new AuthController();
$controller->login($user);

?>