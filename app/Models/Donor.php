<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    protected $table = 'donors';
    protected $primaryKey = 'donor_id';
    public $timestamps = false;

    protected $fillable = [
        'donor_fullname',
        'donor_age',
        'donor_dateofbirth',
        'donor_sex',
        'donor_address',
        'donor_contactno',
        'donor_email',
    ];
}
