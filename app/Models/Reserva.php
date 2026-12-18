<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'fecha',
    'hora',
    'type',
    'status'
])]
class Reserva extends Model
{
    use HasFactory;
    protected $table = 'reservas';
    /*protected $fillable = [
        'user_id',
        'fecha',
        'hora',
        'type',
        'status',
    ];*/
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }
    
    protected $hidden = [];

    // Una reserva pertenece a un usuario
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
