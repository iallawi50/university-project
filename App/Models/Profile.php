<?php

namespace App\Models;

use Model;

class Profile extends Model
{
    public $id;
    public $name;
    public $date_of_birth;
    public $gender;
    public $relationship;
    public $user_id;
    public $created_at;
    public $updated_at;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function diagnoses()
    {
        return $this->hasMany(Diagnosis::class);
    }

    public function getAge()
    {
        if (empty($this->date_of_birth)) {
            return null;
        }
        try {
            $birthDate = new \DateTime($this->date_of_birth);
            $today = new \DateTime('today');
            return $birthDate->diff($today)->y;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getInitials()
    {
        $words = preg_split('/\s+/', trim($this->name));
        $initials = "";
        foreach (array_slice($words, 0, 2) as $w) {
            $initials .= mb_substr($w, 0, 1);
        }
        return mb_strtoupper($initials);
    }
}
