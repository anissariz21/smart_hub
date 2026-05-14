<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'equipment_id', 'start_time',
        'end_time', 'status', 'notes',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    public function user()      { return $this->belongsTo(User::class); }
    public function equipment() { return $this->belongsTo(Equipment::class); }
    public function checkIn()   { return $this->hasOne(CheckIn::class); }
}