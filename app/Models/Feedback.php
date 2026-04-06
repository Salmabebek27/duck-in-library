<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    // Tambahkan baris ini! 
    // Sesuaikan namanya dengan yang ada di PHPMyAdmin lo (feedback atau feedbacks)
    protected $table = 'feedbacks'; 

    protected $fillable = ['user_id', 'pesan'];

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
    
}
