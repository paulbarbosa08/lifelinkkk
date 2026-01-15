<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receiver extends Model
{
    use HasFactory;

    protected $table = 'receivers';
    protected $primaryKey = 'receiver_id';
    public $timestamps = false; // your migration has no timestamps

    protected $fillable = [
        'receiver_fullname',
        'receiver_age',
        'receiver_dateofbirth',
        'receiver_sex',
        'receiver_address',
        'receiver_contactno',
        'receiver_email',
    ];

    public function medicalInfo()
    {
        return $this->hasOne(ReceiverMedicalInfo::class, 'receiver_id', 'receiver_id');
    }

    public function organNeeded()
    {
        return $this->hasMany(OrganNeeded::class, 'receiver_id', 'receiver_id');
    }
}
