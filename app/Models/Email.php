<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'user_details';

    public function campaignToken()
    {
        return $this->belongsTo(Token::class, 'campaign_token_id');
    }
}