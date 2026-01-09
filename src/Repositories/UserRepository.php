<?php

namespace Ycode\Kari\Repositories;

use Ycode\Kari\Core\Connection;
use Ycode\kari\Model\User;
use PDO;

class UserRepository
{
    private ?PDO $db=null;

    public function __construct()
    {
        $this->db = Connection::getConnection();    
    }

    public function findByEmail(string $email): ?User {
        $selectUser = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $selectUser->execute([$email]);
        $selectUser->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE , User::class, ["traveler",true, null, null, null, null, null, null, null, null, null, null]);
        $user= $selectUser->fetch( );

        return $user ?: null;
    }

    public function addUser(User $user):void
    {
        $insertingUser = $this->db->prepare("INSERT INTO users (email, password, first_name, last_name,sex, role, is_active)
                                            VALUES (?,?,?,?,?,?,?)");
        $insertingUser->execute([$user->getEmail(),$user->getPassword(), $user->getFname(), $user->getLname(), $user->getSex(), $user->getRole(), $user->getStatus()]);
    }

    public function findById($user_id): ?User
    {
        $stmt= $this->db->prepare("select * from users where id= :user_id");
        $stmt->execute([':user_id'=>$user_id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, User::class, []);
        $user= $stmt->fetch();

        return $user ?: null;
    }

}

?>