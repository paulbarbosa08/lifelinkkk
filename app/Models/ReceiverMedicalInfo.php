<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiverMedicalInfo extends Model
{
    use HasFactory;

    protected $table = 'receivermedicalinfo';
    protected $primaryKey = 'receiver_medical_id';

    public $timestamps = false; // ✅ IMPORTANT FIX

    protected $fillable = [
        'receiver_id',
        'receiver_bloodtype',
        'receiver_height',
        'receiver_weight',
        'receiver_healthstatus',
        'receiver_lastcheckupdate',
        'receiver_bloodpressure',
        'receiver_remarks',
    ];

    public function receiver()
    {
        return $this->belongsTo(Receiver::class, 'receiver_id', 'receiver_id');
    }
}
