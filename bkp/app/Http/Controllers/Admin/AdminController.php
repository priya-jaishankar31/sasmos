<?php

namespace App\Http\Controllers\Admin;

use App\Models\Announcement;
use App\Models\Buyer;
use App\Models\Vendor_users;
use Carbon\Carbon; // ✅ Correct import
use Illuminate\Http\Request;
use App\Models\MDR_Asn_items;
use App\Models\Qasetting;
use App\Models\BuyerPurchaseGroup;
use Faker\Provider\Company;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;
use App\Models\Vendor;
use App\Models\Vendors;
use App\Models\RoleAdmin;
use App\Models\PurchaseGroup;
use App\Models\PermissionRole;
use App\Models\PoMaterialReceiptStatus;
use App\Models\Roles;
use App\Models\PurchaseOrders;
use App\Models\Po_history;
use App\Models\StorageLocations;
use App\Models\PurchaseOrderItems;
use App\Models\PurchaseOrderItemsUpdate;
use App\Models\Purchase_organisation;
use App\Models\PurchaseGroups;
use App\Models\BuyerLocations;
use App\Models\MaterialDivisions;
use App\Models\MaterialGroups;
use App\Models\Materials;
use App\Models\IncotermMaster;
use App\Models\Companyy;
use App\Models\CurrencyMaster;
use App\Models\PaymentTermsMaster;
use App\Http\Helpers\Common;
use Validator;
use App\Models\MDR_Asn;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\DataTables\AdminuserDataTable;
use App\Models\Vendor_asn_history;
use Illuminate\Support\Arr;
use GuzzleHttp\Client;
use DateTime;
use App\Models\Mdr_Attachments;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;


class AdminController extends Controller
{
    public function __construct()
    {
        $this->helper = new Common;
    }
    public function login()
    {
        Auth::guard('admin')->logout();
        session_abort();
        Session::flush();
        return view('admink.login');
    }
    public function announcement()
    {

       $recordlist= Announcement::orderBy('id', 'desc')->get();$i=1;$editid=0;
       return view('admink.announcement', compact('i','recordlist','editid'));
    }
    public function announcementedit(Request $request)
    {
        $editid=$_REQUEST['id'];
        $title = DB::table( 'announcement' )->where( 'id', $editid )->first()->title;
        $descrp = DB::table( 'announcement' )->where( 'id', $editid )->first()->descrp;
        $last_date = DB::table( 'announcement' )->where( 'id', $editid )->first()->last_date;
        $recordlist= Announcement::orderBy('id', 'desc')->get();$i=1;
        return view('admink.announcement', compact('i','editid','recordlist','title','descrp','last_date'));
    }
    public function editannouncement(Request $request)
    {
        $editid=$_REQUEST['editid'];

        $date = $request->lastdt;
        $datetime = DateTime::createFromFormat('Y-m-d', $date);
        $date =$datetime->format('d-m-Y');
        $converted = Carbon::createFromFormat('d-m-Y', $date)->format('d-M-Y');

        $Users = new Announcement();
        $Users::where('id',$editid)->update(['title' => $request->title, 'descrp' => $request->descrp,'view_date' => $converted,
            'last_date' => $request->lastdt]);


        $recordlist= Announcement::orderBy('id', 'desc')->get();$i=1;
        return redirect('admin/announcement');
    }
    public function removeannounce( Request $request ) {
        $id=  $_REQUEST[ 'id' ];
        Announcement::where( 'id', $id )->delete();
        return 'ok';
    }
    public function postannouncement(Request $request)
    {
        $rules = array(
            'title'      => 'required',
            'descrp'       => 'required',
            'lastdt'           => 'required',

        );

        $fieldNames = array(
            'title'          => 'Title',
            'descrp'          => 'Description',
            'lastdt' => 'Last Date'
        );

        $validator = Validator::make($request->all(), $rules);
        $validator->setAttributeNames($fieldNames);

        if ($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }
        else
        {
            $date = $request->lastdt;
            $datetime = DateTime::createFromFormat('Y-m-d', $date);
           // echo $datetime->format('d-m-Y');exit();
             $date =$datetime->format('d-m-Y');
           // $date ='25-01-2025';
            $converted = Carbon::createFromFormat('d-m-Y', $date)->format('d-M-Y');


            $user = new Announcement();
            $user->title = $request->title;
            $user->descrp = $request->descrp;
            $user->last_date = $request->lastdt;
            $user->view_date = $converted;
            $user->save();
        }
        $recordlist= Announcement::orderBy('id', 'desc')->get();$i=1;
        return redirect('admin/announcement');
    }



