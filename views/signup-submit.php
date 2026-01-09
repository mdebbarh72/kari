<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Ycode\Kari\Core\Request;
use Ycode\Kari\controllers\AuthController;
use Ycode\Kari\Model\User;

// $request= new Request($_POST, $_GET, $_FILES);
$user= new User($_POST['user-role'],
                true,
                null,
                $_POST['first-name'],
                $_POST['last-name'],
                $_POST['email'],
                $_POST['password'],
                $_POST['confirm_password'],
                null,
                null,
                null,
                null
);

$controller = new AuthController();
$controller->signup($user)

?>