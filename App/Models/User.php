<?php

namespace App\Models;

use Model;

class User extends Model
{

    public $id;
    public $name;
    public $username;
    public $email;
    public $is_admin;
    protected $password;
    
    public function setPassword($password)
    {
        $this->password = $password;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function isAdmin(): bool
    {
        return !empty($this->is_admin);
    }

    public function profiles()
    {
        return $this->hasMany(Profile::class);
    }
}
