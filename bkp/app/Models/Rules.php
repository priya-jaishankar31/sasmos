<?php

/**
 * Rules Model
 *
 * Rules Model manages Rules operation. 
 *
 * @category   Rules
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

class Rules extends Model
{
	protected $table = 'rules';
	public $timestamps = false;
}
