<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsentForm extends Model
{
    protected $table = 'consentform';
    protected $primaryKey = 'consent_id';
    public $timestamps = false;

    protected $fillable = [
        'donor_id',
        'consentsigned',
        'witnessname',
        'relationship',
    ];
}
