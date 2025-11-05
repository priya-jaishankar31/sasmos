<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Properties;
use App\Models\Bookings;
use DB;

class DashboardController extends Controller
{
    public function index(){
    	
    	$data['total_users_count'] = 10;
    	$data['total_property_count'] =20;
    	$data['total_reservations_count'] = 10;

    	$data['today_users_count'] = 10;
    	$data['today_property_count'] = 20;;
    	$data['today_reservations_count'] = 20;;


    	return view('admin.dashboard',$data);
    }
}
