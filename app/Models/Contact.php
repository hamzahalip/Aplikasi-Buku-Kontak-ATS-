<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model {
    protected $fillable = ['full_name', 'phone_number', 'group_id', 'company_id', 'user_id'];

    public function groups() 
{
    return $this->belongsToMany(Group::class, 'contact_group');
}

    public function company() {
        return $this->belongsTo(Company::class);
    }
    
    public function user() {
        return $this->belongsTo(User::class);
    }
}
