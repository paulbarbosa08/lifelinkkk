<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganDonated extends Model
{
    protected $table = 'organdonated';
    protected $primaryKey = 'donation_id';
    public $timestamps = false; // since your table has no created_at/updated_at

    protected $fillable = [
        'donor_id',
        'doctor_id',
        'organ_donated',
        'remark',
        'date_donation',
        'deleted_at',
    ];
}

