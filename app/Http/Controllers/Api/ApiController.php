<?php

namespace App\Http\Controllers;

use App\Communication as AppCommunication;
use App\Guarantee_detail as AppGuarantee_detail;
use Illuminate\Http\Request;
use App\Models\Register;
use App\Models\Forgot_otp;
use DateTime;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use App\Models\banners;
use App\Models\customers_details;
use App\Models\History_detail;
use Illuminate\Support\Facades\App;

class ApiController extends Controller
{

    //register
    public function register(Request $request)
    { echo "testxxxxx";exit();
        $request->validate([
            'name' => 'required',
            'mobile' => 'required|unique:registers,mobile',
            'password' => 'required',
            'confirm_password' => 'required',
        ]);

         $admin = new Register();
        // $admin->staff_id = $this->getstaffId();
        // $admin->name = $request->name;
        // $admin->mobile = $request->mobile;
        // $admin->type = $request->type;
        $admin->password = $request->password;
        $admin->confirm_password = $request->confirm_password;
       // $admin->status = 0;
        if ($admin->password == $admin->confirm_password) {

            $admin = new Register();
        $admin->staff_id = $this->getstaffId();
        $admin->name = $request->name;
        $admin->mobile = $request->mobile;
        $admin->type = $request->type;
        $admin->gender = "";
        $admin->email ="";
        $admin->address ="";
        $admin->profile_image ="";
        $admin->password = $request->password;
        $admin->confirm_password = $request->confirm_password;
        $admin->status = 0;
        $admin->save();
           // $users->save();
          
            if ($admin) {
                return response()->json(['Success' => 200, 'data' => $admin, 'message' => 'Register Successfully']);
            } else {
                return response()->json(['Success' => 200, 'data' => $admin, 'message' => 'Register Faild']);
            }
        } else {
            return response()->json(['Success' => 400, 'data' => $admin, 'message' => 'Password and confirm password not matched']);
        }
    }

    //login
    public function login(Request $request)
    {
        $login = Register::where('mobile', $request->mobile)->where('password', $request->password)->first();
        if ($login != "") {
            return response()->json(['Success' => 200,  'data' => $login, 'message' => 'Login Successfully']);
        } else {

            return response()->json(['Success' => 404,  'message' => 'Login Failed']);
        }
    }