    public function vendorusers()
    {

        $recordlist= Vendor_users::orderBy('id', 'desc')->get();$i=1;$editid=0;
        return view('admink.vendorusers', compact('i','recordlist','editid'));
    }
    public function vendorusersedit(Request $request)
    {
        $editid=$_REQUEST['editid'];


        $Users = new Vendor_users();
        $Users::where('id',$editid)->update(['vendor_id' => $request->vendorcode, 'username' => $request->username,'email' => $request->email,
            'hashval' => $request->pw,'status' => $request->status,'password' => Hash::make($request->pw)]);


        return redirect('admin/vendorusers');
    }
    public function removevendorusers( Request $request ) {
        $id=  $_REQUEST[ 'id' ];
        Vendor_users::where( 'id', $id )->delete();
        return 'ok';
    }
    public function editvendorusers(Request $request)
    {
        $editid=$_REQUEST['id'];
        $vendorcode = DB::table( 'vendor_users' )->where( 'id', $editid )->first()->vendor_id;
        $username = DB::table( 'vendor_users' )->where( 'id', $editid )->first()->username;
        $email = DB::table( 'vendor_users' )->where( 'id', $editid )->first()->email;
        $status = DB::table( 'vendor_users' )->where( 'id', $editid )->first()->status;
        $pw = DB::table( 'vendor_users' )->where( 'id', $editid )->first()->hashval;
        $recordlist= Vendor_users::orderBy('id', 'desc')->get();$i=1;
        return view('admink.vendorusers', compact('i','editid','recordlist','vendorcode','username','email','status','pw'));
    }
    public function postvendorusers(Request $request)
    {
        $rules = array(
            'vendorcode'      => 'required',
            'username'       => 'required',
            'email'           => 'required',
            'pw'           => 'required',
            'status'           => 'required',
        );

        $fieldNames = array(
            'vendorcode'          => 'Vendor Code',
            'username'          => 'User Name',
            'email' => 'Email',
            'pw' => 'Password',
            'status' => 'Status'
        );

        $validator = Validator::make($request->all(), $rules);
        $validator->setAttributeNames($fieldNames);

        if ($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }
        else
        {
            $user = new Vendor_users();
            $user->vendor_id = $request->vendorcode;
            $user->username = $request->username;
            $user->email = $request->email;
            $user->password =Hash::make($request->pw);
            $user->status = $request->status;
            $user->hashval = $request->pw;
            $user->save();
        }
        $recordlist= Vendor_users::orderBy('id', 'desc')->get();$i=1;
        return redirect('admin/vendorusers');
    }


    public function buyerusers()
    {

        $recordlist= Buyer::orderBy('id', 'desc')->get();$i=1;$editid=0;
        $grouplist = DB::table('purchasegroup as pg')
            ->leftJoin('buyer_purchasegroup as bpg', function ($join) {
                $join->on('pg.groupName', '=', 'bpg.groupName')
                    ->on('pg.description', '=', 'bpg.description');
            })
            ->whereNull('bpg.groupName')
            ->select('pg.*')
            ->get();
//        $grouplist= DB::table('purchasegroup')
//                    ->join('buyer_purchasegroup', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
//                    ->orderBy('id', 'desc')->get();
        return view('admink.buyerusers', compact('i','recordlist','editid','grouplist'));
    }

    public function removebuyerusers( Request $request ) {
        $id=  $_REQUEST[ 'id' ];
        Buyer::where( 'id', $id )->delete();
        DB::table('buyer_purchasegroup')
            ->where('buyerid', $id)
            ->delete();
        return 'ok';
    }
    public function editbuyerusers(Request $request)
    {
        $editid=$_REQUEST['id'];
        $purgroup = DB::table( 'buyer_users' )->where( 'id', $editid )->first()->file;
        $vendorcode = DB::table( 'buyer_users' )->where( 'id', $editid )->first()->buyer_id;
        $username = DB::table( 'buyer_users' )->where( 'id', $editid )->first()->username;
        $email = DB::table( 'buyer_users' )->where( 'id', $editid )->first()->email;
        $status = DB::table( 'buyer_users' )->where( 'id', $editid )->first()->status;
        $purgroup = DB::table( 'buyer_users' )->where( 'id', $editid )->first()->file;
        $pw = DB::table( 'buyer_users' )->where( 'id', $editid )->first()->hashval;
        $recordlist= Buyer::orderBy('id', 'desc')->get();$i=1;
        $grouplist = DB::table('purchasegroup as pg')
            ->leftJoin('buyer_purchasegroup as bpg', function ($join) {
                $join->on('pg.groupName', '=', 'bpg.groupName')
                    ->on('pg.description', '=', 'bpg.description');
            })
            ->whereNull('bpg.groupName')
            ->select('pg.*')
            ->get();
        $recordlist= Buyer::orderBy('id', 'desc')->get();$i=1;
        $gpplist= BuyerPurchaseGroup::where( 'buyerid', $editid )->orderBy('id', 'desc')->get();
        return view('admink.buyerusers', compact('i','gpplist','editid','grouplist','purgroup','recordlist','vendorcode','username','email','status','pw'));
    }

    public function postbuyerusers(Request $request)
    {
        $rules = [
            'purgroup'    => 'required|array',   // validate as array
            'vendorcode'  => 'required',
            'username'    => 'required',
            'email'       => 'required|email',
            'pw'          => 'required',
            'status'      => 'required',
        ];

        $fieldNames = [
            'purgroup'    => 'Purchase Group',
            'vendorcode'  => 'Vendor Code',
            'username'    => 'User Name',
            'email'       => 'Email',
            'pw'          => 'Password',
            'status'      => 'Status',
        ];

        $validator = Validator::make($request->all(), $rules);
        $validator->setAttributeNames($fieldNames);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = new Buyer();
        $user->file      = "";
        $user->buyer_id  = $request->vendorcode;
        $user->fullname  = $request->username;
        $user->username  = $request->username;
        $user->email     = $request->email;
        $user->password  = Hash::make($request->pw);
        $user->status    = $request->status;
        $user->hashval   = $request->pw;
        $user->save();
        // get new buyer id
        $maxId = DB::table('buyer_users')->max('id') ;

        // insert multiple purchase groups
        $fruits = $request->input('purgroup', []);
        foreach ($fruits as $fruit) {

            $group = PurchaseGroup::where('description', $fruit)->first();
            $check= DB::table( 'buyer_purchasegroup' )->where( 'groupName', $group?->groupName)->count();
            if($check>0)
            {
                return redirect()->back()->with('error', "Group {$group?->groupName} already assigned other buyers!");
            }

            DB::table('buyer_purchasegroup')->insert([
                'buyerid'     => $maxId,
                'description' => $fruit,
                'groupName'   => $group?->groupName,
            ]);
        }
        $list =  DB::table('buyer_purchasegroup')->where('buyerid', $maxId)->orderBy('id', 'asc')->get();
        $values = [];
        foreach ($list as $row) {
            $values[] = $row->description; // change to your column name
        }

        $commaSeparated = implode(',', $values);

        $Buyer = new Buyer();
        $Buyer::where('id', $maxId)->update(['file' =>$commaSeparated]);

        return redirect('admin/buyerusers')
            ->with('success', 'Buyer user created successfully!');
    }


