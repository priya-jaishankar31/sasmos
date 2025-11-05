<?php

/**
 * Notifications Model
 *
 * Notifications Model manages Notifications operation. 
 *
 * @category   Notifications
 * @package    Buy2rental
 * @author     Migrateshop
 * @copyright  2018 Migrateshop
 * @license    
 * @version    1.3
 * @link       http://migrateshop.com
 * @since      Version 1.3
 * @deprecated None
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifications extends Model
{
    protected $table = 'notifications';

    public function users()
    {
     return $this->belongsTo('App\Models\User', 'user_id', 'id');
    }

}
