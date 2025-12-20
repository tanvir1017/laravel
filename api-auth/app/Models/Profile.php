<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Must match your migration columns!
     */
    protected $fillable = [
        'user_id',
        'bio',
        'avatar_url',
        'd_o_b',
    ];

    protected function casts(): array{
        return [
            'd_o_b' => 'date', // Cast 'd_o_b' to a date object
        ];
    }

    /**
     * Profile belongs to a User 
     * 
     */
    public function user(){
        return $this->belongsTo(User::class);
    }

}
