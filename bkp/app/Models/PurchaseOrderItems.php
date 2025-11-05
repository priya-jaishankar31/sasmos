<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PurchaseOrderItems extends Authenticatable
{
    protected $table = 'purchase_order_items';
   // public $fillable = ['delivery_date', 'qty', 'price'];
}
