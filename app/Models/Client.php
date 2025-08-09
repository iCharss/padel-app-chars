<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'logo_image_id',
        'primary_color',
        'secondary_color'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
