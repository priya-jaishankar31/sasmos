<?php
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PurchaseOrderItemsUpdate extends Authenticatable
{


    protected $table = 'purchase_order_items_update';



}
