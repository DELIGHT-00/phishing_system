<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Token extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'campaign_tokens';

    public function userDetails()
    {
        return $this->hasMany(Email::class, 'campaign_token_id');
    }
}