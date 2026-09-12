<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = ['name', 'user_id'];

    // Cukup satu fungsi ini saja untuk Many-to-Many
    public function contacts()
    {
        return $this->belongsToMany(Contact::class, 'contact_group');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}