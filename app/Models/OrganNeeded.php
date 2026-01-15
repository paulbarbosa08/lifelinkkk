<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganNeeded extends Model
{
    use HasFactory;

    protected $table = 'organneeded';
    protected $primaryKey = 'organ_needed_id';
    public $timestamps = false;

    protected $fillable = [
        'receiver_id',
        'organ_needed',
        'date_requested',
        'urgency_level',
        'status',
    ];

    public function receiver()
    {
        return $this->belongsTo(Receiver::class, 'receiver_id', 'receiver_id');
    }
}
