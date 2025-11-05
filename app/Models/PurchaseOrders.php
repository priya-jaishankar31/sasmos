<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PurchaseOrders extends Authenticatable
{
   
  
    protected $table = 'purchase_orders';

    public $timestamps = false;
    //const updated_at = 'modified'; 
}
