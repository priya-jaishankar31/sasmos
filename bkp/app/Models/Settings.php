<?php

/**
 * Settings Model
 *
 * Settings Model manages Settings operation. 
 *
 * @category   Settings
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
class Settings extends Model
{
	protected $table = 'settings';
    public $timestamps = false;
}
