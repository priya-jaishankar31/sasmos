<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class MDR_Asn_items extends Authenticatable
{
    protected $table = 'mdr_asn_items';
}
