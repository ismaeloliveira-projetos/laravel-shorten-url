<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'short_urls'; // nome real da tabela

    protected $fillable = [
        'original_url',
        'short_code',
    ];

    // retorna a URL encurtada completa (http://localhost/abc123)
    public function getShortUrlAttribute()
    {
        return url($this->short_code);
    }
}
