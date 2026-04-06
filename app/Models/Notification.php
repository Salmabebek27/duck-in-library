<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    // Tambahkan baris ini biar gak error MassAssignment lagi
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'is_read'
    ];

    // Relasi ke User (opsional tapi bagus buat ke depannya)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}