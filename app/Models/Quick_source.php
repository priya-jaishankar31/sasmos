<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Quick_source extends Authenticatable
{
   // use HasFactory, Notifiable;


    protected $table = 'quicksource';
    protected $fillable = [
        'createdby',
        'createddate',
        'customer_partno',
        'smhet_part',
        'mfg_partno',
        'descrp',
        'manufacturer',
        'commodity',
        'uom',
        'qty',
        'project_qty',
        'project_code',
        'countrycode',
        'currency',
        'status',
        'latest',
        'rfqNo'
    ];
}