    public function buyerusersedit(Request $request)
    {
        $editid=$_REQUEST['editid'];

        $maxId = $editid;
        DB::table('buyer_purchasegroup')
            ->where('buyerid', $maxId)
            ->delete();
        // insert multiple purchase groups
        $fruits = $request->input('purgroup', []);
        foreach ($fruits as $fruit) {
            $group = PurchaseGroup::where('description', $fruit)->first();

            $check= DB::table( 'buyer_purchasegroup' )->where( 'buyerid','!=', $maxId)->where( 'groupName', $group?->groupName)->count();
            if($check>0)
            {
                return redirect()->back()->with('error', "Group {$group?->groupName} already assigned other buyers!");
            }

            DB::table('buyer_purchasegroup')->insert([
                'buyerid'     => $maxId,
                'description' => $fruit,
                'groupName'   => $group?->groupName,
            ]);
        }
        $list =  DB::table('buyer_purchasegroup')->where('buyerid', $maxId)->orderBy('id', 'asc')->get();
        $values = [];
        foreach ($list as $row) {
            $values[] = $row->description; // change to your column name
        }

        $commaSeparated = implode(',', $values);


        $Users = new Buyer();
        $Users::where('id',$editid)->update(['file' => $commaSeparated,'buyer_id' => $request->vendorcode, 'username' => $request->username,'email' => $request->email,
            'hashval' => $request->pw,'status' => $request->status,'password' => Hash::make($request->pw)]);


        return redirect('admin/buyerusers');
    }


    public function authenticate(Request $request)
    {
        // 1. Check if admin exists and is active
        $admin = Admin::where('status', '1')
            ->where('email', trim($request->email))
            ->first();

        if (!$admin) {
            $this->helper->one_time_message('danger', 'You are Blocked.');
            return redirect('admin/login');
        }

        // 2. Attempt login using admin guard
        if (Auth::guard('admin')->attempt([
            'email' => trim($request->email),
            'password' => trim($request->password)
        ])) {
            $adminId = Auth::guard('admin')->id();

            // 3. Load admin user from DB
            $adminUser = DB::table('users')->where('id', $adminId)->first();

            // 4. Double-check password hash (extra validation)
            if ($adminUser && Hash::check($request->password, $adminUser->password)) {
                // Store admin id in session
                session()->put('admin_id', $adminUser->id);

                // 5. Generate OTP and save in DB
                $otp = rand(100000, 999999);
                Admin::where('id', $adminUser->id)->update(['email_verified_at' => $otp]);

                // Send OTP email
                Mail::to($request->email)->send(new OtpMail($otp, $request->username));

                return redirect()->intended('admin/checkotp');
            }

            $this->helper->one_time_message('danger', 'Invalid password.');
            return redirect('admin/login');
        }
    }
    public function checkotp()
    {

        return view('admink.checkotp');
    }
        public function otpcheck(Request $request )
    {
        $otp = trim($_REQUEST['otp']);//echo session()->get('admin_id');exit();
        $existingotp =Admin::where( 'id', session()->get('admin_id') )->first()->email_verified_at;
        if($otp==$existingotp)
        {
            return redirect('admin/dashboard');
        }else{
            $this->helper->one_time_message('danger', 'Invalid OTP');
            return view('admin.otpcheck');
        }
        return view('admin.checkotp');
    }