    //Change Password
    public function change_password(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'old_password' => 'required',
            'new_password' => 'required',
        ]);
        $old_password = $request->old_password;
        $new_password = $request->new_password;
        $check_retail = Register::where('id', $request->id)->where('password', $old_password)->first();
        if ($check_retail != null) {
            $check_retail = Register::where('id', $request->id)->where('password', $old_password)->first();
            $check_retail->password = $new_password;
            $check_retail->save();
            return response()->json(['success' => 200, 'data' => $check_retail, 'message' => 'Password changed Successfully']);
        } else {
            return response()->json(['success' => 200, 'message' => 'Old Password Does Not Matched']);
        }
    }

    //Automatic Customer ID Generate
    public function getstaffId()
    {
        $latestAstro = Register::orderBy('created_at', 'DESC')->first();
        if ($latestAstro == null) {
            $customer_id = 'STF' . str_pad("0" + 1, 3, "0", STR_PAD_LEFT);
        } else {
            $customer_id = $latestAstro->staff_id;
            $customer_id = trim($customer_id, 'STF');
            $customer_id = 'STF' . str_pad($customer_id + 1, 3, "0", STR_PAD_LEFT);
        }
        return $customer_id;
    }

    //Profile Page update

    public function profile(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'mobile' => 'required',
            'gender' => 'required',
            'address' => 'required',
            'email' => 'required',
        ]);
        
        if ($request->file('profile_image') != null) {
            $var = 'upload/';
            if ($profile_image = $request->file('profile_image')) {
                $postImage = date('YmdHis') . "." . uniqid() . "." . $profile_image->getClientOriginalExtension();
                $profile_image->move($var, $postImage);
                $final_profile_image = "$var$postImage";
            } else {
                $final_profile_image = $request->profile_image;
            }
            $users = Register::where('id', $request->id)->first();
            $users->name = $request->name;
            $users->mobile = $request->mobile;
            $users->gender = $request->gender;
            $users->type = $request->type;
            $users->address = $request->address;
            $users->email = $request->email;
            $users->profile_image = $final_profile_image;
            $users->save();
          }else
        {
            $users = Register::where('id', $request->id)->first();
            $users->name = $request->name;
            $users->mobile = $request->mobile;
            $users->gender = $request->gender;
            $users->type = $request->type;
            $users->address = $request->address;
            $users->email = $request->email;
            $users->save();
        }
        return response()->json(['Success' => 200,  'data' => $users, 'message' => 'Update Successfully']);
    }
    // Profile Page Get Value

    public function get_value(Request $request)
    {
        $users = Register::where('id', $request->id)->first();
        $data=[
            'id'=>$users->id,
            'staff_id'=>$users->staff_id,
            'name'=>$users->name,
            'mobile'=>$users->mobile,
            'gender'=>$users->gender,
            'type'=>$users->type,
            'address'=>$users->address,
            'profile_image'=> $users->profile_image,
            'email'=>$users->email,
            'password'=>$users->password,
            'confirm_password'=>$users->confirm_password,
            'status'=>$users->status,
            'created_at'=>$users->created_at,
            'updated_at'=>$users->updated_at,
            ];
        return response()->json(['Success' => 200,  'data' => $data, 'message' => 'Value Get Successfully']);
    }

    //Banner 
    public function banner(Request $request)
    {
        $banner = banners::where('status', 0)->get();
        foreach ($banner as $res) {
            $data = [
                'image' => 'https://guhanautofinance.in' . '/' . $res->image,
            ];
            $final_data[] = $data;
        }

        return response()->json(['success' => 200, 'data' => $final_data, 'message' => 'Get Data Successfully']);
    }

    //Forgot OTP...
    public function forgot_otp(Request $request)
    {
        $request->validate([
            'mobileno' => 'required',

        ]);
        $mobileno = $request->mobileno;

        $check_retail = Register::where('mobile', $mobileno)->first();
        if ($check_retail != null) {
            $check_otp = Forgot_otp::where('mobile', $request->mobileno)->first();
            if ($check_otp != null) {
                $check_otp = Forgot_otp::where('mobile', $request->mobileno)->delete();

                //Random Number...
                $otp = rand(1000, 9999);

                $add_otp = new Forgot_otp();
                $add_otp->mobile = $mobileno;
                $add_otp->otp = $otp;
                $add_otp->status = 0;
                $add_otp->save();


                $username = 'npalani';
                $password = '817737';


                $msg = " " . $otp . " is your Nammapalani verification OTP. This OTP will expire in 15 mins. Do not share it with anyone.";

                // Message details
                $numbers = $mobileno;

                $url = "http://smsserver9.creativepoint.in/api.php?username=" . $username . "&password=" . $password . "&to=" . $numbers . "&from=NPALNI&message=" . urlencode($msg) . "&PEID=1501591950000041220&templateid=1507165373477164421";


                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                $response = curl_exec($ch);
                curl_close($ch);

                return response()->json(['success' => 200, 'data' => $otp, 'message' => 'Send Successfully']);
            } else {
                //Random Number...
                $otp = rand(1000, 9999);

                $add_otp = new Forgot_otp();
                $add_otp->mobile = $mobileno;
                $add_otp->otp = $otp;
                $add_otp->status = 0;
                $add_otp->save();


                $username = 'npalani';
                $password = '817737';


                $msg = " " . $otp . " is your Nammapalani verification OTP. This OTP will expire in 15 mins. Do not share it with anyone.";

                // Message details
                $numbers = $mobileno;

                $url = "http://smsserver9.creativepoint.in/api.php?username=" . $username . "&password=" . $password . "&to=" . $numbers . "&from=NPALNI&message=" . urlencode($msg) . "&PEID=1501591950000041220&templateid=1507165373477164421";


                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                $response = curl_exec($ch);
                curl_close($ch);

                return response()->json(['success' => 200, 'data' => $otp, 'message' => 'Send Successfully']);
            }
        } else {
            return response()->json(['success' => 404, 'message' => 'Mobile number does not exist']);
        }
    }

    //get_customer_details _
    public function get_customer_details(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);

        $name = $request->name;
        $address = $request->address;
        $day = $request->day;
        $phone = $request->phone;
        $loan_id = $request->loan_id;
        $vehicle_no = $request->vehicle_no;
        $status = $request->status;
        $date = date('d');
        
        $check_staff = Register::where('id',$request->id)->first();
        
        if($check_staff->type == "Area Wise")
        {
                if($date <= 03)
                {
                    if ($name == null && $address == null && $phone == null && $loan_id == null && $vehicle_no == null && $status == null) {
                        $get_customer_details = customers_details::where('staff_id', $request->id)->whereMonth('created_at', date('m') - 1)->whereYear('created_at', date('Y'))->orderBy('address', 'asc')->orderBy('account_no', 'asc')->get();
                        
                    } elseif($name != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($name) { /* That's the closure */
            
                                if ($name != null) {
                                    $query->orWhere('customer_name', 'like', "%{$name}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                            ->orderBy('account_no', 'asc')
                            ->get();
                    }elseif($address != null && $status == null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($address) { /* That's the closure */
            
                                if ($address != null) {
                                    $query->orWhere('address', 'like', "%{$address}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                            ->orderBy('account_no', 'asc')
                            ->get();
                    }elseif($phone != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($phone) { /* That's the closure */
            
                                if ($phone != null) {
                                    $query->orWhere('phone_number', 'like', "%{$phone}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                            ->orderBy('account_no', 'asc')
                            ->get();
                    }elseif($loan_id != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($loan_id) { /* That's the closure */
            
                                if ($loan_id != null) {
                                    $query->orWhere('account_no', 'like', "%{$loan_id}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->get();
                    }elseif($vehicle_no != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($vehicle_no) { /* That's the closure */
            
                                if ($vehicle_no != null) {
                                    $query->orWhere('reg_no', 'like', "%{$vehicle_no}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->get();
                    }
                    elseif($address != null && $status != null) {
                    
                       if($status == "Paid")
                       {
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($address) { /* That's the closure */
            
                                if ($address != null) {
                                    $query->orWhere('address', 'like', "%{$address}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',1)
                           ->get();
                       }else
                       {
                           $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($address) { /* That's the closure */
            
                                if ($address != null) {
                                    $query->orWhere('address', 'like', "%{$address}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',0)
                           ->get();
                       }
                    }
                    elseif($status != null) {
            
                       if($status == "Paid")
                       {
                        $get_customer_details = customers_details::where('staff_id',$request->id)
                            ->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',1)
                           ->get();
                       }else
                       {
                           $get_customer_details = customers_details::where('staff_id',$request->id)
                           ->whereMonth('created_at', date('m') - 1)
                           ->whereYear('created_at', date('Y'))
                           ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',0)
                           ->get();
                       }
                    }
                }else
                {
                    if ($name == null && $address == null && $phone == null && $loan_id == null && $vehicle_no == null && $status == null) {
                        $get_customer_details = customers_details::where('staff_id', $request->id)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->orderBy('address', 'asc')->orderBy('account_no', 'asc')->get();
                        
                    } elseif($name != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($name) { /* That's the closure */
            
                                if ($name != null) {
                                    $query->orWhere('customer_name', 'like', "%{$name}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                            ->orderBy('account_no', 'asc')
                            ->get();
                    }elseif($address != null && $status == null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($address) { /* That's the closure */
            
                                if ($address != null) {
                                    $query->orWhere('address', 'like', "%{$address}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                            ->orderBy('account_no', 'asc')
                            ->get();
                    }elseif($phone != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($phone) { /* That's the closure */
            
                                if ($phone != null) {
                                    $query->orWhere('phone_number', 'like', "%{$phone}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                            ->orderBy('account_no', 'asc')
                            ->get();
                    }elseif($loan_id != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($loan_id) { /* That's the closure */
            
                                if ($loan_id != null) {
                                    $query->orWhere('account_no', 'like', "%{$loan_id}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->get();
                    }elseif($vehicle_no != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($vehicle_no) { /* That's the closure */
            
                                if ($vehicle_no != null) {
                                    $query->orWhere('reg_no', 'like', "%{$vehicle_no}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->get();
                    }
                    elseif($address != null && $status != null) {
                    
                       if($status == "Paid")
                       {
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($address) { /* That's the closure */
            
                                if ($address != null) {
                                    $query->orWhere('address', 'like', "%{$address}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',1)
                           ->get();
                       }else
                       {
                           $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($address) { /* That's the closure */
            
                                if ($address != null) {
                                    $query->orWhere('address', 'like', "%{$address}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',0)
                           ->get();
                       }
                    }
                    elseif($status != null) {
            
                       if($status == "Paid")
                       {
                        $get_customer_details = customers_details::where('staff_id',$request->id)
                            ->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',1)
                           ->get();
                       }else
                       {
                           $get_customer_details = customers_details::where('staff_id',$request->id)
                           ->whereMonth('created_at', date('m'))
                           ->whereYear('created_at', date('Y'))
                           ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',0)
                           ->get();
                       }
                    }
                }
        }
        
        else
        {
               if($date <= 03)
               {
                   if ($name == null && $day == null && $phone == null && $loan_id == null && $vehicle_no == null && $status == null) {
                        $get_customer_details = customers_details::where('staff_id', $request->id)->whereMonth('created_at', date('m') - 1)->whereYear('created_at', date('Y'))->orderBy('day', 'asc')->orderBy('account_no', 'asc')->get();
                        
                    } elseif($name != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($name) { /* That's the closure */
            
                                if ($name != null) {
                                    $query->orWhere('customer_name', 'like', "%{$name}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('day', 'asc')
                            ->orderBy('account_no', 'asc')
                            ->get();
                    }elseif($day != null && $status == null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($day) { /* That's the closure */
            
                                if ($day != null) {
                                    $query->orWhere('day', 'like', "%{$day}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('day', 'asc')
                            ->orderBy('account_no', 'asc')
                            ->get();
                    }elseif($phone != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($phone) { /* That's the closure */
            
                                if ($phone != null) {
                                    $query->orWhere('phone_number', 'like', "%{$phone}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('day', 'asc')
                            ->orderBy('account_no', 'asc')
                            ->get();
                    }elseif($loan_id != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($loan_id) { /* That's the closure */
            
                                if ($loan_id != null) {
                                    $query->orWhere('account_no', 'like', "%{$loan_id}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('day', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->get();
                    }elseif($vehicle_no != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($vehicle_no) { /* That's the closure */
            
                                if ($vehicle_no != null) {
                                    $query->orWhere('reg_no', 'like', "%{$vehicle_no}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('day', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->get();
                    }
                    elseif($day != null && $status != null) {
                    
                       if($status == "Paid")
                       {
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($day) { /* That's the closure */
            
                                if ($day != null) {
                                    $query->orWhere('day', 'like', "%{$day}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->orderBy('day', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',1)
                           ->get();
                       }else
                       {
                           $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($day) { /* That's the closure */
            
                                if ($day != null) {
                                    $query->orWhere('day', 'like', "%{$day}%");
                                }
                            })->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('day', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',0)
                           ->get();
                       }
                    }
                    elseif($status != null) {
            
                       if($status == "Paid")
                       {
                        $get_customer_details = customers_details::where('staff_id',$request->id)
                            ->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',1)
                           ->get();
                       }else
                       {
                           $get_customer_details = customers_details::where('staff_id',$request->id)
                           ->whereMonth('created_at', date('m') - 1)
                           ->whereYear('created_at', date('Y'))
                           ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',0)
                           ->get();
                       }
                    }
               }else{
                   if ($name == null && $day == null && $phone == null && $loan_id == null && $vehicle_no == null && $status == null) {
                        $get_customer_details = customers_details::where('staff_id', $request->id)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->orderBy('day', 'asc')->orderBy('account_no', 'asc')->get();
                        
                    } elseif($name != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($name) { /* That's the closure */
            
                                if ($name != null) {
                                    $query->orWhere('customer_name', 'like', "%{$name}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('day', 'asc')
                            ->orderBy('account_no', 'asc')
                            ->get();
                    }elseif($day != null && $status == null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($day) { /* That's the closure */
            
                                if ($day != null) {
                                    $query->orWhere('day', 'like', "%{$day}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('day', 'asc')
                            ->orderBy('account_no', 'asc')
                            ->get();
                    }elseif($phone != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($phone) { /* That's the closure */
            
                                if ($phone != null) {
                                    $query->orWhere('phone_number', 'like', "%{$phone}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('day', 'asc')
                            ->orderBy('account_no', 'asc')
                            ->get();
                    }elseif($loan_id != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($loan_id) { /* That's the closure */
            
                                if ($loan_id != null) {
                                    $query->orWhere('account_no', 'like', "%{$loan_id}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('day', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->get();
                    }elseif($vehicle_no != null) {
            
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($vehicle_no) { /* That's the closure */
            
                                if ($vehicle_no != null) {
                                    $query->orWhere('reg_no', 'like', "%{$vehicle_no}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('day', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->get();
                    }
                    elseif($day != null && $status != null) {
                    
                       if($status == "Paid")
                       {
                        $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($day) { /* That's the closure */
            
                                if ($day != null) {
                                    $query->orWhere('day', 'like', "%{$day}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->orderBy('day', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',1)
                           ->get();
                       }else
                       {
                           $get_customer_details = customers_details::where('staff_id', $request->id)
                            ->where(function ($query) use ($day) { /* That's the closure */
            
                                if ($day != null) {
                                    $query->orWhere('day', 'like', "%{$day}%");
                                }
                            })->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('day', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',0)
                           ->get();
                       }
                    }
                    elseif($status != null) {
            
                       if($status == "Paid")
                       {
                        $get_customer_details = customers_details::where('staff_id',$request->id)
                            ->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',1)
                           ->get();
                       }else
                       {
                           $get_customer_details = customers_details::where('staff_id',$request->id)
                           ->whereMonth('created_at', date('m'))
                           ->whereYear('created_at', date('Y'))
                           ->orderBy('address', 'asc')
                           ->orderBy('account_no', 'asc')
                           ->where('status',0)
                           ->get();
                       }
                    }
               }
        }
         

        // $get_customer_details = customers_details::where('staff_id', $request->id)->orderBy('address', 'asc')->get();

        return response()->json(['success' => 200, 'data' => $get_customer_details, 'message' => 'Get Data Successfully']);
    }

    //get_customer_details 
    public function update_customer_details(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'connected_to' => 'required',
            'communication' => 'required',
            'followed_on' => 'required',
            'communnication_status' => 'required',
            // 'followed_up' => 'required',
        ]);

        $date = date('d');

        if ($date <= 03) {
            if ($request->communnication_status == "Visit") {
                $followed_up = $request->followed_on;

                $update_customer_details = customers_details::where('account_no', $request->id)
                    ->whereMonth('created_at', date('m') - 1)
                    ->whereYear('created_at', date('Y'))
                    ->first();
                $update_customer_details->connected_to = $request->connected_to;
                $update_customer_details->communication = $request->communication;
                $update_customer_details->followed_on = $request->followed_on;
                $update_customer_details->communnication_status = $request->communnication_status;
                $update_customer_details->disclaimer = $request->disclaimer;
                $update_customer_details->call_status = $request->call_status;
                $update_customer_details->followed_up = $followed_up;
                $update_customer_details->call_created_date = date('d-m-Y');
                $update_customer_details->call_created_time = date('h-i A');
                $update_customer_details->save();


                $history_details = new History_detail();
                $history_details->staff_id = $update_customer_details->staff_id;
                $history_details->account_no = $update_customer_details->account_no;
                $history_details->customer_id = $update_customer_details->customer_id;
                $history_details->loan_id = $update_customer_details->loan_id;
                $history_details->customer_name = $update_customer_details->customer_name;
                $history_details->address = $update_customer_details->address;
                $history_details->phone_number = $update_customer_details->phone_number;
                $history_details->connected_to = $request->connected_to;
                $history_details->communication = $request->communication;
                $history_details->followed_on = $request->followed_on;
                $history_details->communnication_status = $request->communnication_status;
                $history_details->disclaimer = $request->disclaimer;
                $history_details->call_status = $request->call_status;
                $history_details->followed_up = $followed_up;
                $history_details->call_created_date = date('d-m-Y');
                $history_details->call_created_time = date('h-i A');
                $history_details->status = 0;
                $history_details->save();

                return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
            } elseif ($request->communnication_status == "Seized") {

                $followed_up = $request->followed_on;

                $update_customer_details = customers_details::where('account_no', $request->id)
                    ->whereMonth('created_at', date('m') - 1)
                    ->whereYear('created_at', date('Y'))
                    ->first();

                $update_customer_details->connected_to = $request->connected_to;
                $update_customer_details->communication = $request->communication;
                $update_customer_details->followed_on = $request->followed_on;
                $update_customer_details->communnication_status = $request->communnication_status;
                $update_customer_details->disclaimer = $request->disclaimer;
                $update_customer_details->call_status = $request->call_status;
                $update_customer_details->followed_up = $followed_up;
                $update_customer_details->call_created_date = date('d-m-Y');
                $update_customer_details->call_created_time = date('h-i A');
                $update_customer_details->status = 2;
                $update_customer_details->save();


                //  $check_history_details = History_detail::where('account_no', $request->id)
                //     ->whereMonth('created_at', date('m'))
                //     ->whereYear('created_at', date('Y'))
                //     ->orderBy('id', 'desc')
                //     ->first();


                $history_details = new History_detail();
                $history_details->staff_id = $update_customer_details->staff_id;
                $history_details->account_no = $update_customer_details->account_no;
                $history_details->customer_id = $update_customer_details->customer_id;
                $history_details->loan_id = $update_customer_details->loan_id;
                $history_details->customer_name = $update_customer_details->customer_name;
                $history_details->address = $update_customer_details->address;
                $history_details->phone_number = $update_customer_details->phone_number;
                $history_details->connected_to = $request->connected_to;
                $history_details->communication = $request->communication;
                $history_details->followed_on = $request->followed_on;
                $history_details->communnication_status = $request->communnication_status;
                $history_details->disclaimer = $request->disclaimer;
                $history_details->call_status = $request->call_status;
                $history_details->followed_up = $followed_up;
                $history_details->call_created_date = date('d-m-Y');
                $history_details->call_created_time = date('h-i A');
                $history_details->status = 2;
                $history_details->save();


                return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
            } elseif ($request->communnication_status == "Not Seized") {

                $followed_up = $request->followed_on;

                $history_details = History_detail::where('account_no', $request->id)
                    ->whereMonth('created_at', date('m') - 1)
                    ->whereYear('created_at', date('Y'))
                    ->orderBy('id', 'desc')
                    ->first();


                if ($history_details->communnication_status == "Seized") {

                    $history_details = History_detail::where('account_no', $request->id)
                        ->where('communnication_status', 'Seized')
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->orderBy('id', 'desc')
                        ->delete();


                    $get_history_details = History_detail::where('account_no', $request->id)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->orderBy('id', 'desc')
                        ->first();


                    if ($get_history_details != null) {
                        $update_customer_details = customers_details::where('account_no', $request->id)
                            ->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->first();

                        $update_customer_details->followed_on = $request->followed_on;
                        $update_customer_details->communnication_status = $get_history_details->communnication_status;
                        $update_customer_details->call_created_date = date('d-m-Y');
                        $update_customer_details->call_created_time = date('h-i A');
                        $update_customer_details->status = 0;
                        $update_customer_details->save();

                        return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
                    } else {
                        $update_customer_details = customers_details::where('account_no', $request->id)
                            ->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->first();

                        $update_customer_details->communnication_status = null;
                        $update_customer_details->call_created_date = date('d-m-Y');
                        $update_customer_details->call_created_time = date('h-i A');
                        $update_customer_details->status = 0;
                        $update_customer_details->save();

                        return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
                    }
                }
            }  elseif ($request->communnication_status == "Delete Entry") {

                $followed_up = $request->followed_on;

                    $get_history_details = History_detail::where('account_no', $request->id)
                        ->whereMonth('created_at', date('m') - 1)
                        ->whereYear('created_at', date('Y'))
                        ->orderBy('id', 'desc')
                        ->first();

                    if ($get_history_details != null) {
                        $update_customer_details = customers_details::where('id', $get_history_details->id)
                            ->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->delete();

                        return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
                    } else {
                        $update_customer_details = customers_details::where('account_no', $request->id)
                            ->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->first();

                        $update_customer_details->communnication_status = null;
                        $update_customer_details->status = 0;
                        $update_customer_details->save();

                        return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
                    }
                
            } elseif ($request->communnication_status == "Collection") {
                $followed_up = $request->followed_up;

                $update_customer_details = customers_details::where('account_no', $request->id)
                    ->whereMonth('created_at', date('m') - 1)
                    ->whereYear('created_at', date('Y'))
                    ->first();
                $update_customer_details->connected_to = $request->connected_to;
                $update_customer_details->communication = $request->communication;
                $update_customer_details->followed_on = $request->followed_on;
                $update_customer_details->communnication_status = "Connected";
                $update_customer_details->collection_status = $request->communnication_status;
                $update_customer_details->disclaimer = $request->disclaimer;
                $update_customer_details->call_status = $request->call_status;
                $update_customer_details->followed_up = $followed_up;
                $update_customer_details->call_created_date = date('d-m-Y');
                $update_customer_details->call_created_time = date('h-i A');
                $update_customer_details->save();

                $update_history_details = History_detail::where('account_no', $request->id)
                    ->where('collection_status','Collection')
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->first();

                if($update_history_details != null)
                {
                    $update_history_details = History_detail::where('account_no', $request->id)
                    ->where('collection_status','Collection')
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->first();
                    $update_history_details->staff_id = $update_customer_details->staff_id;
                    $update_history_details->account_no = $update_customer_details->account_no;
                    $update_history_details->customer_id = $update_customer_details->customer_id;
                    $update_history_details->loan_id = $update_customer_details->loan_id;
                    $update_history_details->customer_name = $update_customer_details->customer_name;
                    $update_history_details->address = $update_customer_details->address;
                    $update_history_details->phone_number = $update_customer_details->phone_number;
                    $update_history_details->connected_to = $request->connected_to;
                    $update_history_details->communication = $request->communication;
                    $update_history_details->followed_on = $request->followed_on;
                    $update_history_details->communnication_status = "Connected";
                    $update_history_details->collection_status = $request->communnication_status;
                    $update_history_details->disclaimer = $request->disclaimer;
                    $update_history_details->call_status = $request->call_status;
                    $update_history_details->followed_up = $followed_up;
                    $update_history_details->call_created_date = date('d-m-Y');
                    $update_history_details->call_created_time = date('h-i A');
                    $update_history_details->status = 0;
                    $update_history_details->save();
                }    
                else{
                    $history_details = new History_detail();
                    $history_details->staff_id = $update_customer_details->staff_id;
                    $history_details->account_no = $update_customer_details->account_no;
                    $history_details->customer_id = $update_customer_details->customer_id;
                    $history_details->loan_id = $update_customer_details->loan_id;
                    $history_details->customer_name = $update_customer_details->customer_name;
                    $history_details->address = $update_customer_details->address;
                    $history_details->phone_number = $update_customer_details->phone_number;
                    $history_details->connected_to = $request->connected_to;
                    $history_details->communication = $request->communication;
                    $history_details->followed_on = $request->followed_on;
                    $history_details->communnication_status = "Connected";
                    $history_details->collection_status = $request->communnication_status;
                    $history_details->disclaimer = $request->disclaimer;
                    $history_details->call_status = $request->call_status;
                    $history_details->followed_up = $followed_up;
                    $history_details->call_created_date = date('d-m-Y');
                    $history_details->call_created_time = date('h-i A');
                    $history_details->status = 0;
                    $history_details->save();
                }
                return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
            } else {
                $followed_up = $request->followed_up;

                $update_customer_details = customers_details::where('account_no', $request->id)
                    ->whereMonth('created_at', date('m') - 1)
                    ->whereYear('created_at', date('Y'))
                    ->first();
                $update_customer_details->connected_to = $request->connected_to;
                $update_customer_details->communication = $request->communication;
                $update_customer_details->followed_on = $request->followed_on;
                $update_customer_details->communnication_status = $request->communnication_status;
                $update_customer_details->disclaimer = $request->disclaimer;
                $update_customer_details->call_status = $request->call_status;
                $update_customer_details->followed_up = $followed_up;
                $update_customer_details->call_created_date = date('d-m-Y');
                $update_customer_details->call_created_time = date('h-i A');
                $update_customer_details->save();


                $history_details = new History_detail();
                $history_details->staff_id = $update_customer_details->staff_id;
                $history_details->account_no = $update_customer_details->account_no;
                $history_details->customer_id = $update_customer_details->customer_id;
                $history_details->loan_id = $update_customer_details->loan_id;
                $history_details->customer_name = $update_customer_details->customer_name;
                $history_details->address = $update_customer_details->address;
                $history_details->phone_number = $update_customer_details->phone_number;
                $history_details->connected_to = $request->connected_to;
                $history_details->communication = $request->communication;
                $history_details->followed_on = $request->followed_on;
                $history_details->communnication_status = $request->communnication_status;
                $history_details->disclaimer = $request->disclaimer;
                $history_details->call_status = $request->call_status;
                $history_details->followed_up = $followed_up;
                $history_details->call_created_date = date('d-m-Y');
                $history_details->call_created_time = date('h-i A');
                $history_details->status = 0;
                $history_details->save();

                return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
            }
        } else {
            if ($request->communnication_status == "Visit") {
                $followed_up = $request->followed_on;

                $update_customer_details = customers_details::where('account_no', $request->id)
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->first();
                $update_customer_details->connected_to = $request->connected_to;
                $update_customer_details->communication = $request->communication;
                $update_customer_details->followed_on = $request->followed_on;
                $update_customer_details->communnication_status = $request->communnication_status;
                $update_customer_details->disclaimer = $request->disclaimer;
                $update_customer_details->call_status = $request->call_status;
                $update_customer_details->followed_up = $followed_up;
                $update_customer_details->call_created_date = date('d-m-Y');
                $update_customer_details->call_created_time = date('h-i A');
                $update_customer_details->save();


                $history_details = new History_detail();
                $history_details->staff_id = $update_customer_details->staff_id;
                $history_details->account_no = $update_customer_details->account_no;
                $history_details->customer_id = $update_customer_details->customer_id;
                $history_details->loan_id = $update_customer_details->loan_id;
                $history_details->customer_name = $update_customer_details->customer_name;
                $history_details->address = $update_customer_details->address;
                $history_details->phone_number = $update_customer_details->phone_number;
                $history_details->connected_to = $request->connected_to;
                $history_details->communication = $request->communication;
                $history_details->followed_on = $request->followed_on;
                $history_details->communnication_status = $request->communnication_status;
                $history_details->disclaimer = $request->disclaimer;
                $history_details->call_status = $request->call_status;
                $history_details->followed_up = $followed_up;
                $history_details->call_created_date = date('d-m-Y');
                $history_details->call_created_time = date('h-i A');
                $history_details->status = 0;
                $history_details->save();

                return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
            } elseif ($request->communnication_status == "Seized") {

                $followed_up = $request->followed_on;

                $update_customer_details = customers_details::where('account_no', $request->id)
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->first();

                $update_customer_details->connected_to = $request->connected_to;
                $update_customer_details->communication = $request->communication;
                $update_customer_details->followed_on = $request->followed_on;
                $update_customer_details->communnication_status = $request->communnication_status;
                $update_customer_details->disclaimer = $request->disclaimer;
                $update_customer_details->call_status = $request->call_status;
                $update_customer_details->followed_up = $followed_up;
                $update_customer_details->call_created_date = date('d-m-Y');
                $update_customer_details->call_created_time = date('h-i A');
                $update_customer_details->status = 2;
                $update_customer_details->save();


                //  $check_history_details = History_detail::where('account_no', $request->id)
                //     ->whereMonth('created_at', date('m'))
                //     ->whereYear('created_at', date('Y'))
                //     ->orderBy('id', 'desc')
                //     ->first();


                $history_details = new History_detail();
                $history_details->staff_id = $update_customer_details->staff_id;
                $history_details->account_no = $update_customer_details->account_no;
                $history_details->customer_id = $update_customer_details->customer_id;
                $history_details->loan_id = $update_customer_details->loan_id;
                $history_details->customer_name = $update_customer_details->customer_name;
                $history_details->address = $update_customer_details->address;
                $history_details->phone_number = $update_customer_details->phone_number;
                $history_details->connected_to = $request->connected_to;
                $history_details->communication = $request->communication;
                $history_details->followed_on = $request->followed_on;
                $history_details->communnication_status = $request->communnication_status;
                $history_details->disclaimer = $request->disclaimer;
                $history_details->call_status = $request->call_status;
                $history_details->followed_up = $followed_up;
                $history_details->call_created_date = date('d-m-Y');
                $history_details->call_created_time = date('h-i A');
                $history_details->status = 2;
                $history_details->save();


                return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
            } elseif ($request->communnication_status == "Not Seized") {

                $followed_up = $request->followed_on;

                $history_details = History_detail::where('account_no', $request->id)
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->orderBy('id', 'desc')
                    ->first();


                if ($history_details->communnication_status == "Seized") {

                    $history_details = History_detail::where('account_no', $request->id)
                        ->where('communnication_status', 'Seized')
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->orderBy('id', 'desc')
                        ->delete();


                    $get_history_details = History_detail::where('account_no', $request->id)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->orderBy('id', 'desc')
                        ->first();


                    if ($get_history_details != null) {
                        $update_customer_details = customers_details::where('account_no', $request->id)
                            ->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->first();

                        $update_customer_details->followed_on = $request->followed_on;
                        $update_customer_details->communnication_status = $get_history_details->communnication_status;
                        $update_customer_details->call_created_date = date('d-m-Y');
                        $update_customer_details->call_created_time = date('h-i A');
                        $update_customer_details->status = 0;
                        $update_customer_details->save();

                        return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
                    } else {
                        $update_customer_details = customers_details::where('account_no', $request->id)
                            ->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->first();

                        $update_customer_details->communnication_status = null;
                        $update_customer_details->status = 0;
                        $update_customer_details->save();

                        return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
                    }
                }
            } elseif ($request->communnication_status == "Delete Entry") {
               
                $followed_up = $request->followed_on;

                    $get_history_details = History_detail::where('account_no', $request->id)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->orderBy('id', 'desc')
                        ->first();

                    if ($get_history_details != null) {
                       
                        $update_customer_details = History_detail::where('id', $get_history_details->id)
                            ->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->delete();

                         $another_history_details = History_detail::where('account_no', $request->id)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->orderBy('id', 'desc')
                        ->first();

                        if($another_history_details != null)
                        {
                             $update_customer_details = customers_details::where('account_no', $request->id)
                            ->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->first();
                        }else{
                             $update_customer_details = customers_details::where('account_no', $request->id)
                            ->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->first();

                        $update_customer_details->followed_on = null;
                        $update_customer_details->disclaimer = null;
                        $update_customer_details->followed_up = null;
                        $update_customer_details->call_created_date = null;
                        $update_customer_details->call_created_time = null;
                        $update_customer_details->communnication_status = null;
                        $update_customer_details->connected_to = null;
                        $update_customer_details->communication = null;
                        $update_customer_details->status = 0;
                        $update_customer_details->save();
                        }
                       
                        return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
                    } else {
                       
                        $update_customer_details = customers_details::where('account_no', $request->id)
                            ->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))
                            ->first();

                        $update_customer_details->followed_on = null;
                        $update_customer_details->disclaimer = null;
                        $update_customer_details->followed_up = null;
                        $update_customer_details->call_created_date = null;
                        $update_customer_details->call_created_time = null;
                        $update_customer_details->communnication_status = null;
                        $update_customer_details->connected_to = null;
                        $update_customer_details->communication = null;
                        $update_customer_details->status = 0;
                        $update_customer_details->save();

                        return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
                    }
                
            } elseif ($request->communnication_status == "Collection") {
                $followed_up = $request->followed_up;

                $update_customer_details = customers_details::where('account_no', $request->id)
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->first();
                $update_customer_details->connected_to = $request->connected_to;
                $update_customer_details->communication = $request->communication;
                $update_customer_details->followed_on = $request->followed_on;
                $update_customer_details->communnication_status = "Connected";
                $update_customer_details->collection_status = $request->communnication_status;
                $update_customer_details->disclaimer = $request->disclaimer;
                $update_customer_details->call_status = $request->call_status;
                $update_customer_details->followed_up = $followed_up;
                $update_customer_details->call_created_date = date('d-m-Y');
                $update_customer_details->call_created_time = date('h-i A');
                $update_customer_details->save();

                 $update_history_details = History_detail::where('account_no', $request->id)
                    ->where('collection_status','Collection')
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->first();
                if($update_history_details != null)
                {
                     $update_history_details = History_detail::where('account_no', $request->id)
                    ->where('collection_status','Collection')
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->first();
                    $update_history_details->staff_id = $update_customer_details->staff_id;
                    $update_history_details->account_no = $update_customer_details->account_no;
                    $update_history_details->customer_id = $update_customer_details->customer_id;
                    $update_history_details->loan_id = $update_customer_details->loan_id;
                    $update_history_details->customer_name = $update_customer_details->customer_name;
                    $update_history_details->address = $update_customer_details->address;
                    $update_history_details->phone_number = $update_customer_details->phone_number;
                    $update_history_details->connected_to = $request->connected_to;
                    $update_history_details->communication = $request->communication;
                    $update_history_details->followed_on = $request->followed_on;
                    $update_history_details->communnication_status = "Connected";
                    $update_history_details->collection_status = $request->communnication_status;
                    $update_history_details->disclaimer = $request->disclaimer;
                    $update_history_details->call_status = $request->call_status;
                    $update_history_details->followed_up = $followed_up;
                    $update_history_details->call_created_date = date('d-m-Y');
                    $update_history_details->call_created_time = date('h-i A');
                    $update_history_details->status = 0;
                    $update_history_details->save();
                } 
                else{
                    $history_details = new History_detail();
                    $history_details->staff_id = $update_customer_details->staff_id;
                    $history_details->account_no = $update_customer_details->account_no;
                    $history_details->customer_id = $update_customer_details->customer_id;
                    $history_details->loan_id = $update_customer_details->loan_id;
                    $history_details->customer_name = $update_customer_details->customer_name;
                    $history_details->address = $update_customer_details->address;
                    $history_details->phone_number = $update_customer_details->phone_number;
                    $history_details->connected_to = $request->connected_to;
                    $history_details->communication = $request->communication;
                    $history_details->followed_on = $request->followed_on;
                    $history_details->communnication_status = "Connected";
                    $history_details->collection_status = $request->communnication_status;
                    $history_details->disclaimer = $request->disclaimer;
                    $history_details->call_status = $request->call_status;
                    $history_details->followed_up = $followed_up;
                    $history_details->call_created_date = date('d-m-Y');
                    $history_details->call_created_time = date('h-i A');
                    $history_details->status = 0;
                    $history_details->save();
                }

                return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
            } else {
                $followed_up = $request->followed_up;

                $update_customer_details = customers_details::where('account_no', $request->id)
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->first();
                $update_customer_details->connected_to = $request->connected_to;
                $update_customer_details->communication = $request->communication;
                $update_customer_details->followed_on = $request->followed_on;
                $update_customer_details->communnication_status = $request->communnication_status;
                $update_customer_details->disclaimer = $request->disclaimer;
                $update_customer_details->call_status = $request->call_status;
                $update_customer_details->followed_up = $followed_up;
                $update_customer_details->call_created_date = date('d-m-Y');
                $update_customer_details->call_created_time = date('h-i A');
                $update_customer_details->save();


                $history_details = new History_detail();
                $history_details->staff_id = $update_customer_details->staff_id;
                $history_details->account_no = $update_customer_details->account_no;
                $history_details->customer_id = $update_customer_details->customer_id;
                $history_details->loan_id = $update_customer_details->loan_id;
                $history_details->customer_name = $update_customer_details->customer_name;
                $history_details->address = $update_customer_details->address;
                $history_details->phone_number = $update_customer_details->phone_number;
                $history_details->connected_to = $request->connected_to;
                $history_details->communication = $request->communication;
                $history_details->followed_on = $request->followed_on;
                $history_details->communnication_status = $request->communnication_status;
                $history_details->disclaimer = $request->disclaimer;
                $history_details->call_status = $request->call_status;
                $history_details->followed_up = $followed_up;
                $history_details->call_created_date = date('d-m-Y');
                $history_details->call_created_time = date('h-i A');
                $history_details->status = 0;
                $history_details->save();

                return response()->json(['success' => 200, 'data' => $update_customer_details, 'message' => 'Get Data Successfully']);
            }
        }
    }

    //Particular Customer Details
    public function get_particular_customer_details(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
        
        $date = date('d');
        
        if ($date <= 03) {

            $get_details = customers_details::where('account_no', $request->id)
            ->whereMonth('created_at', date('m') - 1)
            ->whereYear('created_at', date('Y'))
            ->first();
            
        } else {
            $get_details = customers_details::where('account_no', $request->id)
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->first();
        }

        return response()->json(['Success' => 200,  'data' => $get_details, 'message' => 'Get Data Successfully']);
    }

    //Customer Change Password
    public function customer_password_change(Request $request)
    {
        $request->validate([
            'mobileno' => 'required',
            'password' => 'required',
        ]);
        $mobileno = $request->mobileno;
        $password = $request->password;
        $check_retail = Register::where('mobile', $mobileno)->first();
        if ($check_retail != null) {
            $check_retail = Register::where('mobile', $mobileno)->first();
            $check_retail->password = $password;
            $check_retail->save();
            return response()->json(['success' => 200, 'message' => 'Password changed Successfully']);
        } else {
            return response()->json(['success' => 200, 'message' => 'Mobile number does not exist']);
        }
    }

    //Customer Connected List...
    public function customer_connected_list(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);

        $customer_connected_list = customers_details::where('staff_id', $request->id)->where('communnication_status', 'Connected')->get();
        return response()->json(['success' => 200, 'data' => $customer_connected_list, 'message' => 'Connected List Successfully']);
    }

    //Customer Non-Connected List...
    public function customer_non_connected_list(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);

        $customer_non_connected_list = customers_details::where('staff_id', $request->id)->where('communnication_status', 'Not Connected')->get();
        return response()->json(['success' => 200, 'data' => $customer_non_connected_list, 'message' => 'Not Connected List Successfully']);
    }

    //Today History...
    public function today_history(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
        $customer_non_connected_list = History_detail::where('staff_id', $request->id)->where('call_created_date', date('d-m-Y'))->where('status', 0)->get();
        return response()->json(['success' => 200, 'data' => $customer_non_connected_list, 'message' => 'Today History List Successfully']);
    }

    //Customer History...
    public function particular_customer_history(Request $request)
    {
        $request->validate([
            'loan_id' => 'required',
        ]);

        if($request->month != null)
        {
            $month = $request->month;
            $year = $request->year;

            

            $date = date('d');
            
            if($date <= 03)
            {
                $previous_customer_non_connected_list = History_detail::where('account_no', $request->loan_id)->whereMonth('created_at', $month - 1)->whereYear('created_at', $year)->get();

                $this_customer_non_connected_list = History_detail::where('account_no', $request->loan_id)->whereMonth('created_at', $month)->whereYear('created_at', $year)->get();

                $previousdatalist = new Collection($previous_customer_non_connected_list);
                $currentmonthdatalist = new Collection($this_customer_non_connected_list);

                $customer_non_connected_list = $previousdatalist->merge($currentmonthdatalist)->all();
                
            }else
            {
                $customer_non_connected_list = History_detail::where('account_no', $request->loan_id)->whereMonth('created_at', $month)->whereYear('created_at', $year)->get();
            }
        }else
        {
            $date = date('d');
            
            if($date <= 03)
            {
                $previous_customer_non_connected_list = History_detail::where('account_no', $request->loan_id)->whereMonth('created_at', date('m') - 1)->whereYear('created_at', date('Y'))->get();

                $this_customer_non_connected_list = History_detail::where('account_no', $request->loan_id)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->get();

                $previousdatalist = new Collection($previous_customer_non_connected_list);
                $currentmonthdatalist = new Collection($this_customer_non_connected_list);

                $customer_non_connected_list = $previousdatalist->merge($currentmonthdatalist)->all();
            }else
            {
                $customer_non_connected_list = History_detail::where('account_no', $request->loan_id)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->get();
            }
        }
        return response()->json(['success' => 200, 'data' => $customer_non_connected_list, 'message' => 'Today History List Successfully']);
    }
    
     //followed_by_details...
    public function followed_by_details(Request $request)
    {
        $request->validate([
            'date' => 'required',
            'id' => 'required',
        ]);
       
           $area = $request->area;
           $status = $request->status;
           $day = $request->day;
           $date = date('d');

           
           
           $check_staff = Register::where('id',$request->id)->first();
           
        if ($date <= 03) {
            
            if ($check_staff->type == "Area Wise" || $check_staff->type == null) {

                $customer_details = customers_details::where('staff_id', $request->id)->whereMonth('created_at', date('m') - 1)->whereYear('created_at', date('Y'))->orderBy('address', 'asc')->orderBy('account_no', 'asc')->where('status', 0)->get();


                foreach ($customer_details as $res) {
                    $followed_by_details = History_detail::where('account_no', $res->account_no)->whereMonth('created_at', date('m') - 1)->whereYear('created_at', date('Y'))->first();

                    if ($followed_by_details != null) {

                        unset($res);
                        $jsonString = '[]';


                        $final_array[] = json_decode($jsonString);
                    } else {

                        $final_array[] = $res;
                    }
                }


                $final_array = array_filter($final_array, function ($element) {
                    return !empty($element);
                });


                $final_array = array_values($final_array);

                $previousdate = "31";
                $previousmonth = date('m') - 1;
                $previousyear = date('Y');

                if ($previousmonth == 1 || $previousmonth == 2 || $previousmonth == 3  || $previousmonth == 4 || $previousmonth == 5 || $previousmonth == 6 || $previousmonth == 7 || $previousmonth == 8 || $previousmonth == 9) {
                    $finalpreviousmonth = '0' . $previousmonth;
                } else {
                    $finalpreviousmonth = $previousmonth;
                }


                $get_previous_date = $previousdate . '-' . $finalpreviousmonth . '-' . $previousyear;

                //Another checking datas ...

                $previous_date_wise_details = History_detail::where('staff_id', $request->id)
                    ->where('followed_up', '<=', $get_previous_date )
                    ->whereIn('communnication_status',  ['Connected', 'Visit'])
                    ->where('address', 'like', '%' . $area . '%')
                    ->whereMonth('created_at', date('m') - 1)
                    ->whereYear('created_at', date('Y'))
                    ->orderBy('account_no', 'asc')
                    ->where('status', 0)
                    ->pluck('account_no');

                $previous_members = $previous_date_wise_details->toArray();

                $previous_unique = array_unique($previous_members);

                $previous_response = collect($previous_unique);

                $previous_response_members_date_wise = $previous_response->values()->all();
 
 

            
                $get_date_wise_details = History_detail::where('staff_id', $request->id)
                    ->where('followed_up', '<=', $request->date)
                    ->whereIn('communnication_status',  ['Connected', 'Visit'])
                    ->where('address', 'like', '%' . $area . '%')
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->orderBy('account_no', 'asc')
                    ->where('status', 0)
                    ->pluck('account_no');

                $members = $get_date_wise_details->toArray();

                $unique = array_unique($members);

                $response = collect($unique);

                $response_members_date_wise = $response->values()->all();

               

                $previousdatalist = new Collection($previous_response_members_date_wise);
                $currentmonthdatalist = new Collection($response_members_date_wise);

                $finaldatafollowedlist = $previousdatalist->merge($currentmonthdatalist)->all();


                if ($finaldatafollowedlist != null) {
                   

                    foreach ($finaldatafollowedlist as $account_no) {
                        $final_not_connected = History_detail::where('account_no', $account_no)->latest('id')->first();
                       
                        $date = date_create($final_not_connected->followed_up);
                        $followed_date = date_format($date, "d");

                        $date1 = date_create($request->date);
                        $checked_date = date_format($date1, "d");

                     
                        if($followed_date == "01" && date('d') == "01" || $followed_date <= "02" && date('d') == "02"  || $followed_date <= "03" && date('d') == "03")
                        {
                            $merge_data = $final_not_connected;
                        }
                        elseif($followed_date == "01" && date('d') != "01"  || $followed_date == "02" && date('d') != "02"  || $followed_date == "03" && date('d') != "03" || $final_not_connected->communnication_status == "Seized" )
                        {
                            $merge_data = [];
                        }
                        elseif(date('d') == "01" && $followed_date > $checked_date || date('d') == "02" && $followed_date > $checked_date || date('d') == "03" && $followed_date > $checked_date) {
                            $merge_data = $final_not_connected;
                        }elseif(date('d') != "01" && $followed_date > $checked_date || date('d') != "02" && $followed_date > $checked_date || date('d') != "03" && $followed_date > $checked_date || $final_not_connected->communnication_status == "Seized") {
                            $merge_data = [];
                        } else {
                            $merge_data = $final_not_connected;
                        }
                        $date_wise_details[] = $merge_data;
                    }
                } else {
                    $date_wise_details = [];
                }

                $date_wise_details = array_filter($date_wise_details, function ($element) {
                    return !empty($element);
                });

                $date_wise_details =  array_values($date_wise_details);


                $not_connected = History_detail::where('staff_id', $request->id)
                    ->where('communnication_status', 'Not Connected')
                    ->whereMonth('created_at', date('m') - 1)
                    ->whereYear('created_at', date('Y'))
                    ->orderBy('address', 'asc')
                    ->orderBy('account_no', 'asc')
                    ->where('status', 0)
                    ->pluck('account_no');

                $members = $not_connected->toArray();

                $unique = array_unique($members);

                $response = collect($unique);

                $response_members = $response->values()->all();


                if ($response_members != null) {
                    foreach ($response_members as $result) {
                        $final_not_connected = History_detail::where('account_no', $result)->latest('id')->first();
                        if ($final_not_connected->communnication_status == "Connected" || $final_not_connected->communnication_status == "Seized") {
                            unset($final_not_connected);
                            $merge_data = [];
                            $final_response[] = $merge_data;
                        } else {
                            $final_response[] = $final_not_connected;
                        }
                    }
                } else {
                    $final_response = [];
                }



                $collection1 = new Collection($final_array);
                $collection2 = new Collection($final_response);

                $mergedCollection = $collection1->merge($collection2);


                $collection3 = new Collection($mergedCollection);
                $collection4 = new Collection($date_wise_details);

                $get_final_collections = $collection3->merge($collection4);


                foreach ($get_final_collections as $res) {
                    if ($res != []) {

                       $check_date =  date('d') + 1;
                       $final_check_date = '0' . $check_date;
                       $checked_month = date('m');
                       $checked_year = date('Y');

                       $final_outcome = $final_check_date . '-' . $checked_month . '-' . $checked_year;

                        if($res->followed_up == date('d-m-Y') && $res->followed_up == date('d-m-Y'))
                        {
                          $final_collections[] = $res;
                        }
                        elseif($res->followed_up == $final_outcome && $res->followed_up != date('d-m-Y'))
                        {
                          $final_collections[] = [];
                        }
                        else
                        {
                          $final_collections[] = $res;
                        }
                    }
                }


                $final_collections = array_filter($final_collections, function ($element) {
                    return !empty($element);
                });

                $final_collections =  array_values($final_collections);

                foreach ($final_collections as $res_final) {
                    $merge_data = $res_final->account_no;

                    $final_array_response[] = $merge_data;
                }


                $unique = array_unique($final_array_response);

                $response = collect($unique);

                $response_members_date_wise = $response->values()->all();



                foreach ($response_members_date_wise as $res) {


                    // $customer = customers_details::where('account_no',$res)->first();

                    // $res = History_detail::where('account_no',$res)->latest()->first();


                    $customer = customers_details::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m') - 1)
                        ->whereYear('created_at', date('Y'))->first();

                    $res_details = History_detail::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m') - 1)
                        ->whereYear('created_at', date('Y'))->latest()->first();

                        $this_res_details = History_detail::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m') - 1)
                        ->whereYear('created_at', date('Y'))->latest()->first();


                    if ($res_details != null && $this_res_details == null) {
                        $res = History_detail::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))->latest()->first();
                    } elseif($res_details == null && $this_res_details != null) {
                        $res = History_detail::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))->latest()->first();
                    }
                    else {
                        $res = customers_details::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))->first();
                    }

                    //Final list status conditions ...
                    if ($res->communnication_status == "Connected" && $res->collection_status == null && $res->followed_up ==  $request->date) {
                         $final_status = "Today Commit";
                    } elseif($res->communnication_status == "Connected" && $res->collection_status == "Collection" && $res->followed_up ==  $request->date) 
                    {
                        $final_status = "Today Collection";
                    } elseif ($res->communnication_status == "Connected" && $res->call_created_date < $request->date) {
                        $final_status = "Not Followed";
                    } elseif ($res->communnication_status == "Connected" && $res->call_created_date <= $get_previous_date) {
                        $final_status = "Not Followed";
                    }
                    elseif ($res->communnication_status == null) {
                        $final_status = "Pending";
                    } else {
                        $final_status = $res->communnication_status;
                    }


                    $data = [
                        'id' => $customer->id,
                        'reg_no' => $customer->reg_no,
                        'account_no' => $customer->account_no,
                        'staff_id' => $customer->staff_id,
                        'customer_id' => $customer->customer_id,
                        'loan_id' => $customer->loan_id,
                        'customer_name' => $customer->customer_name,
                        'address' => $customer->address,
                        'phone_number' => $customer->phone_number,
                        'connected_to' => $customer->connected_to,
                        'communication' => $customer->communication,
                        'vehicle_type' => $customer->vehicle_type,
                        'followed_on' => $res->followed_on,
                        'communnication_status' => $res->communnication_status,
                        'disclaimer' => $res->disclaimer,
                        'call_status' => $res->call_status,
                        'followed_up' => $res->followed_up,
                        'call_created_date' => $res->call_created_date,
                        'call_created_time' => $res->call_created_time,
                        'status' => $final_status,
                        'created_at' => $res->created_at,
                        'updated_at' => $res->updated_at,
                    ];

                    $final_data[] = $data;
                }


                if ($final_data == []) {
                    $final_response  = [];
                } else {

                    $collection = collect($final_data);

                    $final_response = $collection->sortBy([
                        ['address', 'asc'],
                        ['account_no', 'asc'],
                    ])->values()->all();
                }
            } else {
                $current_date = date('d');
                $current_month = date('m') - 1;
                $current_year = date('Y');


                if ($current_date == "10") {
                    $final_date = $current_date;
                } else {
                    $final_date = ltrim($current_date, "0");
                }


                $customer_details = customers_details::where('staff_id', $request->id)->orderBy('day', 'asc')->orderBy('customer_id', 'asc')->orderBy('account_no', 'asc')->whereMonth('created_at', $current_month)->whereYear('created_at', $current_year)
                    ->where('status', 0)->get();




                if ($customer_details == []) {
                    $final_array = [];
                } else {
                    foreach ($customer_details as $res) {
                        $followed_by_details = History_detail::where('account_no', $res->account_no)->first();

                        if ($followed_by_details != null) {
                            unset($res);
                            $jsonString = '[]';


                            $final_array[] = json_decode($jsonString);
                        } else {
                            $final_array[] = $res;
                        }
                    }


                    $final_array = array_filter($final_array, function ($element) {
                        return !empty($element);
                    });


                    $final_array = array_values($final_array);
                }



                $date_wise_details = History_detail::where('staff_id', $request->id)->where('followed_up', $request->date)->orderBy('loan_id', 'asc')->where('status', 0)->get();

                $not_connected = History_detail::where('staff_id', $request->id)
                    ->where('communnication_status', 'Not Connected')
                    ->whereMonth('created_at', date('m') - 1)
                    ->whereYear('created_at', date('Y'))
                    ->orderBy('address', 'asc')
                    ->where('status', 0)
                    ->pluck('account_no');


                $members = $not_connected->toArray();

                $unique = array_unique($members);

                $response = collect($unique);

                $response_members = $response->values()->all();



                if ($response_members != null) {
                    foreach ($response_members as $result) {
                        $final_not_connected = History_detail::where('account_no', $result)->first();
                        $final_response[] = $final_not_connected;
                    }
                } else {
                    $final_response = [];
                }


                $collection1 = new Collection($final_array);
                $collection2 = new Collection($final_response);

                $mergedCollection = $collection1->merge($collection2);


                $collection3 = new Collection($mergedCollection);
                $collection4 = new Collection($date_wise_details);

                $final_collections = $collection3->merge($collection4);




                foreach ($final_collections as $res) {
                    $customer = customers_details::where('account_no', $res->account_no)->whereMonth('created_at', date('m') - 1)
                        ->whereYear('created_at', date('Y'))->first();


                    //Final list status conditions ...
                    if ($res->communnication_status == "Connected" && $res->collection_status == null && $res->followed_up ==  $request->date) {
                         $final_status = "Today Commit";
                    } elseif($res->communnication_status == "Connected" && $res->collection_status == "Collection" && $res->followed_up ==  $request->date) 
                    {
                        $final_status = "Today Collection";
                    } elseif ($res->communnication_status == "Connected" && $res->call_created_date < $request->date) {
                        $final_status = "Not Followed";
                    } elseif ($res->communnication_status == null) {
                        $final_status = "Pending";
                    } else {
                        $final_status = $res->communnication_status;
                    }


                    $data = [
                        'id' => $res->id,
                        'reg_no' => $customer->reg_no,
                        'account_no' => $customer->account_no,
                        'staff_id' => $customer->staff_id,
                        'day' => $customer->day,
                        'customer_id' => $customer->customer_id,
                        'loan_id' => $customer->loan_id,
                        'customer_name' => $customer->customer_name,
                        'address' => $customer->address,
                        'phone_number' => $customer->phone_number,
                        'vehicle_type' => $customer->vehicle_type,
                        'connected_to' => $res->connected_to,
                        'communication' => $res->communication,
                        'followed_on' => $res->followed_on,
                        'communnication_status' => $res->communnication_status,
                        'disclaimer' => $res->disclaimer,
                        'call_status' => $res->call_status,
                        'followed_up' => $res->followed_up,
                        'call_created_date' => $res->call_created_date,
                        'call_created_time' => $res->call_created_time,
                        'status' => $final_status,
                        'created_at' => $customer->created_at,
                        'updated_at' => $customer->updated_at,
                    ];

                    $final_data[] = $data;
                }

                if ($final_data == []) {
                    $final_response  = [];
                } else {

                    $collection = collect($final_data);

                    $final_response = $collection->sortBy([
                        ['day', 'asc'],
                    ])->values()->all();
                }
            }
        } else {
            if ($check_staff->type == "Area Wise" || $check_staff->type == null) {

                $customer_details = customers_details::where('staff_id', $request->id)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->orderBy('address', 'asc')->orderBy('account_no', 'asc')->where('status', 0)->get();


                foreach ($customer_details as $res) {
                    $followed_by_details = History_detail::where('account_no', $res->account_no)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->first();

                    if ($followed_by_details != null) {

                        unset($res);
                        $jsonString = '[]';


                        $final_array[] = json_decode($jsonString);
                    } else {

                        $final_array[] = $res;
                    }
                }


                $final_array = array_filter($final_array, function ($element) {
                    return !empty($element);
                });


                $final_array = array_values($final_array);


                $get_date_wise_details = History_detail::where('staff_id', $request->id)
                    ->where('followed_up', '<=', $request->date)
                    ->whereIn('communnication_status',  ['Connected', 'Visit'])
                    ->where('address', 'like', '%' . $area . '%')
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->orderBy('account_no', 'asc')
                    ->where('status', 0)
                    ->pluck('account_no');

                $members = $get_date_wise_details->toArray();

                $unique = array_unique($members);

                $response = collect($unique);

                $response_members_date_wise = $response->values()->all();

                //    return $response_members_date_wise;

                if ($response_members_date_wise != null) {
                    foreach ($response_members_date_wise as $account_no) {
                        $final_not_connected = History_detail::where('account_no', $account_no)->latest('id')->first();

                        $date = date_create($final_not_connected->followed_up);
                        $followed_date = date_format($date, "d");

                        $date1 = date_create($request->date);
                        $checked_date = date_format($date1, "d");


                        if($followed_date == "01" || $followed_date == "02" || $followed_date == "03" || $final_not_connected->communnication_status == "Seized")
                        {
                            $merge_data = [];
                        }
                        elseif ($followed_date > $checked_date) {
                            $merge_data = [];
                        } else {
                            $merge_data = $final_not_connected;
                        }
                        $date_wise_details[] = $merge_data;
                    }
                } else {
                    $date_wise_details = [];
                }

                $date_wise_details = array_filter($date_wise_details, function ($element) {
                    return !empty($element);
                });




                $not_connected = History_detail::where('staff_id', $request->id)
                    ->where('communnication_status', 'Not Connected')
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->orderBy('address', 'asc')
                    ->orderBy('account_no', 'asc')
                    ->where('status', 0)
                    ->pluck('account_no');

                $members = $not_connected->toArray();

                $unique = array_unique($members);

                $response = collect($unique);

                $response_members = $response->values()->all();


                if ($response_members != null) {
                    foreach ($response_members as $result) {
                        $final_not_connected = History_detail::where('account_no', $result)->latest('id')->first();
                        if ($final_not_connected->communnication_status == "Connected" || $final_not_connected->communnication_status == "Seized") {
                            unset($final_not_connected);
                            $merge_data = [];
                            $final_response[] = $merge_data;
                        } else {
                            $final_response[] = $final_not_connected;
                        }
                    }
                } else {
                    $final_response = [];
                }
            

                $collection1 = new Collection($final_array);
                $collection2 = new Collection($final_response);

                $mergedCollection = $collection1->merge($collection2);

  
                $collection3 = new Collection($mergedCollection);
                $collection4 = new Collection($date_wise_details);

                $get_final_collections = $collection3->merge($collection4);

                    
                foreach($get_final_collections as $res)
                {
                    if($res != [])
                    {
                        $final_collections[] = $res;
                    }
                }
                

                foreach ($final_collections as $res_final) {
                    $merge_data = $res_final->account_no;

                    $final_array_response[] = $merge_data;
                }


                $unique = array_unique($final_array_response);

                $response = collect($unique);

                $response_members_date_wise = $response->values()->all();

    
               


                foreach ($response_members_date_wise as $res) {

                    // $customer = customers_details::where('account_no',$res)->first();

                    // $res = History_detail::where('account_no',$res)->latest()->first();


                    $customer = customers_details::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))->first();

                   


                    $res_details = History_detail::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))->latest()->first();


                    if ($res_details != null) {
                        $res = History_detail::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))->latest()->first();
                    } else {
                        $res = customers_details::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))->first();
                    }

                    //Final list status conditions ...
                    if ($res->communnication_status == "Connected" && $res->collection_status == null && $res->followed_up ==  $request->date) {
                         $final_status = "Today Commit";
                    } elseif($res->communnication_status == "Connected" && $res->collection_status == "Collection" && $res->followed_up ==  $request->date) 
                    {
                        $final_status = "Today Collection";
                    } elseif ($res->communnication_status == "Connected" && $res->call_created_date < $request->date) {
                        $final_status = "Not Followed";
                    } elseif ($res->communnication_status == null) {
                        $final_status = "Pending";
                    } else {
                        $final_status = $res->communnication_status;
                    }


                    $data = [
                        'id' => $customer->id,
                        'reg_no' => $customer->reg_no,
                        'account_no' => $customer->account_no,
                        'staff_id' => $customer->staff_id,
                        'customer_id' => $customer->customer_id,
                        'loan_id' => $customer->loan_id,
                        'customer_name' => $customer->customer_name,
                        'address' => $customer->address,
                        'phone_number' => $customer->phone_number,
                        'connected_to' => $customer->connected_to,
                        'communication' => $customer->communication,
                        'vehicle_type' => $customer->vehicle_type,
                        'followed_on' => $res->followed_on,
                        'communnication_status' => $res->communnication_status,
                        'disclaimer' => $res->disclaimer,
                        'call_status' => $res->call_status,
                        'followed_up' => $res->followed_up,
                        'call_created_date' => $res->call_created_date,
                        'call_created_time' => $res->call_created_time,
                        'status' => $final_status,
                        'created_at' => $res->created_at,
                        'updated_at' => $res->updated_at,
                    ];

                    $final_data[] = $data;
                }


                if ($final_data == []) {
                    $final_response  = [];
                } else {

                    $collection = collect($final_data);

                    $final_response = $collection->sortBy([
                        ['address', 'asc'],
                        ['account_no', 'asc'],
                    ])->values()->all();
                }
            } else {
                $current_date = date('d');
                $current_month = date('m');
                $current_year = date('Y');


                if ($current_date == "10") {
                    $final_date = $current_date;
                } else {
                    $final_date = ltrim($current_date, "0");
                }


                $customer_details = customers_details::where('staff_id', $request->id)->orderBy('day', 'asc')->orderBy('customer_id', 'asc')->orderBy('account_no', 'asc')->whereMonth('created_at', $current_month)->whereYear('created_at', $current_year)
                    ->where('status', 0)->get();




                if ($customer_details == []) {
                    $final_array = [];
                } else {
                    foreach ($customer_details as $res) {
                        $followed_by_details = History_detail::where('account_no', $res->account_no)->first();

                        if ($followed_by_details != null) {
                            unset($res);
                            $jsonString = '[]';


                            $final_array[] = json_decode($jsonString);
                        } else {
                            $final_array[] = $res;
                        }
                    }


                    $final_array = array_filter($final_array, function ($element) {
                        return !empty($element);
                    });


                    $final_array = array_values($final_array);
                }



                $date_wise_details = History_detail::where('staff_id', $request->id)->where('followed_up', $request->date)->orderBy('loan_id', 'asc')->where('status', 0)->get();

                $not_connected = History_detail::where('staff_id', $request->id)
                    ->where('communnication_status', 'Not Connected')
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->orderBy('address', 'asc')
                    ->where('status', 0)
                    ->pluck('account_no');


                $members = $not_connected->toArray();

                $unique = array_unique($members);

                $response = collect($unique);

                $response_members = $response->values()->all();



                if ($response_members != null) {
                    foreach ($response_members as $result) {
                        $final_not_connected = History_detail::where('account_no', $result)->first();
                        $final_response[] = $final_not_connected;
                    }
                } else {
                    $final_response = [];
                }


                $collection1 = new Collection($final_array);
                $collection2 = new Collection($final_response);

                $mergedCollection = $collection1->merge($collection2);


                $collection3 = new Collection($mergedCollection);
                $collection4 = new Collection($date_wise_details);

                $final_collections = $collection3->merge($collection4);




                foreach ($final_collections as $res) {
                    $customer = customers_details::where('account_no', $res->account_no)->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))->first();


                    //Final list status conditions ...
                    if ($res->communnication_status == "Connected" && $res->collection_status == null && $res->followed_up ==  $request->date) {
                         $final_status = "Today Commit";
                    } elseif($res->communnication_status == "Connected" && $res->collection_status == "Collection" && $res->followed_up ==  $request->date) 
                    {
                        $final_status = "Today Collection";
                    } elseif ($res->communnication_status == "Connected" && $res->call_created_date < $request->date) {
                        $final_status = "Not Followed";
                    } elseif ($res->communnication_status == null) {
                        $final_status = "Pending";
                    } else {
                        $final_status = $res->communnication_status;
                    }


                    $data = [
                        'id' => $res->id,
                        'reg_no' => $customer->reg_no,
                        'account_no' => $customer->account_no,
                        'staff_id' => $customer->staff_id,
                        'day' => $customer->day,
                        'customer_id' => $customer->customer_id,
                        'loan_id' => $customer->loan_id,
                        'customer_name' => $customer->customer_name,
                        'address' => $customer->address,
                        'phone_number' => $customer->phone_number,
                        'vehicle_type' => $customer->vehicle_type,
                        'connected_to' => $res->connected_to,
                        'communication' => $res->communication,
                        'followed_on' => $res->followed_on,
                        'communnication_status' => $res->communnication_status,
                        'disclaimer' => $res->disclaimer,
                        'call_status' => $res->call_status,
                        'followed_up' => $res->followed_up,
                        'call_created_date' => $res->call_created_date,
                        'call_created_time' => $res->call_created_time,
                        'status' => $final_status,
                        'created_at' => $customer->created_at,
                        'updated_at' => $customer->updated_at,
                    ];

                    $final_data[] = $data;
                }

                if ($final_data == []) {
                    $final_response  = [];
                } else {

                    $collection = collect($final_data);

                    $final_response = $collection->sortBy([
                        ['day', 'asc'],
                    ])->values()->all();
                }
            }
        }
           
           //check final conditions...
           
           
            
        
        return response()->json(['success' => 200, 'data' => $final_response, 'message' => 'Followed Up List Successfully']);
    }
    
    
    //Search API 
    
    public function area_data_list(Request $request)
    {
        $date = date('d');
        if($date <= "03")
        {
            $search=customers_details::whereMonth('created_at', date('m') - 1)
            ->whereYear('created_at', date('Y'))->orderBy('address','asc')->pluck('address');
            
            $members = $search->toArray();
            
            $unique = array_unique($members);
            
            $response = collect($unique);

            $response_members = $response->values()->all();
            
            $final_data[] = "Area";
            
            foreach($response_members as $res)
            {
                array_push($final_data,$res);
            }
        }else{
             $search=customers_details::whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))->orderBy('address','asc')->pluck('address');
            
            $members = $search->toArray();
            
            $unique = array_unique($members);
            
            $response = collect($unique);

            $response_members = $response->values()->all();
            
            $final_data[] = "Area";
            
            foreach($response_members as $res)
            {
                array_push($final_data,$res);
            }
        }
        
        return response()->json(['success' => 200, 'data' => $final_data, 'message' => 'Followed Up List Successfully']);
        
    }
    
    public function delete_particlar_customer_details(Request $request)
    {
        $customer = customers_details::where('staff_id',$request->id)->whereMonth('created_at', date('m'))->delete();
        return "success";
    }
    
    //Get History Reports...
   public function get_history_reports(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);

        $date = date('d');

        if ($date <= 03) {

            $current_month = date('m') - 1;
            $current_year = date('Y');

            $currentMonthDaysCount = Carbon::now()->subMonth()->daysInMonth;


            $paid_count = customers_details::where('staff_id', $request->id)
                ->whereMonth('created_at', date('m') - 1)
                ->whereYear('created_at', date('Y'))
                ->where('status', 1)
                ->count();

            $unpaid_count = customers_details::where('staff_id', $request->id)
                ->whereMonth('created_at', date('m') - 1)
                ->whereYear('created_at', date('Y'))
                ->where('status', 0)
                ->count();

            $vehicle_seized = customers_details::where('staff_id', $request->id)
                ->whereMonth('created_at', date('m') - 1)
                ->whereYear('created_at', date('Y'))
                ->where('status', 2)
                ->count();


           $customer_details = customers_details::where('staff_id', $request->id)->whereMonth('created_at', date('m') - 1)->whereYear('created_at', date('Y'))->orderBy('address', 'asc')->orderBy('account_no', 'asc')->where('status', 0)->get();


                foreach ($customer_details as $res) {
                    $followed_by_details = History_detail::where('account_no', $res->account_no)->whereMonth('created_at', date('m') - 1)->whereYear('created_at', date('Y'))->first();

                    if ($followed_by_details != null) {

                        unset($res);
                        $jsonString = '[]';


                        $final_array[] = json_decode($jsonString);
                    } else {

                        $final_array[] = $res;
                    }
                }


                $final_array = array_filter($final_array, function ($element) {
                    return !empty($element);
                });


                $final_array = array_values($final_array);

                $previousdate = "31";
                $previousmonth = date('m') - 1;
                $previousyear = date('Y');

                if ($previousmonth == 1 || $previousmonth == 2 || $previousmonth == 3  || $previousmonth == 4 || $previousmonth == 5 || $previousmonth == 6 || $previousmonth == 7 || $previousmonth == 8 || $previousmonth == 9) {
                    $finalpreviousmonth = '0' . $previousmonth;
                } else {
                    $finalpreviousmonth = $previousmonth;
                }


                $get_previous_date = $previousdate . '-' . $finalpreviousmonth . '-' . $previousyear;

                //Another checking datas ...

                $previous_date_wise_details = History_detail::where('staff_id', $request->id)
                    ->where('followed_up', '<=', $get_previous_date )
                    ->whereIn('communnication_status',  ['Connected', 'Visit'])
                    // ->where('address', 'like', '%' . $area . '%')
                    ->whereMonth('created_at', date('m') - 1)
                    ->whereYear('created_at', date('Y'))
                    ->orderBy('account_no', 'asc')
                    ->where('status', 0)
                    ->pluck('account_no');

                $previous_members = $previous_date_wise_details->toArray();

                $previous_unique = array_unique($previous_members);

                $previous_response = collect($previous_unique);

                $previous_response_members_date_wise = $previous_response->values()->all();


                $get_date_wise_details = History_detail::where('staff_id', $request->id)
                    ->where('followed_up', '<=', date('d-m-Y'))
                    ->whereIn('communnication_status',  ['Connected', 'Visit'])
                    // ->where('address', 'like', '%' . $area . '%')
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->orderBy('account_no', 'asc')
                    ->where('status', 0)
                    ->pluck('account_no');

                $members = $get_date_wise_details->toArray();

                $unique = array_unique($members);

                $response = collect($unique);

                $response_members_date_wise = $response->values()->all();


                $previousdatalist = new Collection($previous_response_members_date_wise);
                $currentmonthdatalist = new Collection($response_members_date_wise);

                $finaldatafollowedlist = $previousdatalist->merge($currentmonthdatalist)->all();
           

                if ($finaldatafollowedlist != null) {
                    foreach ($finaldatafollowedlist as $account_no) {
                        $final_not_connected = History_detail::where('account_no', $account_no)->latest('id')->first();

                       
                      
                        $date = date_create($final_not_connected->followed_up);
                        $followed_date = date_format($date, "d");

                        $date1 = date_create($request->date);
                        $checked_date = date_format($date1, "d");

                     
                        if($followed_date == "01" && date('d') == "01" || $followed_date <= "02" && date('d') == "02"  || $followed_date <= "03" && date('d') == "03")
                        {
                            $merge_data = $final_not_connected;
                        }
                        elseif($followed_date == "01" && date('d') != "01"  || $followed_date == "02" && date('d') != "02"  || $followed_date == "03" && date('d') != "03" || $final_not_connected->communnication_status == "Seized" )
                        {
                            $merge_data = [];
                        }
                        elseif(date('d') == "01" && $followed_date > $checked_date || date('d') == "02" && $followed_date > $checked_date || date('d') == "03" && $followed_date > $checked_date) {
                            $merge_data = $final_not_connected;
                        }elseif(date('d') != "01" && $followed_date > $checked_date || date('d') != "02" && $followed_date > $checked_date || date('d') != "03" && $followed_date > $checked_date || $final_not_connected->communnication_status == "Seized") {
                            $merge_data = [];
                        } else {
                            $merge_data = $final_not_connected;
                        }
                        $date_wise_details[] = $merge_data;
                    }
                } else {
                    $date_wise_details = [];
                }

                $date_wise_details = array_filter($date_wise_details, function ($element) {
                    return !empty($element);
                });

                $date_wise_details =  array_values($date_wise_details);



                $not_connected = History_detail::where('staff_id', $request->id)
                    ->where('communnication_status', 'Not Connected')
                    ->whereMonth('created_at', date('m') - 1)
                    ->whereYear('created_at', date('Y'))
                    ->orderBy('address', 'asc')
                    ->orderBy('account_no', 'asc')
                    ->where('status', 0)
                    ->pluck('account_no');

                $members = $not_connected->toArray();

                $unique = array_unique($members);

                $response = collect($unique);

                $response_members = $response->values()->all();


                if ($response_members != null) {
                    foreach ($response_members as $result) {
                        $final_not_connected = History_detail::where('account_no', $result)->latest('id')->first();
                        if ($final_not_connected->communnication_status == "Connected" || $final_not_connected->communnication_status == "Seized") {
                            unset($final_not_connected);
                            $merge_data = [];
                            $final_response[] = $merge_data;
                        } else {
                            $final_response[] = $final_not_connected;
                        }
                    }
                } else {
                    $final_response = [];
                }




                $collection1 = new Collection($final_array);
                $collection2 = new Collection($final_response);

                $mergedCollection = $collection1->merge($collection2);


                $collection3 = new Collection($mergedCollection);
                $collection4 = new Collection($date_wise_details);

                $get_final_collections = $collection3->merge($collection4);




                foreach ($get_final_collections as $res) {
                    if ($res != []) {
                        $final_collections[] = $res;
                    }
                }


                foreach ($final_collections as $res_final) {
                    $merge_data = $res_final->account_no;

                    $final_array_response[] = $merge_data;
                }


                $unique = array_unique($final_array_response);

                $response = collect($unique);

                $response_members_date_wise = $response->values()->all();



                foreach ($response_members_date_wise as $res) {

                    // $customer = customers_details::where('account_no',$res)->first();

                    // $res = History_detail::where('account_no',$res)->latest()->first();


                    $customer = customers_details::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m') - 1)
                        ->whereYear('created_at', date('Y'))->first();

                    $res_details = History_detail::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m') - 1)
                        ->whereYear('created_at', date('Y'))->latest()->first();

                        $this_res_details = History_detail::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m') - 1)
                        ->whereYear('created_at', date('Y'))->latest()->first();


                    if ($res_details != null && $this_res_details == null) {
                        $res = History_detail::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))->latest()->first();
                    } elseif($res_details == null && $this_res_details != null) {
                        $res = History_detail::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m'))
                            ->whereYear('created_at', date('Y'))->latest()->first();
                    }
                    else {
                        $res = customers_details::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m') - 1)
                            ->whereYear('created_at', date('Y'))->first();
                    }

                    //Final list status conditions ...
                    if ($res->communnication_status == "Connected" && $res->collection_status == null && $res->followed_up ==  date('d-m-Y')) {
                         $final_status = "Today Commit";
                    } elseif($res->communnication_status == "Connected" && $res->collection_status == "Collection" && $res->followed_up ==  date('d-m-Y')) 
                    {
                        $final_status = "Today Collection";
                    } elseif ($res->communnication_status == "Connected" && $res->call_created_date < date('d-m-Y')) {
                        $final_status = "Not Followed";
                    } elseif ($res->communnication_status == "Connected" && $res->call_created_date <= $get_previous_date) {
                        $final_status = "Not Followed";
                    }
                    elseif ($res->communnication_status == null) {
                        $final_status = "Pending";
                    } else {
                        $final_status = $res->communnication_status;
                    }

                    $data = [
                        'id' => $customer->id,
                        'reg_no' => $customer->reg_no,
                        'account_no' => $customer->account_no,
                        'staff_id' => $customer->staff_id,
                        'customer_id' => $customer->customer_id,
                        'loan_id' => $customer->loan_id,
                        'customer_name' => $customer->customer_name,
                        'address' => $customer->address,
                        'phone_number' => $customer->phone_number,
                        'connected_to' => $customer->connected_to,
                        'communication' => $customer->communication,
                        'vehicle_type' => $customer->vehicle_type,
                        'followed_on' => $res->followed_on,
                        'communnication_status' => $res->communnication_status,
                        'disclaimer' => $res->disclaimer,
                        'call_status' => $res->call_status,
                        'followed_up' => $res->followed_up,
                        'call_created_date' => $res->call_created_date,
                        'call_created_time' => $res->call_created_time,
                        'status' => $final_status,
                        'created_at' => $res->created_at,
                        'updated_at' => $res->updated_at,
                    ];

                    $final_return_response[] = $data;
                }

              

            $final_not_followed_count = 0;
            foreach ($final_return_response as $res_not_followed) {
                if ($res_not_followed['status'] == "Not Followed") {
                    $final_not_followed_count++;
                } else {
                    // $res_not_followed = 0;
                }
            }

            $today_commitment_count = 0;
            foreach ($final_return_response as $res_not_connected) {
                if ($res_not_connected['status'] == "Today Commit") {
                    $today_commitment_count++;
                } else {
                    // $res_not_followed = 0;
                }
            }

            $collection_count = 0;
            foreach ($final_return_response as $res_not_connected) {
                if ($res_not_connected['status'] == "Collection") {
                    $collection_count++;
                } else {
                    // $res_not_followed = 0;
                }
            }


            $final_not_connected_count = 0;
            foreach ($final_return_response as $res_not_connected) {
                if ($res_not_connected['status'] == "Not Connected") {
                    $final_not_connected_count++;
                } else {
                    // $res_not_followed = 0;
                }
            }


            $pending_count = 0;
            foreach ($final_return_response as $res_not_connected) {
                if ($res_not_connected['status'] == "Pending") {
                    $pending_count++;
                } else {
                    // $res_not_followed = 0;
                }
            }


            $visited_count = 0;
            foreach ($final_return_response as $res_not_connected) {
                if ($res_not_connected['status'] == "Visit") {
                    $visited_count++;
                } else {
                    // $res_not_followed = 0;
                }
            }


            for ($i = 1; $i <= $currentMonthDaysCount; $i++) {
                if ($i == 1 || $i == 2 || $i == 3  || $i == 4 || $i == 5 || $i == 6 || $i == 7 || $i == 8 || $i == 9) {
                    $final_date = '0' . $i;
                } else {
                    $final_date = $i;
                }



                $get_date = $final_date . '-' . $current_month . '-' . $current_year;

                if($final_date == "01" || $final_date == "02" || $final_date == "03")
                {
                   $get_check_day_wise = History_detail::where('staff_id', $request->id)
                        ->where('communnication_status', "Connected")
                        ->where('collection_status', null)
                        ->where('followed_up', $get_date)
                        ->whereMonth('created_at', date('m') -1)
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->pluck('account_no');

                    $members = $get_check_day_wise->toArray();

                    $unique = array_unique($members);

                    $response = collect($unique);

                    $response_members = $response->values()->all();

                    $check_day_wise =   count($response_members);

                   
                    
                    $get_collection_wise = History_detail::where('staff_id', $request->id)
                        ->where('communnication_status', "Connected")
                        ->where('collection_status','Collection')
                        ->where('followed_up', $get_date)
                        ->whereMonth('created_at', date('m') -1)
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->pluck('account_no');

                    $members_one = $get_collection_wise->toArray();

                    $unique_one = array_unique($members_one);

                    $response_one = collect($unique_one);

                    $response_members_one = $response_one->values()->all();

                    $check_day_wise_one =   count($response_members_one);


                }
                elseif ($final_date < date('d')) {
                    $check_day_wise = 0;
                } else {
                    $get_check_day_wise = History_detail::where('staff_id', $request->id)
                        ->where('communnication_status', "Connected")
                        ->where('followed_up', $get_date)
                        ->whereMonth('created_at', date('m') - 1)
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->pluck('account_no');

                    $members = $get_check_day_wise->toArray();

                    $unique = array_unique($members);

                    $response = collect($unique);

                    $response_members = $response->values()->all();

                    $check_day_wise =   count($response_members);


                    $get_collection_wise = History_detail::where('staff_id', $request->id)
                        ->where('communnication_status', "Connected")
                        ->where('followed_up', $get_date)
                        ->whereMonth('created_at', date('m') - 1)
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->pluck('account_no');

                    $members_one = $get_collection_wise->toArray();

                    $unique_one = array_unique($members_one);

                    $response_one = collect($unique_one);

                    $response_members_one = $response_one->values()->all();

                    $check_day_wise_one =   count($response_members_one);
                }

                if ($get_date == date('d-m-Y')) {
                    $merge_data = [
                        'day' => $final_date . '-' . $current_month . '-' . $current_year,
                        'count' => $today_commitment_count,
                        'collection' => $collection_count,
                    ];
                } else {
                    $merge_data = [
                        'day' => $final_date . '-' . $current_month . '-' . $current_year,
                        'count' => $check_day_wise,
                        'collection' => $check_day_wise_one,
                    ];
                }

                $final_data[] = $merge_data;
            }



            //Next Month data get details...

            for ($i = 1; $i <= 3; $i++) {
                if ($i == 1 || $i == 2 || $i == 3  || $i == 4 || $i == 5 || $i == 6 || $i == 7 || $i == 8 || $i == 9) {
                    $final_date = '0' . $i;
                } else {
                    $final_date = $i;
                }


                $date = date('m') - 1;

                if ($date == 1 || $date == 2 || $date == 3  || $date == 4 || $date == 5 || $date == 6 || $date == 7 || $date == 8 || $date == 9) {
                    $final_date_month =  $date;
                } else {
                    $final_date_month = $date;
                }

                $final_month = $final_date_month + 1;
                if ($final_month > 12) {
                    $cal_month = "01";
                    $cal_year = $current_year + 1;
                } else {
                    $cal_month =  $final_month;
                    $cal_year = $current_year;
                }

                $get_date = $final_date . '-' . $cal_month . '-' . $cal_year;


                if ($final_date < date('d')) {
                    $check_day_wise = 0;
                } else {
                    $get_check_day_wise = History_detail::where('staff_id', $request->id)
                        ->where('communnication_status', "Connected")
                         ->where('collection_status', null)
                        ->where('followed_up', $get_date)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->pluck('account_no');
                      

                    $members = $get_check_day_wise->toArray();

                    $unique = array_unique($members);

                    $response = collect($unique);

                    $new_response_members = $response->values()->all();
    
                   if($new_response_members == [])
                   {
                
                        $check_day_wise = 0;
                   }else{
                        foreach ($new_response_members as $get_account_no) {
                            $check_commitment_data = History_detail::where('account_no', $get_account_no)->latest('id')->first();
                         
                            if($check_commitment_data->followed_up == $get_date) {
                                $response_array[] = $check_commitment_data;
                            } 
                        }

                        $check_day_wise =  count($response_array);
                   }


                    $get_collection_wise = History_detail::where('staff_id', $request->id)
                        ->where('communnication_status', "Connected")
                        ->where('collection_status','Collection')
                        ->where('followed_up', $get_date)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->pluck('account_no');
                        

                    $members_one = $get_collection_wise->toArray();

                    $unique_one = array_unique($members_one);

                    $response_one = collect($unique_one);

                    $response_members_one = $response_one->values()->all();


                    $check_day_wise_one = count($response_members_one);
                    

                }


                $merge_data = [
                    'day' => $final_date . '-' . $cal_month . '-' . $cal_year,
                    'count' => $check_day_wise,
                    'collection' => $check_day_wise_one,
                ];

                $next_final_data[] = $merge_data;
            }

           

            $collection1 = new Collection($final_data);
            $collection2 = new Collection($next_final_data);

            $final_get_date_reports = $collection1->merge($collection2);
        } else {
          
            $current_month = date('m');
            $current_year = date('Y');

            $currentMonthDaysCount = Carbon::now()->daysInMonth;


            $paid_count = customers_details::where('staff_id', $request->id)
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->where('status', 1)
                ->count();

            $unpaid_count = customers_details::where('staff_id', $request->id)
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->where('status', 0)
                ->count();


            $vehicle_seized = customers_details::where('staff_id', $request->id)
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->where('status', 2)
                ->count();    




            $customer_details = customers_details::where('staff_id', $request->id)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->orderBy('address', 'asc')->orderBy('account_no', 'asc')->where('status', 0)->get();


            foreach ($customer_details as $res) {
                $followed_by_details = History_detail::where('account_no', $res->account_no)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->first();

                if ($followed_by_details != null) {

                    unset($res);
                    $jsonString = '[]';


                    $final_array[] = json_decode($jsonString);
                } else {

                    $final_array[] = $res;
                }
            }


            $final_array = array_filter($final_array, function ($element) {
                return !empty($element);
            });


            $final_array = array_values($final_array);


            $get_date_wise_details = History_detail::where('staff_id', $request->id)
                ->where('followed_up', '<=', date('d-m-Y'))
                ->whereIn('communnication_status',  ['Connected', 'Visit'])
                // ->where('address', 'like', '%' . $area . '%')
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->orderBy('account_no', 'asc')
                ->where('status', 0)
                ->pluck('account_no');

            $members = $get_date_wise_details->toArray();

            $unique = array_unique($members);

            $response = collect($unique);

            $response_members_date_wise = $response->values()->all();

            //   return $response_members_date_wise;

            if ($response_members_date_wise != null) {
                foreach ($response_members_date_wise as $account_no) {
                    $final_not_connected = History_detail::where('account_no', $account_no)->latest('id')->first();

                    $date = date_create($final_not_connected->followed_up);
                    $followed_date = date_format($date, "d");

                    $date1 = date_create($request->date);
                    $checked_date = date_format($date1, "d");


                    if($followed_date == "01" || $followed_date == "02" || $followed_date == "03")
                    {
                            $merge_data = [];
                    }
                    elseif ($followed_date > $checked_date) {
                        $merge_data = [];
                    } else {
                        $merge_data = $final_not_connected;
                    }
                    $date_wise_details[] = $merge_data;
                }
            } else {
                $date_wise_details = [];
            }

            $date_wise_details = array_filter($date_wise_details, function ($element) {
                return !empty($element);
            });




            $not_connected = History_detail::where('staff_id', $request->id)
                ->where('communnication_status', 'Not Connected')
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->orderBy('address', 'asc')
                ->orderBy('account_no', 'asc')
                ->where('status', 0)
                ->pluck('account_no');

            $members = $not_connected->toArray();

            $unique = array_unique($members);

            $response = collect($unique);

            $response_members = $response->values()->all();


            if ($response_members != null) {
                foreach ($response_members as $result) {
                    $final_not_connected = History_detail::where('account_no', $result)->latest('id')->first();
                    if ($final_not_connected->communnication_status == "Connected") {
                        unset($final_not_connected);
                        $merge_data = [];
                        $final_response[] = $merge_data;
                    } else {
                        $final_response[] = $final_not_connected;
                    }
                }
            } else {
                $final_response = [];
            }




            $collection1 = new Collection($final_array);
            $collection2 = new Collection($final_response);

            $mergedCollection = $collection1->merge($collection2);


            $collection3 = new Collection($mergedCollection);
            $collection4 = new Collection($date_wise_details);

            $get_final_collections = $collection3->merge($collection4);


            foreach ($get_final_collections as $res) {
                if ($res != []) {
                    $final_collections[] = $res;
                }
            }


            foreach ($final_collections as $res_final) {
                $merge_data = $res_final->account_no;

                $final_array_response[] = $merge_data;
            }


            $unique = array_unique($final_array_response);

            $response = collect($unique);

            $response_members_date_wise = $response->values()->all();


            foreach ($response_members_date_wise as $res) {

                // $customer = customers_details::where('account_no',$res)->first();

                // $res = History_detail::where('account_no',$res)->latest()->first();


                $customer = customers_details::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))->first();

                    if($customer != null)
                    {
                        $customer = customers_details::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m'))
                             ->whereYear('created_at', date('Y'))->first();
                    }else{
                        $customer = customers_details::where('staff_id', $request->id)->where('account_no', $res)->first();
                    }

                $res_details = History_detail::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))->latest()->first();


                if ($res_details != null) {
                    $res = History_detail::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))->latest()->first();
                } else {
                    $res = customers_details::where('staff_id', $request->id)->where('account_no', $res)->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))->first();
                }

                //Final list status conditions ...
                 if ($res->communnication_status == "Connected" && $res->collection_status == null && $res->followed_up ==  date('d-m-Y')) {
                    $final_status = "Today Commit";
                } elseif($res->communnication_status == "Connected" && $res->collection_status == "Collection" && $res->followed_up ==  date('d-m-Y')) 
                {
                   $final_status = "Collection";
                }elseif ($res->communnication_status == "Connected" && $res->call_created_date < date('d-m-Y')) {
                    $final_status = "Not Followed";
                } elseif ($res->communnication_status == null) {
                    $final_status = "Pending";
                } else {
                    $final_status = $res->communnication_status;
                }

                $data = [
                    'id' => $customer->id,
                    'reg_no' => $customer->reg_no,
                    'account_no' => $customer->account_no,
                    'staff_id' => $customer->staff_id,
                    'customer_id' => $customer->customer_id,
                    'loan_id' => $customer->loan_id,
                    'customer_name' => $customer->customer_name,
                    'address' => $customer->address,
                    'phone_number' => $customer->phone_number,
                    'connected_to' => $customer->connected_to,
                    'communication' => $customer->communication,
                    'followed_on' => $res->followed_on,
                    'communnication_status' => $res->communnication_status,
                    'disclaimer' => $res->disclaimer,
                    'call_status' => $res->call_status,
                    'followed_up' => $res->followed_up,
                    'call_created_date' => $res->call_created_date,
                    'call_created_time' => $res->call_created_time,
                    'status' => $final_status,
                    'created_at' => $res->created_at,
                    'updated_at' => $res->updated_at,
                ];

                $final_return_response[] = $data;
            }

            //  return $final_return_response;



            $final_not_followed_count = 0;
            foreach ($final_return_response as $res_not_followed) {
                if ($res_not_followed['status'] == "Not Followed") {
                    $final_not_followed_count++;
                } else {
                    // $res_not_followed = 0;
                }
            }

            $today_commitment_count = 0;
            foreach ($final_return_response as $res_not_connected) {
                if ($res_not_connected['status'] == "Today Commit") {
                    $today_commitment_count++;
                } else {
                    // $res_not_followed = 0;
                }
            }


            $collection_count = 0;
            foreach ($final_return_response as $res_not_connected) {
                if ($res_not_connected['status'] == "Collection") {
                    $collection_count++;
                } else {
                    // $res_not_followed = 0;
                }
            }


            $final_not_connected_count = 0;
            foreach ($final_return_response as $res_not_connected) {
                if ($res_not_connected['status'] == "Not Connected") {
                    $final_not_connected_count++;
                } else {
                    // $res_not_followed = 0;
                }
            }


            $pending_count = 0;
            foreach ($final_return_response as $res_not_connected) {
                if ($res_not_connected['status'] == "Pending") {
                    $pending_count++;
                } else {
                    // $res_not_followed = 0;
                }
            }


            $visited_count = 0;
            foreach ($final_return_response as $res_not_connected) {
                if ($res_not_connected['status'] == "Visit") {
                    $visited_count++;
                } else {
                    // $res_not_followed = 0;
                }
            }


            for ($i = 1; $i <= $currentMonthDaysCount; $i++) {
                if ($i == 1 || $i == 2 || $i == 3  || $i == 4 || $i == 5 || $i == 6 || $i == 7 || $i == 8 || $i == 9) {
                    $final_date = '0' . $i;
                } else {
                    $final_date = $i;
                }



                $get_date = $final_date . '-' . $current_month . '-' . $current_year;


                if ($final_date < date('d')) {
                    $check_day_wise = 0;
                    $check_day_wise_one = 0;
                } else {
                    $get_check_day_wise = History_detail::where('staff_id', $request->id)
                        ->where('communnication_status', "Connected")
                        ->where('collection_status',null)
                        ->where('followed_up', $get_date)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->pluck('account_no');

                    $members = $get_check_day_wise->toArray();

                    $unique = array_unique($members);

                    $response = collect($unique);

                    $response_members = $response->values()->all();

                    $check_day_wise =   count($response_members);



                    $get_collection_wise = History_detail::where('staff_id', $request->id)
                        ->where('communnication_status', "Connected")
                        ->where('collection_status','Collection')
                        ->where('followed_up', $get_date)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->pluck('account_no');

                    $members_one = $get_collection_wise->toArray();

                    $unique_one = array_unique($members_one);

                    $response_one = collect($unique_one);

                    $response_members_one = $response_one->values()->all();

                    $check_day_wise_one =   count($response_members_one);
                }

                if ($get_date == date('d-m-Y')) {
                    $merge_data = [
                        'day' => $final_date . '-' . $current_month . '-' . $current_year,
                        'count' => $today_commitment_count,
                        'collection' => $collection_count,
                    ];
                } else {
                    $merge_data = [
                        'day' => $final_date . '-' . $current_month . '-' . $current_year,
                        'count' => $check_day_wise,
                        'collection' => $check_day_wise_one,
                    ];
                }

                $final_data[] = $merge_data;
            }



            //Next Month data get details...

            for ($i = 1; $i <= 3; $i++) {
                if ($i == 1 || $i == 2 || $i == 3  || $i == 4 || $i == 5 || $i == 6 || $i == 7 || $i == 8 || $i == 9) {
                    $final_date = '0' . $i;
                } else {
                    $final_date = $i;
                }


                $date = date('m');

                if ($date == 1 || $date == 2 || $date == 3  || $date == 4 || $date == 5 || $date == 6 || $date == 7 || $date == 8 || $date == 9) {
                    $final_date_month =  $date;
                } else {
                    $final_date_month = $date;
                }

                $final_month = $final_date_month + 1;
                if ($final_month > 12) {
                    $cal_month = "01";
                    $cal_year = $current_year + 1;
                } else {
                    $cal_month =  $final_month;
                    $cal_year = $current_year;
                }

                $get_date = $final_date . '-' . $cal_month . '-' . $cal_year;


                if($final_date == "01" || $final_date == "02" || $final_date == "03")
                {
                   $get_check_day_wise = History_detail::where('staff_id', $request->id)
                        ->where('communnication_status', "Connected")
                        ->where('collection_status', null)
                        ->where('followed_up', $get_date)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->pluck('account_no');

                    $members = $get_check_day_wise->toArray();

                    $unique = array_unique($members);

                    $response = collect($unique);

                    $response_members = $response->values()->all();

                    $check_day_wise =   count($response_members);


                    $get_collection_wise = History_detail::where('staff_id', $request->id)
                        ->where('communnication_status', "Connected")
                        ->where('collection_status','Collection')
                        ->where('followed_up', $get_date)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->pluck('account_no');

                    $members_one = $get_collection_wise->toArray();

                    $unique_one = array_unique($members_one);

                    $response_one = collect($unique_one);

                    $response_members_one = $response_one->values()->all();

                    $check_day_wise_one =   count($response_members_one);
                }
                elseif ($final_date < date('d')) {
                    $check_day_wise = 0;
                } else {
                    
                    $get_check_day_wise = History_detail::where('staff_id', $request->id)
                        ->where('communnication_status', "Connected")
                        ->where('collection_status', null)
                        ->where('followed_up', $get_date)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->pluck('account_no');

                    $members = $get_check_day_wise->toArray();

                    $unique = array_unique($members);

                    $response = collect($unique);

                    $response_members = $response->values()->all();

                    $check_day_wise =   count($response_members);



                    $get_collection_wise = History_detail::where('staff_id', $request->id)
                        ->where('communnication_status', "Connected")
                        ->where('collection_status','Collection')
                        ->where('followed_up', $get_date)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->pluck('account_no');

                    $members_one = $get_collection_wise->toArray();

                    $unique_one = array_unique($members_one);

                    $response_one = collect($unique_one);

                    $response_members_one = $response_one->values()->all();

                    $check_day_wise_one =   count($response_members_one);
                }


                $merge_data = [
                    'day' => $final_date . '-' . $cal_month . '-' . $cal_year,
                    'count' => $check_day_wise,
                    'collection' => $check_day_wise_one,
                ];

                $next_final_data[] = $merge_data;
            }

            $collection1 = new Collection($final_data);
            $collection2 = new Collection($next_final_data);

           

            $final_get_date_reports = $collection1->merge($collection2);
        } 
       
        return response()->json(['success' => 200, 'paid' => $paid_count , 'unpaid' => $unpaid_count, 'pending_amount' => $pending_count, 'visited_count' => $visited_count, 'not_followed' => $final_not_followed_count, 'not_connected' => $final_not_connected_count, 'today_commit' => $today_commitment_count, 'connected' => $today_commitment_count, 'vehicle_seized' => $vehicle_seized , 'collection' => $collection_count ,  'data' => $final_get_date_reports, 'message' => 'Get List Successfully']);
    }
    
    
     //Particular Day Wise History Reports...
    public function get_particular_history_reports(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'day' => 'required',
        ]);
        
        $date = date('d');
        
        if ($date <= 03) {
            if($request->status == "Commitment")
            {
            $get_final_data = History_detail::where('staff_id', $request->id)
                ->where('communnication_status', "Connected")
                ->where('collection_status', null)
                ->where('followed_up', $request->day)
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->where('status', 0)
                ->pluck('account_no');

            }else
            {
                $get_final_data = History_detail::where('staff_id', $request->id)
                ->where('communnication_status', "Connected")
                ->where('collection_status', "Collection")
                ->where('followed_up', $request->day)
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->where('status', 0)
                ->pluck('account_no');
            } 

            $members = $get_final_data->toArray();

            $unique = array_unique($members);

            $response = collect($unique);

            $response_members = $response->values()->all();

            if ($response_members == []) {
                $final_data = [];
            } else {

                foreach ($response_members as $res) {
                    $merge_final_data = History_detail::where('account_no', $res)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->latest('id')
                        ->first();

                    $final_data[] = $merge_final_data;
                }
            }
        } else {
      
            if($request->status == "Commitment")
            {
                $get_final_data = History_detail::where('staff_id', $request->id)
                    ->where('communnication_status', "Connected")
                    ->where('collection_status', null)
                    ->where('followed_up', $request->day)
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->where('status', 0)
                    ->pluck('account_no');
            }else{

                $get_final_data = History_detail::where('staff_id', $request->id)
                    ->where('communnication_status', "Connected")
                    ->where('collection_status', "Collection")
                    ->where('followed_up', $request->day)
                    ->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'))
                    ->where('status', 0)
                    ->pluck('account_no');
            }


            $members = $get_final_data->toArray();

            $unique = array_unique($members);

            $response = collect($unique);

            $response_members = $response->values()->all();

            if ($response_members == []) {
                $final_data = [];
            } else {

                foreach ($response_members as $res) {
                    $merge_final_data = History_detail::where('account_no', $res)
                        ->whereMonth('created_at', date('m'))
                        ->whereYear('created_at', date('Y'))
                        ->where('status', 0)
                        ->latest('id')
                        ->first();

                    $final_data[] = $merge_final_data;
                }
            }
        }

        $collection = collect($final_data);

                    $final_response = $collection->sortBy([
                        ['address', 'asc'],
                        ['account_no', 'asc'],
                    ])->values()->all();
            

        return response()->json(['success' => 200, 'data' => $final_response, 'message' => 'Get List Successfully']);
        
    }
    
    
    public function check_expired_data(Request $request)
    {
       $final_data = customers_details::where('staff_id', $request->id)
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->delete();
            
          
        
        return $final_data;
    }
    
    
}
