<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Helpers\Common;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use View;
use Auth;
use App;
use Session;
use Route;
use App\Models\Currency;
use App\Models\Page;
use App\Models\Settings;
use App\Models\StartingCities;
use App\Models\Banners;
use App\Models\language;
use App\Models\Admin;
use Twilio\Rest\Client;
use DB;
require base_path() . '/vendor/autoload.php';

        //require __DIR__ . '/vendor/autoload.php';

class HomeController extends Controller
{
    private $helper;
    
    public function __construct()
    {
        $this->helper = new Common;
    }
     


    public function login()
    {
        return redirect('vendor/login');
    }
   

}