    public function logout()
    {
        Auth::guard('admin')->logout();
        session()->invalidate();
        session()->regenerateToken();
        session_abort();
        Session::flush();
        return redirect('admin/login');
    }
    public function dashboard(Request $request )
    {
        $adminid=Auth::guard('admin')->id();
        //1st
        $totpo = DB::table('purchase_orders')->distinct('number')->count('number');
        $totpovalue = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_orders.number', '=', 'purchase_order_items.purchase_order_number')

            ->select(DB::raw('SUM(purchase_order_items.openQty * purchase_order_items.net_price) as total'))
            ->value('total');
        //2nd
        $poackpending= DB::table( 'purchase_orders' )->where( 'po_acknowledge_date','')->count();
        $poackpendingvalue = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_orders.number', '=', 'purchase_order_items.purchase_order_number')

            ->where( 'purchase_orders.po_acknowledge_date','') ->sum('purchase_order_items.ass_value');
        //3rd
        $podeliverypending= DB::table( 'purchase_orders' )->where( 'notifytobuyer','0')->count();
        $podeliverypendingvalue = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_orders.number', '=', 'purchase_order_items.purchase_order_number')
           ->where( 'purchase_orders.notifytobuyer','0')
            ->sum('purchase_order_items.ass_value');
        //4th
        $pendingwithbuyer= DB::table( 'purchase_orders' )->where( 'notifytobuyer','0')->count();
        $pendingwithbuyervalue = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_orders.number', '=', 'purchase_order_items.purchase_order_number')
            ->where( 'purchase_orders.notifytobuyer','0')
            ->sum('purchase_order_items.ass_value');

        //5th
        $pendingasnrequest= DB::table( 'mdr_asn' )->where( 'notifytobuyer','0')->count();
        $pendingasnrequestvalue = DB::table('mdr_asn')
            ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
            ->where( 'mdr_asn.notifytobuyer','0')
            ->select(DB::raw('SUM(mdr_asn_items.schd_qty *  mdr_asn_items.item_unit_price) as total'))
            ->value('total');
        if($pendingasnrequest==0){$pendingasnrequestvalue =0;}

        //6th
        $pocompleted= DB::table( 'purchase_orders' )->where( 'notifyconfirmtovendor','1')->count();
        $pocompletedvalue = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_orders.number', '=', 'purchase_order_items.purchase_order_number')
            ->where( 'purchase_orders.notifyconfirmtovendor','1')
            ->sum('purchase_order_items.ass_value');

        //7th
        $completedasn= DB::table( 'mdr_asn' )->where( 'notifyconfirmtovendor','1')->count();
        $completedasnvalue = DB::table('mdr_asn')
            ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
            ->where( 'notifyconfirmtovendor','1')
            ->select(DB::raw('SUM(mdr_asn_items.schd_qty *  mdr_asn_items.item_unit_price) as total'))
            ->value('total');
        if($completedasn==0){$completedasnvalue =0;}

        //8th
        $pendingasnwithvendor=  DB::table( 'mdr_asn' )->where( 'notifytovendor','0')->count();
        $pendingasnwithvendorvalue = DB::table('mdr_asn')
            ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
           ->where( 'mdr_asn.notifytovendor','0')
            ->select(DB::raw('SUM(mdr_asn_items.schd_qty *  mdr_asn_items.item_unit_price) as total'))
            ->value('total');
        if($pendingasnwithvendor==0){$pendingasnwithvendorvalue =0;}

        $announcelist= Announcement::where('last_date', '>=', date('Y-m-d'))
            ->orderBy('id', 'desc')
            ->get();
        return view('admink.dashboard', compact('totpo','totpovalue','announcelist','poackpending','poackpendingvalue',
            'podeliverypending','podeliverypendingvalue','pocompleted','pocompletedvalue','pendingwithbuyer','pendingwithbuyervalue',
            'pendingasnrequest','pendingasnrequestvalue','completedasn','completedasnvalue','pendingasnwithvendor','pendingasnwithvendorvalue'));

    }

