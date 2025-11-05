<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Buyer extends Authenticatable
{
    protected $guard = 'buyer';
	protected $table = 'buyer_users';
}
