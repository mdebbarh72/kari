<?php 

namespace Ycode\Kari\Model;

class User {

    private ?string $role=null;
    private ?bool $is_active=null;
    private ?int $id = null;
    private ?string $first_name = null;
    private ?string $last_name = null; 
    private ?string $email = null;
    private ?string $password = null;
    private ?string $confirm_password = null;
    private ?string $sex=null;
    private ?string $created_at = null;
    private ?string $updated_at = null;
    private ?string $deleted_at = null;


    public function __construct(?string $role= null, ?bool $is_active=null, ?int $id=null, ?string $fname=null, ?string $lname=null, ?string $email=null, ?string $password=null, ?string $confirm_password=null,?string $sex=null, ?string $created_at = null, ?string $updated_at = null, ?string $deleted_at = null)
    {
        $this->role= $role;
        $this->is_active= $is_active;
        $this->id= $id;
        $this->first_name= $fname;
        $this->last_name= $lname;
        $this->email= $email;
        $this->password= $password;
        $this->confirm_password= $confirm_password;
        $this->sex= $sex;
        $this->created_at= $created_at;
        $this->updated_at= $updated_at;
        $this->deleted_at= $deleted_at;
    }

    public function getRole(): ?string { return $this->role; }
    public function getStatus(): ?bool { return $this->is_active; }
    public function getId(): ?int { return $this->id; }
    public function getFname(): ?string { return $this->first_name; }
    public function getLname(): ?string { return $this->last_name; }
    public function getEmail(): ?string { return $this->email; }
    public function getPassword(): ?string { return $this->password; }
    public function getConfirmPassword(): ?string { return $this->confirm_password; }
    public function getSex(): ?string { return $this->sex; }
    public function getCreatedAt(): ?string { return $this->created_at; }
    public function getUpdatedAt(): ?string { return $this->updated_at; }
    public function getDeletedAt(): ?string { return $this->deleted_at; }

    public function setRole(?string $role) { $this->role= $role; }
    public function setStatus(?bool $status) { $this->is_active= $status; }
    public function setId(?int $id) { $this->id= $id; }
    public function setFname(?string $fname) { $this->first_name= $fname; }
    public function setLname(?string $lname) { $this->last_name= $lname; }
    public function setEmail(?string $email) { $this->email= $email; }
    public function setPassword(?string $password) { $this->password= $password; }
    public function setConfirmPassword(?string $confirm_password) { $this->confirm_password = $confirm_password; }
    public function setCreatedAt(?string $created_at) { $this->created_at = $created_at; }
    public function setUpdatedAt(?string $updated_at) { $this->updated_at = $updated_at; }
    public function setDeletedAt(?string $deleted_at) { $this->deleted_at = $deleted_at; }

    public function getFullName(): string {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function isAdmin(): bool {
        return $this->role === 'admin';
    }

    public function isHost(): bool {
        return $this->role === 'host';
    }

    public function isTraveler(): bool {
        return $this->role === 'voyageur';
    }


}

?>