    public function postatus(Request $request)
    {

        $admin=Auth::guard('admin')->id();
        $type=$request['type'];$i=1;

        if($type=='totalpo'){
            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            $status="Total Purchase Order";}

        if($type=='pendingpoack'){
            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
                ->where( 'purchase_orders.po_acknowledge_date','')
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            $status="Pending For Acknowledgement";}


        if($type=='pendingpodel'){
            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
                ->where( 'purchase_orders.notifytobuyer','0')
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            $status="Pending For Delivery";}


        if($type=='pendingwithbuyer'){
            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
                ->where( 'purchase_orders.notifytobuyer','0')
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            $status="Pending With Buyer";}

        if($type=='completedpo'){
            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            $status="Completed POs";}

        return view('admink.postatus', compact('recordlist','i','status'));

    }
    public function asnstatus(Request $request)
    {

        $adminid=Auth::guard('admin')->id();

        $type=$request['type'];$i=1;




        if($type=='pendingasnrequest'){
            $recordlist = DB::table('mdr_asn')
                ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
                ->where( 'mdr_asn.notifytobuyer','0')
                ->groupBy('mdr_asn.mdr_po_no')
                ->orderBy('mdr_asn.id', 'desc')
                ->get();
            $status="Pending ASN Request";}



        if($type=='completedasn'){
            $recordlist = DB::table('mdr_asn')
                ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
                ->where( 'notifyconfirmtovendor','1')
                ->groupBy('mdr_asn.mdr_po_no')
                ->orderBy('mdr_asn.id', 'desc')
                ->get();
            $status="Completed ASNs";}

        if($type=='pendingasnwithvendor'){
            $recordlist =DB::table('mdr_asn')
                ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
               ->where( 'mdr_asn.notifytovendor','0')
                ->groupBy('mdr_asn.mdr_po_no')
                ->orderBy('mdr_asn.id', 'desc')
                ->get();
            $status="Pending ASN With Vendor";}





        return view('admink.asnstatus', compact('recordlist','i','status'));

    }
    public function viewpo(Request $request )
    {


        $pono =trim( $_REQUEST['pono']);
        $vendorid=DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->vendor_id;

        $vendor_code = DB::table( 'vendor_users' )->where( 'vendor_id', $vendorid )->first()->vendor_id;
        $vendor_name = DB::table( 'vendor_users' )->where( 'vendor_id', $vendorid )->first()->username;
        $po_acknowledge_date = DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'vendor_id', $vendorid )->first()->po_acknowledge_date;
        $po_notifytobuyer = DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'vendor_id', $vendorid )->first()->notifytobuyer;
        $incoTerm = DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->incoTerm;
        $potext = DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->POText;
        $incodesc = DB::table( 'purchase_order_items' )->where( 'purchase_order_number', $pono )->first()->inco_term_code ;
        $address =  DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'vendor_id', $vendorid )->first()->suppAddress;
        $buyeremail =  DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'vendor_id', $vendorid )->first()->buyerEmailID;
        $buyername =  DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'vendor_id', $vendorid )->first()->buyerName ;
        $plant =DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'vendor_id', $vendorid )->first()->plantCode ;
        $buyer_code =DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'vendor_id', $vendorid )->first()->purchase_group;
        $amendmentHistory =  DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'vendor_id', $vendorid )->first()->amendmentHistory;
        $porecstatus = PoMaterialReceiptStatus::where( 'pono', $pono )->orderBy('id', 'desc')->get();
        $subconrma = PurchaseOrderItems::where( 'purchase_order_number', $pono )->orderBy('id', 'desc')->get();

        $itemlist = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_number', '=', 'purchase_orders.number')
            // ->join('purchase_orders', 'purchase_order_items.poVersion', '=', 'purchase_orders.poVersion')
            ->where('purchase_orders.vendor_id', $vendorid)
            ->where('purchase_order_items.purchase_order_number', $pono)
            ->groupBy('purchase_order_items.po_item')->orderBy('purchase_order_items.id', 'asc')->get();

        $minid = PurchaseOrderItems::where( 'purchase_order_number', $pono ) ->groupBy('po_item')->min('id');
        $poitemno = PurchaseOrderItems::where( 'purchase_order_number', $pono )->where( 'id', $minid )->first()->po_item;
        $i=1;
        $validity_date = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            // ->join('purchase_orders', 'purchase_order_items.poVersion', '=', 'purchase_orders.poVersion')
            ->where('purchase_order_items.purchase_order_number', $pono)
            ->first()->validity_date;
        $paymenttermcode = DB::table('purchase_orders')

            ->where('number', $pono)
            ->first()->termsOfPaymentId;
        $paymenttermdesc= DB::table('purchase_orders')

            ->where('number', $pono)
            ->first()->payment_term_code ;
        $currency_code = DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'vendor_id', $vendorid )->first()->currency_code;
        $buyerid = DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'vendor_id', $vendorid )->first()->buyer_location_id;


        $buyer_description = 'test';
        $buyer_email =DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->buyerEmailID ;
        $fromaddname = DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->suppName;
        $fromadd = DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->suppAddress;


        $base_povalue = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->sum('ass_value');
        $sumpoqty = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->sum('po_quantity');
        $openqty = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->first()->openQty;
        $pendingvalue=$base_povalue/$sumpoqty*$openqty;

        $tax_value = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->sum('taxper');
        $duty_value = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->sum('dutyper');
        $pagelist2 = DB::table('purchase_order_items')->where('purchase_order_number', $pono)->paginate(1)->appends(['pono' => $pono]);
        $deliveredqty = DB::table('purchase_order_items')->where('purchase_order_number', $pono)->sum('quantity')-DB::table('purchase_order_items')->where('purchase_order_number', $pono)->first()->openQty ;

        return view('admink.viewpo', compact('pono','pendingvalue','potext','deliveredqty','duty_value','subconrma','buyeremail','buyername','amendmentHistory','address','porecstatus','po_notifytobuyer','pagelist2','poitemno','po_acknowledge_date','vendor_code','vendor_name','base_povalue','tax_value','fromaddname','fromadd','plant','buyer_code','buyer_description','buyer_email','paymenttermcode','paymenttermdesc','currency_code','pono','incoTerm','vendorid','itemlist','i','incodesc','validity_date'));
    }
    public function showmaterialdetails( Request $request ) {
        $po_item=  $_REQUEST[ 'po_item' ];$pono=  $_REQUEST[ 'pono' ];
        $pocurrentstatus = DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->status;
        $mat_code = DB::table( 'purchase_order_items' )->where( 'po_item', $po_item )->first()->material_code;
        $mat_text = DB::table( 'purchase_order_items' )->where( 'po_item', $po_item )->first()->shor_text;
        $clist = DB::table('purchase_order_items')->where( 'po_item', $po_item )->where('purchase_order_number', $pono)->orderBy('id', 'asc')->get();
        $i=1;


        $output = "";
        foreach ($clist as $list) {
            $x=($list->po_quantity)-($list->grn_quantity);
            $pid=$list->id;
            $deliveryline = DB::table( 'purchase_order_items_update' )->where( 'pid', $pid)->count();
            $deliverylineopenstatus = DB::table( 'purchase_order_items_update' )->where( 'pid', $pid)->where( 'status', '0')->count();
            $deliverylineclosedstatus = DB::table( 'purchase_order_items_update' )->where( 'pid', $pid)->where( 'status', '1')->count();
            $confirmdatecnt = DB::table( 'purchase_order_items_update' )->where( 'pid', $pid)->where( 'status', '1')->count();
            if($confirmdatecnt ==0 )
            {$confirm_date ="";}else{$confirm_date = DB::table( 'purchase_order_items_update' )->where( 'pid', $pid)->where( 'status', '1')->first()->confirm_date;
            }
            $cnt = Po_history::where( 'pid', $pid )->where('purchase_order_number', $pono)->where('user', 'Supplier.png')->count();
            if($cnt>0)
            {
                $maxId = DB::table('po_history')->where( 'pid', $pid )->where( 'user', 'Supplier.png' )->max('id');
                $vqty = DB::table( 'purchase_order_items_update' )->where( 'pid', $pid )->sum('delivery_qty');
                $vdate = DB::table( 'po_history' )->where( 'id', $maxId )->first()->delivery_date;
            }else{$vqty = '0';$vdate = "";}
            $cnt1 = Po_history::where( 'pid', $pid )->where('purchase_order_number', $pono)->where('user', 'Buyer.png')->count();
            if($cnt1>0)
            {
                $maxId = DB::table('po_history')->where( 'pid', $pid )->where( 'user', 'Buyer.png' )->max('id');
                $bqty = DB::table( 'purchase_order_items_update' )->where( 'pid', $pid )->sum('buyer_delivery_qty');
                $bdate = DB::table( 'po_history' )->where( 'id', $maxId )->first()->buyer_delivery_date;
                $bcomments = DB::table( 'po_history' )->where( 'id', $maxId )->first()->buyer_comments;
                $bstatus = DB::table( 'po_history' )->where( 'id', $maxId )->first()->status;
                if( $bstatus =="0"){$status="Open";}else{$status="Closed";}
            }else{$bqty = '0';$bdate = "";$bcomments = "";$status="Open";}

            $output .= '<tr><td>';
            $cnta = Po_history::where( 'pid', $pid )->where('purchase_order_number', $pono)->where('user', 'Supplier.png')->count();
            $cntb = Po_history::where( 'pid', $pid )->where('purchase_order_number', $pono)->where('user', 'Supplier.png')->where('status', '0')->count();
            if($cnta==0 ||$cntb == 0 ) {
                $output .= '';
            }else{
                $output .= '';

            }
            $output .= '</td><td><font color="blue">'.$list->po_item.'</font></td>';
            $output .= '<td>'.$pocurrentstatus.'</td>';
            if($deliveryline>$deliverylineclosedstatus || $deliveryline==0){$output .= '<td><font color="#ff8c00">Open</font></td>';  }
            else{ $output .= '<td><font color="green">Closed</font></td>'; }
            $output .= '<td>' . $list->material_code . '</td><td>' . $list->shor_text . '</td><td>' . $list->po_item_schedule  . '</td>';
            $output .= '<td>' . $list->delivery_date.'</td><td>' . $list->consolid_delivery_date .'</td><td>' . $confirm_date .'</td><td>' . $list->po_quantity .'</td>';
            $output .= '<td>'.$list->openQty.'</td><td>' . $list->grn_quantity.'</td><td>' . $list->asn_quantity.'</td><td>'.$vqty.'</td><td>'.$vdate.'</td><td>'.$bqty.'</td><td>'.$bdate.'</td>';

            $output .= '</tr>';
        }

        $matlist = DB::table('pomaterialreceiptstatus')->where( 'poLineItem', $po_item )->where('pono', $pono)->where('dataCategory', 'R')->orderBy('id', 'asc')->get();

        $output1 = "";
        foreach ($matlist as $list) {

            $batchno  = DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->batchno ;
            $despatchReference   = DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->despatchReference  ;
            $dateOfSupply  = DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->dateOfSupply  ;
            $uom = DB::table('purchase_order_items')->where( 'po_item', $po_item )->where('purchase_order_number', $pono)->first()->uom  ;
            $output1 .= '<tr><td><font color="blue">'.$list->poLineItem.'</font></td><td>' . $list->matericalCode . '</td><td>' . $list->matericalDesc . '</td><td>' . $uom  . '</td>';
            $output1 .= '<td>' . $list->grnQty.'</td><td>'.$dateOfSupply.'</td><td>'.$batchno.'</td><td>'.$despatchReference .'</td>';
        }

        $matlist1 = DB::table('pomaterialreceiptstatus')->where( 'poLineItem', $po_item )->where('pono', $pono)->where('dataCategory', 'S')->orderBy('id', 'asc')->get();
        $output2 = "";
        foreach ($matlist1 as $list1) {
            $output2 .= '<tr><td><font color="blue">'.$list1->InvoiceReference.'</font></td><td>' . $list1->grnNo . '</td><td>' . $list1->grnDate . '</td><td>' . $list1->grnQty . '</td><td>' .$list1->irDate  . '</td>';
            $output2 .= '<td>' . $list1->advancePaymentDate.'</td><td>'.$list1->advancePaymentValue.'</td><td>'.$list1->advancePaymentReference.'</td>';
        }

        return $output.'qq'.$output1.'qq'.$output2.'qq'.$po_item.' '.$mat_code.','.$mat_text;
    }
    public function viewmdr_asn(Request $request )
    {
//        $mdrno =trim( $_REQUEST['mdrno']);
//        $asnno =trim( $_REQUEST['asnno']);
        $pono =trim( $_REQUEST['pono']);
        $opencnt = Vendor_asn_history::where( 'pono',$pono)->where( 'status','0')->count();
        $closedcnt = Vendor_asn_history::where( 'pono',$pono)->where( 'status','1')->count();
        $pocheck = DB::table( 'mdr_asn_items' )->where( 'mdr_po_no', $pono )->where( 'buyer_accepted','In Progress')->count();
        $po_acknowledge_date = DB::table( 'mdr_asn' )->where( 'mdr_po_no', $pono )->first()->po_acknowledge_date;
        $po_notifytovendor = DB::table( 'mdr_asn' )->where( 'mdr_po_no', $pono )->first()->notifytovendor;
        $po_notifytoconfirm = DB::table( 'mdr_asn' )->where( 'mdr_po_no', $pono )->first()->notifyconfirmtovendor ;
        $ackdate = DB::table( 'mdr_asn' )->where( 'mdr_po_no', $pono )->first()->po_acknowledge_date;

       $vendorid=DB::table( 'mdr_asn' )->where( 'mdr_po_no', $pono )->first()->vendor_id;$i=1;
        $recordlist = MDR_Asn_items::where( 'mdr_po_no', $pono )->groupBy('mdr_po_no')->orderBy('id', 'asc')->get();
        // dd($itemlist);

        $cnt = Mdr_Attachments::where( 'pono', $pono )->count();
        if($cnt>0)
        {
            $invnos = DB::table( 'mdr_attach' )->where( 'pono', $pono )->first()->invnos;
            $invdts = DB::table( 'mdr_attach' )->where( 'pono', $pono )->first()->invdts;
            $awbno = DB::table( 'mdr_attach' )->where( 'pono', $pono )->first()->awbno;
            $awbdt = DB::table( 'mdr_attach' )->where( 'pono', $pono )->first()->awbdt;
            $freightname =DB::table( 'mdr_attach' )->where( 'pono', $pono )->first()->freightname;
            $shipmentdt = DB::table( 'mdr_attach' )->where( 'pono', $pono )->first()->shipmentdt;
            $awb = DB::table( 'mdr_attach' )->where( 'pono', $pono )->first()->awb;
            $inv = DB::table( 'mdr_attach' )->where( 'pono', $pono )->first()->invoice;
            $coc = DB::table( 'mdr_attach' )->where( 'pono', $pono )->first()->coc;
            $packing = DB::table( 'mdr_attach' )->where( 'pono', $pono )->first()->packing;
            $other = DB::table( 'mdr_attach' )->where( 'pono', $pono )->first()->other;
        }else{$invnos ="";$invdts ="";$awbno ="";$awbdt ="";$freightname ="";$shipmentdt = "";$awb = "";$inv = ""; $coc = "";$packing = "";$other = "";}
        return view('admink.viewmdr_asn', compact('pocheck','ackdate','po_notifytoconfirm','po_notifytovendor','po_acknowledge_date','recordlist','pono','i','opencnt','closedcnt','invnos','invdts','awbno','awbdt','freightname','shipmentdt','awb','inv','coc','packing','other'));
    }
    public function poasndetails( Request $request ) {
        $pono=  $_REQUEST[ 'value' ];

        $clist = DB::table('mdr_asn_items')->where( 'mdr_po_no', $pono )->orderBy('id', 'asc')->get();
        $i=1;
        $output = "";$tomorrow = date('Y-m-d', strtotime('+1 day'));
        $output .= '<table style="bordor=1;"  class="table table-striped table-bordered" cellspacing="0" width="100%">
        <thead>
          <tr>

            <th style="width:3%;"></th>
            <th >PO&nbsp;Number</th>
            <th >PO&nbsp;Acknowledge&nbsp;Date</th>
            <th >Purchase&nbsp;Doc.&nbsp;Item</th>
            <th >Schd&nbsp;Line</th>
            <th >Material</th>
            <th >Material&nbsp;Desc</th>
            <th >UOM</th>
            <th >Delivery&nbsp;Date</th>
            <th >Weekly&nbsp;Consolidated&nbsp;Date</th>
            <th>Schd&nbsp;Qty</th>
            <th>Delivered&nbsp;Qty</th>
            <th>Buyer&nbsp;MDR&nbsp;Qty</th>
            <th>Vendor&nbsp;Asn&nbsp;Qty</th>
            <th>Buyer&nbsp;Accepted</th>
            <th>Total&nbsp;Schd&nbsp;Qty</th>
            <th>Vendor&nbsp;Proposed&nbsp;Qty</th>
            <th>Vendor&nbsp;Proposed&nbsp;Date</th>
            <th>Buyer&nbsp;Proposed&nbsp;Qty</th>
            <th>Buyer&nbsp;Proposed&nbsp;Date</th>
            <th>Confirm&nbsp;Date</th>

          </tr>
        </thead>
        <tbody>';
        foreach ($clist as $list) {
            $historyid=$list->id;
            $confirm_date = DB::table( 'mdr_asn_items' )->where( 'id', $historyid )->first()->confirm_date;
            if($confirm_date=="0000-00-00") {
                $output .= '<tr data-id="' . $list->id . ' "><td> </td>';
                $output .= '<td style="color:blue;"> ' . $list->mdr_po_no . '</td>';
                $output .= '<td> ' . $list->po_acknowledge_date . '</td>';
                $output .= '<td>' . $list->purchase_doc_item . '</td>';
                $output .= '<td> ' . $i++ . '</td>';
                $output .= '<td> ' . $list->material . '</td>';
                $output .= '<td>' . $list->material_desc . '</td>';
                $output .= '<td>' . $list->uom . '</td>';
                $output .= '<td>' . $list->delivery_date . '</td>';
                $output .= '<td>' . $list->weekly_consolidated_date . '</td>';
                $output .= '<td>' . $list->schd_qty . '</td>';
                $output .= '<td>' . $list->delivered_qty . '</td>';
                $output .= '<td>' . $list->buyer_mdr_qty . '</td>';
                $output .= '<td>' . $list->vendor_proposed_qty . '</td>';
                $output .= '<td>' . $list->buyer_accepted . '</td>';
                $output .= '<td>' . $list->schd_qty . '</td>';
                $output .= '<td>' . $list->vendor_proposed_qty . '</td>';
                $output .= '<td>' . $list->vendor_proposed_date . '</td>';

                $output .= '<td colspan="2">';
                if($list->vendor_proposed_qty>0) {
                    $output .= '<input type="text"   class="buyer-qty" value="' . $list->buyer_proposed_qty . '" style="width: 70px;" />';
                    $output .= '
    <input type="hidden" class="buyer-id" value="' . $list->id . '" />

    <input type="date" class="buyer-date" value="' . $list->buyer_proposed_date . '" min="' . $tomorrow . '" style="width: 140px;" />

    &nbsp;<br><br>

    <textarea required class="form-control vendor-message" rows="3" placeholder="Type your message..."></textarea>
    &nbsp;&nbsp;<br>

    <button type="button" class="btn btn-sm btn-success save-row">Save</button>
    <button type="button" value="' . $list->id . '" onclick="showhistory(this.value)" class="btn btn-primary">Show History</button>
    <button class="btn btn-info" value="' . $list->id . '" onclick="confirmthis(this.value)">Confirm</button>';
                }
                $output .= '</td>';
                $output .= '<td>' . $list->confirm_date . '</td>';
                $output .= '</tr>';
            }else{
                $output .= '<tr data-id="' . $list->id . ' "><td> </td>';
                $output .= '<td style="color:blue;"> ' . $list->mdr_po_no . '</td>';
                $output .= '<td> ' . $list->po_acknowledge_date . '</td>';
                $output .= '<td>' . $list->purchase_doc_item . '</td>';
                $output .= '<td> ' . $i++ . '</td>';
                $output .= '<td> ' . $list->material . '</td>';
                $output .= '<td>' . $list->material_desc . '</td>';
                $output .= '<td>' . $list->uom . '</td>';
                $output .= '<td>' . $list->delivery_date . '</td>';
                $output .= '<td>' . $list->weekly_consolidated_date . '</td>';
                $output .= '<td>' . $list->schd_qty . '</td>';
                $output .= '<td>' . $list->delivered_qty . '</td>';
                $output .= '<td>' . $list->buyer_mdr_qty . '</td>';
                $output .= '<td>' . $list->vendor_proposed_qty . '</td>';
                $output .= '<td>' . $list->buyer_accepted . '</td>';
                $output .= '<td>' . $list->schd_qty . '</td>';
                $output .= '<td>' . $list->vendor_proposed_qty . '</td>';
                $output .= '<td>' . $list->vendor_proposed_date  ;
                $output .= '<td colspan="2">';
                if($list->vendor_proposed_qty>0) {
                    $output .= '<input type="text" readonly   value="' . $list->buyer_proposed_qty . '" style="width: 70px;" />';
                    $output .= '<input type="date"  readonly value="' . $list->buyer_proposed_date . '"  style="width: 140px;" />
                            <button type="button" value="' . $list->id . '" onclick="showhistory(this.value)" class="btn btn-primary" >Show History</button>';
                }
                $output .= '</td>';
                $output .= '<td>' . $list->confirm_date . '</td>';
                $output .= '</tr>';
            }

        }

        $output .= '</tbody></table>';
        return $output;
    }


    public function qa()
    {
        $apikey = DB::table( 'qasetting' )->where( 'id', '1' )->first()->apikey;
        $qaurl = DB::table( 'qasetting' )->where( 'id', '1' )->first()->qaurl;
        $recordlist= Qasetting::orderBy('id', 'desc')->get();$i=1;$editid=0;
        return view('admink.qa', compact('i','recordlist','editid','apikey','qaurl'));
    }
    public function qaedit(Request $request)
    {
        $editid=$_REQUEST['id'];
        $apikey = DB::table( 'qasetting' )->where( 'id', $editid )->first()->apikey;
        $qaurl = DB::table( 'qasetting' )->where( 'id', $editid )->first()->qaurl;
        $recordlist= Qasetting::orderBy('id', 'desc')->get();$i=1;
        return view('admink.qa', compact('i','editid','recordlist','apikey','qaurl'));
    }
    public function editqa(Request $request)
    {
        $editid=$_REQUEST['editid'];
        $rules = array(
            'apikey'      => 'required',
            'qaurl'       => 'required',

        );

        $fieldNames = array(
            'apikey'          => 'Api Key',
            'qaurl'          => 'Qa Url',
        );

        $validator = Validator::make($request->all(), $rules);
        $validator->setAttributeNames($fieldNames);

        if ($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }
        else {


            $Users = new Qasetting();
            $Users::where('id', $editid)->update(['apikey' => $request->apikey, 'qaurl' => $request->qaurl]);
        }

        $apikey = DB::table( 'qasetting' )->where( 'id', '1' )->first()->apikey;
        $qaurl = DB::table( 'qasetting' )->where( 'id', '1' )->first()->qaurl;
        $recordlist= Qasetting::orderBy('id', 'desc')->get();$i=1;$editid=0;
        return view('admink.qa', compact('i','recordlist','editid','apikey','qaurl'));
    }

}
