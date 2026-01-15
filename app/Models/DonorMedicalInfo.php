<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonorMedicalInfo extends Model
{
    protected $table = 'donormedicalinfo';
    protected $primaryKey = 'donor_medical_id';
    public $timestamps = false;

    protected $fillable = [
        'donor_id',
        'donor_bloodtype',
        'donor_height',
        'donor_weight',
        'donor_healthstatus',
        'donor_lastcheckupdate',
        'donor_bloodpressure',
        'donor_remarks',
    ];
}
