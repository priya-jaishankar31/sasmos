<?php

namespace App\Http\Controllers\Vendor;

//require 'vendor/autoload.php';
use App\Models\MDR_Asn_items;
use Faker\Provider\Company;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;
use App\Models\Vendor;
use App\Models\Vendors;
use App\Models\RoleAdmin;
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
use Illuminate\Support\Carbon;
use Illuminate\Support\Arr;
use GuzzleHttp\Client;
use App\Models\Announcement;
use DateTime;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VendorAsnExport;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use App\Mail\PoVendorNotifyToBuyer;

class VendorController extends Controller
{
    protected $helper;

    public function __construct()
    {
        $this->helper = new Common;
    }


    public function authenticate(Request $request)
    {
        // 1. Check vendor status
        $vendor = Vendor::where('username', $request->username)
            ->where('email', $request->email)
            ->where('status', 'Active')
            ->first();

        if (!$vendor) {
            $this->helper->one_time_message('danger', 'You are Blocked.');
            return redirect('vendor/login');
        }

        // 2. Attempt login via vendor guard
        if (Auth::guard('vendor')->attempt([
            'username' => trim($request->username),
            'password' => trim($request->password)
        ])) {
            $vendorUser = DB::table('vendor_users')
                ->where('username', $request->username)
                ->first();

            // 3. Validate password hash as a safeguard
            if ($vendorUser && Hash::check($request->password, $vendorUser->password)) {
                // Store vendor_id in session
                session()->put('vendor_id', $vendorUser->vendor_id);

                // 4. Generate OTP and save in DB
                $otp = rand(100000, 999999);
                Vendor::where('vendor_id', $vendorUser->vendor_id)
                    ->update(['last_login' => $otp]);

                // Send OTP email
                Mail::to($request->email)->send(new OtpMail($otp, $request->username));

                return redirect()->intended('vendor/checkotp');
            }

            $this->helper->one_time_message('danger', 'Invalid password.');
            return redirect('vendor/login');
        }

        // 6. Authentication failed
        $this->helper->one_time_message('danger', 'Please check your Username/Password');
        return redirect('vendor/login');
    }


    //Acknowledge Email
    public function updatepo(Request $request)
    {
        $pono =  $_REQUEST['pono'];

        $Purchaseorders = new purchaseorders();
        $Purchaseorders::where('number', $pono)->update(['po_acknowledge_date' => date('Y-m-d'), 'status' => 'PO Acknowledged By Vendor', 'modified' => date("Y-m-d H:i:s"),]);


        $vendorauthid = Auth::guard('vendor')->id();
        $vendorcode = DB::table('vendor_users')->where('id', Auth::guard('vendor')->id())->first()->vendor_id;
        $po = PurchaseOrders::where('vendor_id', $vendorcode)->where('number', $pono)->first(); // adjust query to match your schema
        $poItems = PurchaseOrders::where('vendor_id', $vendorcode)->where('number', $pono)->orderBy('id', 'asc')->get();
        if ($po) {
            // Send mail to Buyer
            Mail::send('vendor.emails.poackfromvendortobuyer', [
                'username' => $po->buyerName,
                'poItems'  => $poItems,
            ], function ($mail) use ($po) {
                $mail->to($po->buyerEmailID)->subject('Purchase Order is ACKNOWLEDGED');
            });
        }
        return "ok";
    }
    // Send po notify mail to Buyer PO
    public function notifytobuyer(Request $request)
    {
        $pono = $request->input('pono');
        $vendorauthid = Auth::guard('vendor')->id();
        $vendorcode = DB::table('vendor_users')->where('id', Auth::guard('vendor')->id())->first()->vendor_id;

        // Update Purchase Orders
        $Purchaseorders = new purchaseorders();
        $Purchaseorders::where('vendor_id', $vendorcode)->where('number', $pono)->update(['notifytobuyer' => '1', 'notifytovendor' => '0', 'status' => 'Buyer to Confirm / Accept PO Delivery Date']);

        $po = PurchaseOrders::where('vendor_id', $vendorcode)->where('number', $pono)->first(); // adjust query to match your schema
        $poItems = PurchaseOrders::where('vendor_id', $vendorcode)->where('number', $pono)->orderBy('id', 'asc')->get();
        if ($po) {
            // Send mail to Buyer PO
            Mail::send('vendor.emails.povendornotifytobuyer', [
                'username' => $po->buyerName,
                'poItems'  => $poItems,
            ], function ($mail) use ($po) {
                $mail->to($po->buyerEmailID)->subject('Purchase Order is CONFIRMED for DELIVERY DATES');
            });
        }

        return "ok";
    }
    // Send mail mdr notify to Buyer MDR
    public function mdrnotifytobuyer(Request $request)
    {
        $pono =  $_REQUEST['pono'];
        $vendorauthid = Auth::guard('vendor')->id();
        $vendorcode = DB::table('vendor_users')->where('id', Auth::guard('vendor')->id())->first()->vendor_id;
        $vendoremail = DB::table('vendor_users')->where('id', Auth::guard('vendor')->id())->first()->email;
        $mdrno = DB::table('mdr_asn')->where('vendor_id', $vendorcode)->where('mdr_po_no', $pono)->first()->mdr_no;

        // Update MDR
        $Mdrasn = new MDR_Asn();
        $Mdrasn::where('mdr_po_no', $pono)->where('vendor_id', $vendorcode)->where('mdr_no', $mdrno)->update(['notifytobuyer' => '1', 'notifytovendor' => '0']);
        $poItems = MDR_Asn::where('vendor_id', $vendorcode)->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->orderBy('id', 'asc')->get();

        $po = MDR_Asn::where('vendor_id', $vendorcode)->where('mdr_po_no', $pono)->first(); // adjust query to match your schema
        if ($po) {
            // Send mail to Buyer MDR
            Mail::send('vendor.emails.mdrvendornotifytobuyer', [
                'username' => $po->mdr_buyer_name,
                'poItems'  => $poItems,
                'vendoremail'  => $vendoremail,
            ], function ($mail) use ($po) {
                $mail->to($po->mdr_buyer_mailid)->subject('Material Despatch Request (MDR) is Reviewed for Quantity and Dates');
            });
        }

        return "ok";
    }
    public function login()
    {
        Auth::guard('vendor')->logout();
        session_abort();
        Session::flush();
        return view('vendor.login');
    }
    public function checkotp()
    {

        return view('vendor.checkotp');
    }
    public function otpcheck(Request $request)
{
    $otp = trim($request->input('otp')); // safer way to get otp

    // Get vendor using the session vendor_id
    $vendor = Vendor::where('vendor_id', session()->get('vendor_id'))->first();

    // Check if vendor exists
    if (!$vendor) {
        $this->helper->one_time_message('danger', 'Session expired or invalid vendor. Please log in again.');
        return redirect()->route('vendor.login'); // or whichever login route you use
    }

    // Compare the OTP
    if ($otp == $vendor->last_login) {
        // OTP matches → proceed
        return redirect()->route('vendor.dashboard');
    } else {
        // OTP incorrect → show message
        $this->helper->one_time_message('danger', 'Invalid OTP');
        return view('vendor.checkotp');
    }
}



    public function logout()
    {
        Auth::guard('vendor')->logout();
        session()->invalidate();
        session()->regenerateToken();
        session_abort();
        Session::flush();
        return redirect('vendor/login');
    }
    public function dashboard(Request $request)
    {
        $vendoridd = Auth::guard('vendor')->id();
        $vendorid = DB::table('vendor_users')->where('id', $vendoridd)->first()->vendor_id;
        //1st
        $totpo = DB::table('purchase_orders')->where('vendor_id', $vendorid)->distinct('number')->count('number');


        $purchaseOrders = DB::table('purchase_orders')
            ->where('openqty', '0')
            ->pluck('id');

        foreach ($purchaseOrders as $poId) {

            $items = DB::table('purchase_order_items')
                ->where('purchase_order_id', $poId)
                ->where('poItemStatus', '!=', 'D')
                ->get();

            $totalPendingValuex = 0;
            $totalValuex = 0;
            $totalqty = 0;
            $openqty = 0;
            $deliveredqty = 0;

            foreach ($items as $item) {

                // balance not used later, but keeping in case you need
                $balance = $item->quantity - $item->openQty;

                // accumulate pending value
                $totalPendingValuex += $item->openQty * $item->net_price;

                // accumulate total value
                $totalValuex += ($item->net_price / $item->rate_per_unit) * $item->quantity;

                // quantities
                $totalqty     += $item->quantity;
                $openqty      += $item->openQty;
                $deliveredqty += $item->quantity - $item->openQty;
            }

            // update purchase_orders table
            PurchaseOrders::where('id', $poId)->update([
                'pendingvalue' => $totalPendingValuex,
                'totalvalue'   => $totalValuex,
                'totalqty'     => $totalqty,
                'openqty'      => $openqty,
                'deliveredqty' => $deliveredqty,

            ]);
        }

        $totpovalue = DB::table('purchase_orders')->where('vendor_id', $vendorid)->sum('totalvalue');

        //2nd
        $poackpending = DB::table('purchase_orders')->where('vendor_id', $vendorid)->where('po_acknowledge_date', '')->count();
        $poackpendingvalue = DB::table('purchase_orders')->where('vendor_id', $vendorid)->where('po_acknowledge_date', '')->sum('totalvalue');

        //3rd
        $podeliverypendingCount = DB::table('purchase_orders')
            ->where('vendor_id', $vendorid)
            ->where('notifytobuyer', '0')
            ->groupBy('number')
            ->select('number')
            ->get()
            ->count();
        $podeliverypendingvalue = DB::table('purchase_orders')->where('vendor_id', $vendorid)->where('purchase_orders.notifytobuyer', '0')->sum('totalvalue');


        //4th
        $pendingwithbuyer = DB::table('purchase_orders')
            ->where('vendor_id', $vendorid)
            ->where('notifytobuyer', '0')
            ->groupBy('number')
            ->select('number')
            ->get()
            ->count();
        $pendingwithbuyervalue = DB::table('purchase_orders')->where('vendor_id', $vendorid)->where('purchase_orders.notifytobuyer', '0')->sum('totalvalue');

        //5th
        $pendingasnrequest =  DB::table('mdr_asn')
            ->where('vendor_id', $vendorid)
            ->where('notifytobuyer', '0')
            ->select('mdr_po_no')
            ->groupBy('mdr_po_no')
            ->get()
            ->count();
        $pendingasnrequestvalue = DB::table('mdr_asn')
            ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
            ->where('mdr_asn.vendor_id', $vendorid)->where('mdr_asn.notifytobuyer', '0')
            ->select(DB::raw('SUM(mdr_asn_items.totalvalue) as total'))
            ->value('total');
        if ($pendingasnrequest == 0) {
            $pendingasnrequestvalue = 0;
        }

        //6th
        $pocompleted = DB::table('purchase_orders')->where('vendor_id', $vendorid)->where('notifyconfirmtovendor', '1')->count();
        $pocompletedvalue = DB::table('purchase_orders')->where('vendor_id', $vendorid)->where('purchase_orders.notifyconfirmtovendor', '1')->sum('totalvalue');

        //7th
        $completedasn = DB::table('mdr_asn')->where('vendor_id', $vendorid)->where('notifyconfirmtovendor', '1')->select('mdr_po_no')
            ->groupBy('mdr_po_no')
            ->get()
            ->count();
        $completedasnvalue = DB::table('mdr_asn')
            ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
            ->where('mdr_asn.vendor_id', $vendorid)->where('notifyconfirmtovendor', '1')
            ->select(DB::raw('SUM(mdr_asn_items.totalvalue) as total'))
            ->value('total');
        if ($completedasn == 0) {
            $completedasnvalue = 0;
        }

        //8th
        $pendingasnwithvendor =  DB::table('mdr_asn')->where('vendor_id', $vendorid)->where('notifytovendor', '0')->select('mdr_po_no')
            ->groupBy('mdr_po_no')
            ->get()
            ->count();
        $pendingasnwithvendorvalue = DB::table('mdr_asn')
            ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
            ->where('mdr_asn.vendor_id', $vendorid)->where('mdr_asn.notifytovendor', '0')
            ->select(DB::raw('SUM(mdr_asn_items.totalvalue) as total'))
            ->value('total');
        if ($pendingasnwithvendor == 0) {
            $pendingasnwithvendorvalue = 0;
        }
        $announcelist = Announcement::where('last_date', '>=', date('Y-m-d'))
            ->orderBy('id', 'desc')
            ->get();
        return view('vendor.dashboard', compact(
            'totpo',
            'announcelist',
            'totpovalue',
            'poackpending',
            'poackpendingvalue',
            'podeliverypendingCount',
            'podeliverypendingvalue',
            'pocompleted',
            'pocompletedvalue',
            'pendingwithbuyer',
            'pendingwithbuyervalue',
            'pendingasnrequest',
            'pendingasnrequestvalue',
            'completedasn',
            'completedasnvalue',
            'pendingasnwithvendor',
            'pendingasnwithvendorvalue'
        ));
    }


    public function purchase_orders()
    {


        $vendoridauthid = Auth::guard('vendor')->id();
        $vendorid = DB::table('vendor_users')->where('id', $vendoridauthid)->first()->vendor_id;



        $recordlist = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
            ->where('purchase_orders.vendor_id', $vendorid)
            //                ->where(function($query) {
            //                    $query->where('purchase_order_items.po_status', 'Pending')
            //                        ->orWhere('purchase_order_items.postatus', 'Amended');
            //                })
            ->select(
                'purchase_orders.*',
                'purchase_order_items.*',
                DB::raw('SUM((purchase_order_items.openQty * purchase_order_items.net_price) / purchase_order_items.rate_per_unit) AS pending_value')
            )
            ->groupBy('purchase_orders.number')
            ->orderBy('purchase_orders.id', 'desc')
            ->orderBy('purchase_order_items.postatus', 'asc')
            ->orderBy('purchase_orders.document_date', 'desc')
            ->get();
        //dd($recordlist);


        $recordlistnew = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
            ->where('purchase_orders.vendor_id', $vendorid)
            //            ->where(function($query) {
            //                $query->where('purchase_order_items.po_status', 'Pending')
            //                    ->orWhere('purchase_order_items.postatus', 'Amended');
            //            })
            ->groupBy('purchase_orders.number')
            ->orderBy('purchase_orders.id', 'desc')
            ->orderBy('purchase_order_items.postatus', 'asc')
            ->orderBy('purchase_orders.document_date', 'desc')
            ->get();
        $materiallist = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->where('purchase_orders.vendor_id', $vendorid)
            ->groupBy('purchase_order_items.material_code')
            ->orderBy('purchase_order_items.id', 'desc')
            ->get();
        $purlist = DB::table('purchase_orders')
            ->where('purchase_orders.vendor_id', $vendorid)
            ->groupBy('purchase_orders.purorg')
            ->orderBy('purchase_orders.id', 'desc')
            ->get();
        // dd($recordlist);
        $i = 1;
        return view('vendor.purchase-orders', compact('i', 'vendorid', 'materiallist', 'purlist', 'recordlist', 'recordlistnew'));
    }


    public function purchase_orders_filter()
    {
        $vendorid = session()->get('vendor_id');
        $vendor_code = DB::table('vendor_users')->where('vendor_id', $vendorid)->first()->vendor_id;


        $i = 1;


        $materiallist = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->where('purchase_orders.vendor_id', $vendorid)
            ->groupBy('purchase_order_items.material_code')
            ->orderBy('purchase_order_items.id', 'desc')
            ->get();
        $purlist = DB::table('purchase_orders')
            ->where('purchase_orders.vendor_id', $vendorid)
            ->groupBy('purchase_orders.purorg')
            ->orderBy('purchase_orders.id', 'desc')
            ->get();
        $pono = trim($_REQUEST['pono']);


        $podateRange = trim($_REQUEST['podate']);
        $pofromdate = substr($podateRange, 0, 10);
        $potodate = substr($podateRange, 14, 25);


        $view = trim($_REQUEST['view']);

        //        $podateRangerm = trim($_REQUEST['podateRangerm']);
        //        $pormfromdate = substr($podateRangerm, 0, 10);
        //        $pormtodate = substr($podateRangerm, 14, 25);

        $dateRangeconfirm = trim($_REQUEST['dateRangeconfirm']);
        $pobuyerconfirmfromdate = substr($dateRangeconfirm, 0, 10);
        $pobuyerconfirmtodate = substr($dateRangeconfirm, 14, 25);

        $dateRangeconsolid = trim($_REQUEST['dateRangeconsolid']);
        $dateRangeconsolidfromdate = substr($dateRangeconsolid, 0, 10);
        $dateRangeconsolidtodate = substr($dateRangeconsolid, 14, 25);


        $postatus = trim($_REQUEST['postatus']);
        $category = trim($_REQUEST['category']);
        $deliveryaddress = trim($_REQUEST['deliveryaddress']);
        $materialslist = trim($_REQUEST['materials']);
        if ($pono == "") {
            $poversion = "";
        } else {
            $poversion = trim($_REQUEST['poversion']);
        }




        $query = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
            ->where('purchase_orders.vendor_id', $vendorid)
            ->select(
                'purchase_orders.*',
                'purchase_order_items.*',
                DB::raw('SUM((purchase_order_items.openQty * purchase_order_items.net_price) / purchase_order_items.rate_per_unit) AS pending_value')
            );

        if (!empty($pono)) {
            $query->where('purchase_orders.number', $pono);
            $query->where('purchase_orders.poVersion', trim($_REQUEST['poversion']));
        }
        if (!empty($pofromdate)) {
            $query->whereBetween('purchase_orders.poDate', [$pofromdate, $potodate]);
        }
        if ($view == "3month") {
            $date = new DateTime(); // current date
            $date->modify('-3 months');
            $threemonthfirstdate = $date->format('Y-m-d');
            $threemonthlastdate = date('Y-m-d');
            $query->whereBetween('purchase_orders.poDate', [$threemonthfirstdate, $threemonthlastdate]);
        }
        //        if (!empty($pormfromdate)) {
        //            $query->whereBetween('purchase_order_items.delivery_date', [$pormfromdate, $pormtodate]);
        //        }
        if (!empty($pobuyerconfirmfromdate)) {
            $query->whereBetween('purchase_order_items.confirmdate_acceptedbybuyer', [$pobuyerconfirmfromdate, $pobuyerconfirmtodate]);
        }
        if (!empty($dateRangeconsolidfromdate)) {
            $query->whereBetween('purchase_order_items.consolid_delivery_date', [$dateRangeconsolidfromdate, $dateRangeconsolidtodate]);
        }
        if (!empty($postatus)) {
            $query->where('purchase_orders.status', '=', $postatus);
        }
        if (!empty($poversion)) {
            $query->where('purchase_orders.poVersion', $poversion);
        }
        if (!empty($category)) {
            $query->where('purchase_order_items.po_item_cat', $category);
        }
        if (!empty($deliveryaddress)) {
            $query->where('purchase_orders.purorg', $deliveryaddress);
        }
        if (!empty($materialslist)) {
            $query->where('purchase_order_items.material_code', $materialslist);
        }

        $recordlist = $query
            ->groupBy('purchase_orders.number', 'purchase_orders.poVersion')
            ->orderBy('purchase_orders.id', 'desc')
            ->orderBy('purchase_order_items.postatus', 'asc')
            ->orderBy('purchase_orders.document_date', 'desc')
            ->get();

        $recordlistnew = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
            ->where('purchase_orders.vendor_id', $vendorid)
            //            ->where(function($query) {
            //                $query->where('purchase_order_items.po_status', 'Pending')
            //                    ->orWhere('purchase_order_items.postatus', 'Amended');
            //            })
            ->groupBy('purchase_orders.number')
            ->orderBy('purchase_orders.id', 'desc')
            ->orderBy('purchase_order_items.postatus', 'asc')
            ->orderBy('purchase_orders.document_date', 'desc')
            ->get();



        //dd($query->toSql(), $query->getBindings());
        // dd($recordlist);

        return view('vendor.purchase-orders-filter', compact(
            'i',
            'poversion',
            'materiallist',
            'purlist',
            'recordlistnew',
            'vendorid',
            'deliveryaddress',
            'materialslist',
            'view',
            'pono',
            'podateRange',
            'dateRangeconfirm',
            'dateRangeconsolid',
            'postatus',
            'category',
            'i',
            'recordlist'
        ));

        // return view('vendor.purchase-orders', compact('i','vendorid','recordlist'));
    }


    public function postatus(Request $request)
    {

        $vendoridauthid = Auth::guard('vendor')->id();
        $vendorid = DB::table('vendor_users')->where('id', $vendoridauthid)->first()->vendor_id;
        $type = $request['type'];
        $i = 1;

        if ($type == 'totalpo') {
            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
                ->where('purchase_orders.vendor_id', $vendorid)
                //                ->where(function($query) {
                //                    $query->where('purchase_order_items.po_status', 'Pending')
                //                        ->orWhere('purchase_order_items.postatus', 'Amended');
                //                })
                ->select(
                    'purchase_orders.*',
                    'purchase_order_items.*',
                    DB::raw('SUM((purchase_order_items.openQty * purchase_order_items.net_price) / purchase_order_items.rate_per_unit) AS pending_value')
                )
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            $status = "Total Purchase Order";
        }

        if ($type == 'pendingpoack') {
            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
                ->where('purchase_orders.vendor_id', $vendorid)
                ->where('purchase_orders.po_acknowledge_date', '')
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            $status = "Pending For Acknowledgement";
        }


        if ($type == 'pendingpodel') {

            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
                ->where('purchase_orders.vendor_id', $vendorid)
                //                ->where(function($query) {
                //                    $query->where('purchase_order_items.po_status', 'Pending')
                //                        ->orWhere('purchase_order_items.postatus', 'Amended');
                //                })
                ->where('purchase_orders.notifytobuyer', '0')
                ->select(
                    'purchase_orders.*',
                    'purchase_order_items.*',
                    DB::raw('SUM((purchase_order_items.openQty * purchase_order_items.net_price) / purchase_order_items.rate_per_unit) AS pending_value')
                )
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            //
            $status = "Pending Confirmation Date";
        }


        if ($type == 'pendingwithbuyer') {
            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
                ->where('purchase_orders.vendor_id', $vendorid)
                //                ->where(function($query) {
                //                    $query->where('purchase_order_items.po_status', 'Pending')
                //                        ->orWhere('purchase_order_items.postatus', 'Amended');
                //                })
                ->where('purchase_orders.notifytobuyer', '0')
                ->select(
                    'purchase_orders.*',
                    'purchase_order_items.*',
                    DB::raw('SUM((purchase_order_items.openQty * purchase_order_items.net_price) / purchase_order_items.rate_per_unit) AS pending_value')
                )
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            $status = "PO Pending With Buyer";
        }

        if ($type == 'completedpo') {
            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
                ->where('purchase_orders.vendor_id', $vendorid)->where('purchase_orders.notifyconfirmtovendor', '1')
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            $status = "Completed POs";
        }

        $recordlistnew = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
            ->where('purchase_orders.vendor_id', $vendorid)
            //            ->where(function($query) {
            //                $query->where('purchase_order_items.po_status', 'Pending')
            //                    ->orWhere('purchase_order_items.postatus', 'Amended');
            //            })
            ->groupBy('purchase_orders.number')
            ->orderBy('purchase_orders.id', 'desc')
            ->orderBy('purchase_order_items.postatus', 'asc')
            ->orderBy('purchase_orders.document_date', 'desc')
            ->get();
        $materiallist = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->where('purchase_orders.vendor_id', $vendorid)
            ->groupBy('purchase_order_items.material_code')
            ->orderBy('purchase_order_items.id', 'desc')
            ->get();
        $purlist = DB::table('purchase_orders')
            ->where('purchase_orders.vendor_id', $vendorid)
            ->groupBy('purchase_orders.purorg')
            ->orderBy('purchase_orders.id', 'desc')
            ->get();

        return view('vendor.postatus', compact('recordlist', 'i', 'vendorid', 'status', 'recordlistnew', 'materiallist', 'purlist'));
    }
    public function asnstatus(Request $request)
    {
        $vendoridauthid = Auth::guard('vendor')->id();
        $vendorid = DB::table('vendor_users')->where('id', $vendoridauthid)->first()->vendor_id;

        // $buyerlocationlist = BuyerLocations::orderBy('id', 'asc')->get();
        $recordlist = DB::table('mdr_asn')
            ->where('vendor_id', $vendorid)
            ->groupBy('mdr_no')
            ->orderBy('id', 'desc')
            ->get();
        $mdrplant = DB::table('mdr_asn')
            ->where('vendor_id', $vendorid)
            ->groupBy('mdr_plant')
            ->orderBy('id', 'desc')
            ->get();
        $mdr_buyer_name = DB::table('mdr_asn')
            ->where('vendor_id', $vendorid)
            ->groupBy('mdr_buyer_name')
            ->orderBy('id', 'desc')
            ->get();
        $asnno = DB::table('mdr_asn')
            ->where('vendor_id', $vendorid)->where('asn_no', '!=', '')
            ->groupBy('asn_no')
            ->orderBy('id', 'desc')
            ->get();
        //dd($recordlist);
        $i = 1;




        $type = $request['type'];
        $i = 1;




        if ($type == 'pendingasnrequest') {
            $recordlist = DB::table('mdr_asn')
                ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
                ->where('mdr_asn.vendor_id', $vendorid)->where('mdr_asn.notifytobuyer', '0')
                ->groupBy('mdr_asn.mdr_po_no')
                ->orderBy('mdr_asn.id', 'desc')
                ->get();
            $status = "Pending Material Despatch Request";
        }



        if ($type == 'completedasn') {
            $recordlist = DB::table('mdr_asn')
                ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
                ->where('mdr_asn.vendor_id', $vendorid)->where('notifyconfirmtovendor', '1')
                ->groupBy('mdr_asn.mdr_po_no')
                ->orderBy('mdr_asn.id', 'desc')
                ->get();
            $status = "Completed ASNs";
        }

        if ($type == 'pendingasnwithvendor') {
            $recordlist = DB::table('mdr_asn')
                ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
                ->where('mdr_asn.vendor_id', $vendorid)->where('mdr_asn.notifytovendor', '0')
                ->groupBy('mdr_asn.mdr_po_no')
                ->orderBy('mdr_asn.id', 'desc')
                ->get();
            $status = "Pending ASN With Vendor";
        }





        return view('vendor.asnstatus', compact('recordlist', 'i', 'vendorid', 'status', 'mdrplant', 'mdr_buyer_name', 'asnno'));
    }


    public function purchaseorder(Request $request)
    {


        $data = $request->all();

        if (empty($data) || !is_array($data)) {
            return response()->json(['error' => 'Data format error or empty data'], 400);
        }

        $batchSize = 1000; // Consider lowering to avoid memory issues
        $payloadCount = count($data);

        $successCount = 0;
        $errorCount = 0;
        $errorRows = [];

        for ($i = 0; $i < $payloadCount; $i += $batchSize) {
            $batchData = array_slice($data, $i, $batchSize);

            foreach ($batchData as $index => $row) {

                $originalDate = $row['poDate'];
                if ($originalDate != "") {
                    if (strpos($originalDate, '-') !== false) {
                        $date = DateTime::createFromFormat('d-m-Y', $originalDate);
                        $formattedDate = $date->format('Y-m-d');
                    }
                    if (strpos($originalDate, '.') !== false) {
                        $date = DateTime::createFromFormat('d.m.Y', $originalDate);
                        $formattedDate = $date->format('Y-m-d');
                    }
                } else {
                    $formattedDate = "";
                }


                try {

                    $cntt = PurchaseOrders::where('number', $row['poNo'])->where('poVersion', $row['poVersion'])->where('notifyconfirmtovendor', '=', '0')->count();
                    if ($cntt == 0) {
                        $buyerid = DB::table('buyer_purchasegroup')->where('groupName', $row['buyerCode'])->first()->buyerid ?? null;
                        $po = new PurchaseOrders();
                        $po->token = $row['token'] ?? null;
                        $po->document_date = date('Y-m-d');
                        $po->created_date = date('Y-m-d');
                        $po->buyerid =  $buyerid;
                        $po->number = $row['poNo'] ?? null;
                        $po->po_class = $row['poClass'] ?? null;
                        $po->purorg = $row['purorg'] ?? null;
                        $po->purchase_organisation_id = $row['purchaseOorganisationId'] ?? null;
                        $po->buyer_location_id = $row['buyerLocationId'] ?? null;
                        $po->vendor_id = $row['supplier'] ?? null;
                        $po->supplier = $row['supplier'] ?? null;
                        $po->supplierEmail = $row['supplierEmail'] ?? null;
                        $po->buyerCode = $row['buyerCode'] ?? null;
                        $po->company_code = $row['companyCode'] ?? null;
                        $po->company_id = $row['companyId'] ?? null;
                        $po->payment_term_code = $row['paymentTerm'] ?? null;
                        $po->terms_of_payment_id = $row['termsOfPaymentId'] ?? null;
                        $po->currency_code = $row['currency'] ?? null;
                        $po->currency_id = $row['currencyId'] ?? null;
                        $po->purchase_group = $row['purGroup'] ?? null;
                        $po->purchase_group_id = $row['purchaseGroupId'] ?? null;
                        $po->is_po_locked = 0;
                        $po->lc_mail_status = 0;
                        $po->log = 'Purchase Order updated successfully';
                        $po->communications = "";
                        $po->incoTerm = $row['incoTerm'] ?? null;
                        $po->po_acknowledge_date = null;
                        $po->notifytobuyer = 0;
                        $po->notifytovendor = 0;
                        $po->notifyconfirmtovendor = 0;
                        $po->ammendmentDate = $row['ammendmentDate'] ?? null;
                        $po->ammendmentReas = $row['ammendmentReas'] ?? null;
                        $po->POText = $row['POText'] ?? null;
                        $po->status = 'PO Acknowledgement Pending By Vendor';
                        $po->plantCode = $row['PlantCode'] ?? null;
                        $po->buyerGroupname = $row['buyerGroupname'] ?? null;
                        $po->poVersion = $row['poVersion'] ?? null;
                        $po->address = $row['address'] ?? null;
                        $po->amendmentHistory = $row['amendmentHistory'] ?? null;
                        $po->dutyPercentage = $row['dutyPercentage'] ?? null;
                        $po->dateOfSupply = $row['dateOfSupply'] ?? null;
                        $po->batchno = $row['batchno'] ?? null;
                        $po->despatchReference = $row['despatchReference'] ?? null;
                        $po->suppName = $row['suppName'] ?? null;
                        $po->suppAddress = $row['suppAddress'] ?? null;
                        $po->plantAddress = $row['plantAddress'] ?? null;
                        $po->buyerEmailID = $row['buyerEmailID'] ?? null;
                        $po->buyerName = $row['buyerName'] ?? null;
                        $po->supplier = $row['supplier'] ?? null;
                        $po->poDate = $formattedDate;
                        $po->confirmdate_acceptedbybuyer = "";
                        $po->pendingvalue  = 0;
                        $po->totalvalue  = 0;
                        $po->totalqty  = 0;
                        $po->deliveredqty  = 0;
                        $po->openqty  = 0;
                        $saved = $po->save();
                    } else {
                        $po = null;

                        $po = PurchaseOrders::where('number', $row['poNo'])
                            ->where('poVersion', $row['poVersion'])
                            ->where('notifyconfirmtovendor', '0')
                            ->first();

                        if (!$po) {
                            $po = PurchaseOrders::where('number', $row['poNo'])
                                ->where('poVersion', $row['poVersion'])
                                ->where('notifyconfirmtovendor', '1')
                                ->first();

                            if (!$po) {
                                $po = new PurchaseOrders();
                                $po->token = $row['token'] ?? null;
                                $po->document_date = date('Y-m-d');
                                $po->created_date = date('Y-m-d');
                                $po->number = $row['poNo'] ?? null;
                                $po->po_class = $row['poClass'] ?? null;
                                $po->purorg = $row['purorg'] ?? null;
                                $po->purchase_organisation_id = $row['purchaseOorganisationId'] ?? null;
                                $po->buyer_location_id = $row['buyerLocationId'] ?? null;
                                $po->vendor_id = $row['supplier'] ?? null;
                                $po->supplier = $row['supplier'] ?? null;
                                $po->supplierEmail = $row['supplierEmail'] ?? null;
                                $po->buyerCode = $row['buyerCode'] ?? null;
                                $po->company_code = $row['companyCode'] ?? null;
                                $po->company_id = $row['companyId'] ?? null;
                                $po->payment_term_code = $row['paymentTerm'] ?? null;
                                $po->terms_of_payment_id = $row['termsOfPaymentId'] ?? null;
                                $po->currency_code = $row['currency'] ?? null;
                                $po->currency_id = $row['currencyId'] ?? null;
                                $po->purchase_group = $row['purGroup'] ?? null;
                                $po->purchase_group_id = $row['purchaseGroupId'] ?? null;
                                $po->is_po_locked = 0;
                                $po->lc_mail_status = 0;
                                $po->log = 'Purchase Order updated successfully';
                                $po->communications = "";
                                $po->incoTerm = $row['incoTerm'] ?? null;
                                $po->po_acknowledge_date = null;
                                $po->notifytobuyer = 0;
                                $po->notifytovendor = 0;
                                $po->notifyconfirmtovendor = 0;
                                $po->ammendmentDate = $row['ammendmentDate'] ?? null;
                                $po->ammendmentReas = $row['ammendmentReas'] ?? null;
                                $po->POText = $row['POText'] ?? null;
                                $po->status = 'PO Acknowledgement Pending By Vendor';
                                $po->plantCode = $row['PlantCode'] ?? null;
                                $po->buyerGroupname = $row['buyerGroupname'] ?? null;
                                $po->poVersion = $row['poVersion'] ?? null;
                                $po->address = $row['address'] ?? null;
                                $po->amendmentHistory = $row['amendmentHistory'] ?? null;
                                $po->dutyPercentage = $row['dutyPercentage'] ?? null;
                                $po->dateOfSupply = $row['dateOfSupply'] ?? null;
                                $po->batchno = $row['batchno'] ?? null;
                                $po->despatchReference = $row['despatchReference'] ?? null;
                                $po->suppName = $row['suppName'] ?? null;
                                $po->suppAddress = $row['suppAddress'] ?? null;
                                $po->plantAddress = $row['plantAddress'] ?? null;
                                $po->buyerEmailID = $row['buyerEmailID'] ?? null;
                                $po->buyerName = $row['buyerName'] ?? null;
                                $po->supplier = $row['supplier'] ?? null;
                                $po->poDate = $formattedDate;
                                $po->confirmdate_acceptedbybuyer = "";
                                $po->pendingvalue  = 0;
                                $po->totalvalue  = 0;
                                $po->totalqty  = 0;
                                $po->deliveredqty  = 0;
                                $po->openqty  = 0;
                                $saved = $po->save();
                            }
                        }
                    }

                    if ($saved) {
                        $maxId = DB::table('purchase_orders')->max('id');
                        $poitems = new PurchaseOrderItems();
                        $poitems->purchase_order_id = $maxId;
                        $poitems->purchase_order_number = $row['poNo'] ?? null;
                        $poitems->token = $row['token'];
                        $poitems->sap_item_id = '0';
                        $poitems->material_division_id = $row['materialDivisionId'];
                        $poitems->material_group_id = $row['materialGroupId'];
                        $poitems->material_id = 0;
                        $poitems->material_code = $row['materialCode'];
                        $poitems->uom = $row['uom'];
                        $poitems->validity_date = (!empty($row['validityDate']) && $row['validityDate'] != '00.00.0000') ? date('Y-m-d', strtotime($row['validityDate'])) : null;
                        $poitems->conf_date = $row['confDate'];
                        $poitems->delivery_date = (!empty($row['deliveryDate']) && $row['deliveryDate'] != '00.00.0000') ? date('Y-m-d', strtotime($row['deliveryDate'])) : null;
                        $poitems->acknowledge_date = "";
                        $poitems->quantity = $row['quantity'];
                        $poitems->rate_per_unit = $row['PriceUnit'];
                        $poitems->po_quantity = $row['quantity'];
                        $poitems->scheduled_quantity = $row['quantity'];
                        $poitems->asn_quantity = "0.00";
                        $poitems->invoice_quantity = "0.00";
                        $poitems->grn_quantity = "0.00";
                        $poitems->is_item_locked = "0";
                        $poitems->is_delivery_completed = "0";
                        $poitems->is_del = "0";
                        $poitems->is_restricted = "0";
                        $poitems->po_accz_ass = $row['poAcczAss'];
                        $poitems->po_item_cat = $row['poItemCat'];
                        $poitems->postatus = $row['status'];
                        $poitems->poDoc = $row['PO_doc'];
                        $poitems->over_delivery = "0.00";
                        $poitems->under_delivery = "0.00";
                        $poitems->ex_rate = "0.00";
                        $poitems->po_value = "0.00";
                        $poitems->weeklyConsolidatedDate = $row['weeklyConsolidatedDate'] ?? '0000-00-00';
                        $poitems->net_price = $row['netPrice'];
                        $poitems->ass_value = $row['assValue'];
                        $poitems->tax_amt = $row['taxAmt'];
                        $poitems->item_amt = $row['itemAmt'];
                        $poitems->one_qty_po_value = "0.0";
                        $poitems->ref_po = $row['refPO'];
                        $poitems->po_item = $row['poItem'];
                        $poitems->po_item_schedule = $row['poItemSchedule'];
                        $poitems->hsn_code = $row['hsnCode'];
                        $poitems->tax_code = $row['taxCode'];
                        $poitems->pr_no = $row['prNo'];
                        $poitems->pr_item = $row['prItem'];
                        $poitems->storage_loc = $row['storageLoc'];
                        $poitems->storage_locations_id = $row['storageLocationsId'];
                        $poitems->inco_term_code = $row['incoTerm'];
                        $poitems->inco_term_id = $row['incoTermId'];
                        $poitems->init_po_rel_date = date('Y-m-d');
                        $poitems->last_ammend_date = date('Y-m-d');
                        $poitems->ammend_count = '0';
                        $poitems->poVersion = $row['poVersion'] ?? null;
                        $poitems->remarks = $row['Remarks'];
                        $poitems->po_status = 'Pending';
                        $poitems->shor_text = $row['shorText'];
                        $poitems->consolid_delivery_date = "";
                        $poitems->notifytobuyer = "2";
                        $poitems->notifytovendor = "2";
                        $poitems->notify_tobuyer_status = "2";
                        $poitems->notify_tovendor_status = "2";
                        $poitems->ProjectID = $row['ProjectID'] ?? null;
                        $poitems->Requistionaer = $row['Requistionaer'] ?? null;
                        $poitems->PriceUnit = $row['PriceUnit'] ?? 0;
                        $poitems->POcat = $row['POcat'] ?? null;
                        $poitems->taxper = $row['taxper'] ?? 0;
                        $poitems->openQty = $row['openQty'] ?? 0;
                        $poitems->poItemStatus = $row['poItemStatus'] ?? null;
                        $poitems->poFirstRelease = $row['firstReleasaDate'] ?? null;
                        $poitems->save();
                        $successCount++;
                    }
                } catch (\Exception $e) {


                    $errorCount++;
                    $errorRows[] = [
                        'index' => $i + $index,
                        'error' => $e->getMessage(),
                    ];
                    continue;
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'total_records' => $payloadCount,
            'saved' => $successCount,
            'failed' => $errorCount,
            // 'errors' => $errorRows, // Optionally remove if sensitive
        ]);
    }
    public function materialreceiptstatus(Request $request)
    {
        $data = $request->all();

        if (empty($data) || !is_array($data)) {
            return response()->json(['error' => 'Data format error or empty data'], 400);
        }

        $batchSize = 1000; // Consider lowering to avoid memory issues
        $payloadCount = count($data);

        $successCount = 0;
        $errorCount = 0;
        $errorRows = [];

        for ($i = 0; $i < $payloadCount; $i += $batchSize) {
            $batchData = array_slice($data, $i, $batchSize);

            foreach ($batchData as $index => $row) {
                try {



                    $cntt = PoMaterialReceiptStatus::where('pono', $row['poNo'])->where('token', $row['token'])->where('InvoiceReference', $row['InvoiceReference'])
                        ->where('grnNo', $row['grnNo'])->where('dataCategory', $row['dataCategory'])->count();
                    if ($cntt == 0) {
                        $po = new PoMaterialReceiptStatus();
                        $po->token = $row['token'] ?? null;
                        $po->pono  = $row['poNo'] ?? null;
                        $po->poLineItem   = $row['poLineItem'] ?? null;
                        $po->dataCategory  = $row['dataCategory'] ?? null;
                        $po->matericalCode  = $row['matericalCode'] ?? null;
                        $po->matericalDesc  = $row['matericalDesc'] ?? null;
                        $po->InvoiceReference = $row['InvoiceReference'] ?? null;
                        $po->grnNo = $row['grnNo'] ?? null;
                        $po->grnQty  = $row['grnQty'] ?? null;
                        $po->grnDate  = $row['grnDate'] ?? null;
                        $po->irDate = $row['irDate'] ?? null;
                        $po->advancePaymentDate = $row['advancePaymentDate'] ?? null;
                        $po->advancePaymentValue  = $row['advancePaymentValue'] ?? null;
                        $po->advancePaymentReference = $row['advancePaymentReference'] ?? null;
                        //                            DB::enableQueryLog();
                        //                        $po->save();
                        //                            dd(DB::getQueryLog());
                        $po->save();
                    }


                    $successCount++;
                } catch (\Exception $e) {
                    $errorCount++;
                    $errorRows[] = [
                        'index' => $i + $index,
                        'error' => $e->getMessage(),
                    ];
                    continue;
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'total_records' => $payloadCount,
            'saved' => $successCount,
            'failed' => $errorCount,
            'errors' => $errorRows, // Optionally remove if sensitive
        ]);
    }



    public function getpoupdatedata(Request $request)
    {
        $po_item =  $_REQUEST['po_itemid'];
        $output = "";
        $cnt = PurchaseOrderItemsUpdate::where('pid', $po_item)->count();
        if ($cnt > 0) {
            $pono = DB::table('purchase_order_items_update')->where('pid', $po_item)->first()->purchase_order_number;
            $notifytobuyer = DB::table('purchase_orders')->where('number', $pono)->first()->notifytobuyer;
            $clist = DB::table('purchase_order_items_update')->where('pid', $po_item)->orderBy('id', 'desc')->get();
            $i = 1;

            foreach ($clist as $list) {

                $delivery_date = \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y');


                $buyer_delivery_date = $list->buyer_delivery_date
                    ? \Carbon\Carbon::parse($list->buyer_delivery_date)->format('d-M-Y')
                    : null;


                $output .= '<tr ><td>' . $i++ . '</td><td>';
                if ($list->status == "0" && $notifytobuyer == "0") {
                    $output .= '<i class="fa fa-trash-o" style="font-size:20px;color:red" id="' . $list->id . '" onclick="delthis1(this.id)"></i><i class="fa fa-edit" style="font-size:20px;color:blue" id="' . $list->id . '" onclick="editthis(this.id)"></i>';
                }
                $output .= '<button type="button" value="' . $list->id . '"   class="btn btn-success" onclick="poshowhistorybyid(this.value);">Show History</button></td><td>' . $delivery_date . '</td><td>' . $list->delivery_qty . '</td><td>' . $list->comments . '</td><td>' . $buyer_delivery_date . '</td><td>' . $list->buyer_delivery_qty . '</td><td>' . $list->buyer_comments . '</td></tr>';
            }
        } else {
            $output .= '<tr ><td colspan="8"><font color="red"> No Record Found</font></td></tr>';
        }

        return $output;
    }
    public function getpoupdatedata1(Request $request)
    {
        $po_item =  $_REQUEST['po_itemid'];
        $output = "";
        $pono =  $_REQUEST['pono'];
        $id = PurchaseOrderItems::where('po_item', $po_item)->where('purchase_order_number', $pono)->first()->id;
        $cnt = PurchaseOrderItemsUpdate::where('pid', $id)->count();
        if ($cnt > 0) {
            $notifytobuyer = DB::table('purchase_orders')->where('number', $pono)->first()->notifytobuyer;
            $clist = DB::table('purchase_order_items_update')->where('pid', $id)->orderBy('id', 'desc')->get();
            $i = 1;

            foreach ($clist as $list) {

                $delivery_date = \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y');


                $buyer_delivery_date = $list->buyer_delivery_date
                    ? \Carbon\Carbon::parse($list->buyer_delivery_date)->format('d-M-Y')
                    : null;


                $output .= '<tr ><td>' . $i++ . '</td><td>';
                if ($list->status == "0" && $notifytobuyer == "0") {
                    $output .= '<i class="fa fa-trash-o" style="font-size:20px;color:red" id="' . $list->id . '" onclick="delthis1(this.id)"></i><i class="fa fa-edit" style="font-size:20px;color:blue" id="' . $list->id . '" onclick="editthis(this.id)"></i>';
                }
                $output .= '<button type="button" value="' . $list->id . '"   class="btn btn-success" onclick="poshowhistorybyid(this.value);">Show History</button></td><td>' . $delivery_date . '</td><td>' . $list->delivery_qty . '</td><td>' . $list->comments . '</td><td>' . $buyer_delivery_date . '</td><td>' . $list->buyer_delivery_qty . '</td><td>' . $list->buyer_comments . '</td></tr>';
            }
        } else {
            $output .= '<tr ><td colspan="8"><font color="red"> No Record Found</font></td></tr>';
        }

        return $output;
    }
    public function postupdate(Request $request)
    {
        $porecid = $_REQUEST['porecid'];

        $poVersion = DB::table('purchase_order_items')->where('id', $porecid)->first()->poVersion;



        $poid = DB::table('purchase_order_items')->where('id', $porecid)->first()->purchase_order_id;
        $pono = DB::table('purchase_order_items')->where('id', $porecid)->first()->purchase_order_number;
        $vdelqty = DB::table('purchase_order_items_update')->where('pid', $porecid)->where('poVersion', $poVersion)->sum('delivery_qty');

        $tot = 0; // Initialize as number

        foreach ($request->addmore as $key => $value) {
            $tot += $value['qty']; // Cast to int if needed
        }

        $schdqty = PurchaseOrderItems::where('id', $porecid)->first()->openQty;
        $tot = $tot + $vdelqty;




        if ($tot > $schdqty) {

            return response()->json([
                'message' => 'Item Qty Must Be Lessthan or Equal Schd Qty',
            ], 400);
        } else {
            foreach ($request->addmore as $key => $value) {
                if ($value['dates'] < date("Y-m-d")) {
                    return response()->json([
                        'message' => 'Date Input Error',
                    ], 400);
                }


                $dates = $value['dates'];
                $qty = $value['qty'];
                $comments = $value['comments'];

                $poupdate = new PurchaseOrderItemsUpdate();
                $poupdate->pid = $porecid;
                $poupdate->purchase_order_id = $poid;
                $poupdate->purchase_order_number = $pono;
                $poupdate->delivery_date = $dates;
                $poupdate->delivery_qty = $qty;
                $poupdate->comments = $comments;
                $poupdate->createdby = session()->get('vendor_id');
                $poupdate->createddate = date("Y-m-d");
                $poupdate->user = 'Supplier.png';
                $poupdate->status = "0";
                $poupdate->poVersion = $poVersion;
                $poupdate->confirm_date = "";
                $poupdate->save();

                $maxId = DB::table('purchase_order_items_update')->max('id');

                $poupdate = new Po_history();
                $poupdate->purchase_order_number = $pono;
                $poupdate->refid = $maxId;
                $poupdate->pid = $porecid;
                $poupdate->delivery_date = $dates;
                $poupdate->delivery_qty = $qty;
                $poupdate->comments = $comments;
                $poupdate->createdby = session()->get('vendor_id');
                $poupdate->createddate = date("Y-m-d");
                $poupdate->user = 'Supplier.png';
                $poupdate->buyer_delivery_date = "";
                $poupdate->buyer_delivery_qty = "";
                $poupdate->buyer_comments = "";
                $poupdate->buyer_createdby = "";
                $poupdate->poVersion = $poVersion;
                $poupdate->buyer_createddate = "";
                $poupdate->save();


                $pono = DB::table('purchase_order_items')->where('id', $porecid)->first()->purchase_order_number;

                $Purchaseordersitems = new PurchaseOrderItems();
                $Purchaseordersitems::where('id', $porecid)->where('poVersion', $poVersion)->where('purchase_order_number', $pono)->update(['notify_tobuyer_status' => '1']);
                $PurchaseOrders = new PurchaseOrders();
                $PurchaseOrders::where('number', $pono)->where('poVersion', $poVersion)->update(['notifytobuyer' => '0', 'notifytovendor' => '0', 'notifyconfirmtovendor' => '0']);


                //For Po  Auto Acknowledge
                $cnt = Purchaseorders::where('number', $pono)->where('poVersion', $poVersion)->where('po_acknowledge_date', '=', 'NULL')->count();
                if ($cnt == 0) {
                    $Purchaseorders = new PurchaseOrders();
                    $Purchaseorders::where('number', $pono)->where('poVersion', $poVersion)->update(['po_acknowledge_date' => date('Y-m-d'), 'modified' => date("Y-m-d H:i:s"),]);
                }

                $pocurrentstatus = Purchaseorders::where('number', $pono)->where('poVersion', $poVersion)->first()->status;
                if ($pocurrentstatus == 'PO Acknowledgement Pending By Vendor' || $pocurrentstatus == 'PO Acknowledged By Vendor') {
                    $Purchaseorders = new PurchaseOrders();
                    $Purchaseorders::where('number', $pono)->where('poVersion', $poVersion)->update(['modified' => date("Y-m-d H:i:s"), 'status' => 'Vendor To Update PO Delivery Date']);
                }
            }
        }
    }
    //    public function updatevpo(Request $request )
    //    {
    //        $editid = $_REQUEST['editid'];$vconfirmdt=  $_REQUEST[ 'vconfirmdt' ];
    //        $vqty=  $_REQUEST[ 'vqty' ];$vcomments=  $_REQUEST[ 'vcomments' ];
    //
    //        $pid = DB::table( 'purchase_order_items_update' )->where( 'id', $editid )->first()->pid;
    //        $totalqty = DB::table('purchase_order_items_update')->where( 'pid', $pid )->where( 'id','!=', $editid )->sum('delivery_qty')+$vqty;
    //
    //        $schdqty = intval( PurchaseOrderItems::where( 'id', $pid)->first()->quantity);
    //        if($schdqty>=$totalqty) {
    //            if( $vconfirmdt<date("Y-m-d") ) {
    //                return response()->json([
    //                    'message' => 'Date Input Error',
    //                ], 400);
    //            }
    //            $Purchaseorders = new PurchaseOrderItemsUpdate();
    //            $Purchaseorders::where('id', $editid)->update(['delivery_date' => $vconfirmdt, 'delivery_qty' => $vqty, 'comments' => $vcomments]);
    //        }else{
    //            return response()->json([
    //                'message' => 'Item Qty Must Be Lessthan or Equal Schd Qty',
    //            ], 400);
    //        }
    //        $pid = PurchaseOrderItemsUpdate::where( 'id', $editid)->first()->pid;
    //
    //        $poupdate = new Po_history();
    //        $poupdate->purchase_order_number = "";
    //        $poupdate->refid = $editid;
    //        $poupdate->pid = $pid;
    //        $poupdate->delivery_date = $vconfirmdt;
    //        $poupdate->delivery_qty = $vqty;
    //        $poupdate->comments = $vcomments;
    //        $poupdate->createdby = session()->get('vendor_id');
    //        $poupdate->createddate = date("Y-m-d");
    //        $poupdate->user = 'Supplier.png';
    //        $poupdate->buyer_delivery_date ="";
    //        $poupdate->buyer_delivery_qty  ="";
    //        $poupdate->buyer_comments  ="";
    //        $poupdate->buyer_createdby  ="";
    //        $poupdate->buyer_createddate  ="";
    //        $poupdate->save();
    //
    //        return 'ok';
    //    }

    public function updatevpo(Request $request)
    {
        $editid = $request->input('editid');
        $vconfirmdt = $request->input('vconfirmdt');
        $vqty = intval($request->input('vqty'));
        $vcomments = $request->input('vcomments');

        $existing = DB::table('purchase_order_items_update')->where('id', $editid)->first();

        if (!$existing) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        $pid = $existing->pid;

        $totalqty = intval(DB::table('purchase_order_items_update')
            ->where('pid', $pid)
            ->where('id', '!=', $editid)
            ->sum('delivery_qty')) + $vqty;

        $schdqty = intval(PurchaseOrderItems::where('id', $pid)->value('openQty'));



        if ($schdqty >= $totalqty) {
            if ($vconfirmdt < date("Y-m-d")) {
                return response()->json(['message' => 'Date Input Error'], 400);
            }

            PurchaseOrderItemsUpdate::where('id', $editid)->update([
                'delivery_date' => $vconfirmdt,
                'delivery_qty' => $vqty,
                'comments' => $vcomments
            ]);
            Po_history::where('refid', $editid)->update([
                'delivery_date' => $vconfirmdt,
                'delivery_qty' => $vqty,
                'comments' => $vcomments
            ]);
            $pono = DB::table('purchase_order_items')->where('id', $pid)->first()->purchase_order_number;

            //            $poupdate = new Po_history();
            //            $poupdate->purchase_order_number = $pono;
            //            $poupdate->refid = $editid;
            //            $poupdate->pid = $pid;
            //            $poupdate->delivery_date = $vconfirmdt;
            //            $poupdate->delivery_qty = $vqty;
            //            $poupdate->comments = $vcomments;
            //            $poupdate->createdby = session()->get('vendor_id');
            //            $poupdate->createddate = date("Y-m-d");
            //            $poupdate->user = 'Supplier.png';
            //            $poupdate->buyer_delivery_date ="";
            //            $poupdate->buyer_delivery_qty  ="";
            //            $poupdate->buyer_comments  ="";
            //            $poupdate->buyer_createdby  ="";
            //            $poupdate->buyer_createddate  ="";
            //            $poupdate->save();

            $pono = DB::table('purchase_order_items')->where('id', $pid)->first()->purchase_order_number;

            $Purchaseordersitems = new PurchaseOrderItems();
            $Purchaseordersitems::where('id', $pid)->where('purchase_order_number', $pono)->update(['notify_tobuyer_status' => '1']);
            $PurchaseOrders = new PurchaseOrders();
            $PurchaseOrders::where('number', $pono)->update(['notifytobuyer' => '0', 'notifytovendor' => '0', 'notifyconfirmtovendor' => '0']);


            return response()->json(['message' => 'ok'], 200);
        } else {
            return response()->json(['message' => 'Item Qty Must Be Lessthan or Equal Schd Qty'], 400);
        }
    }




    public function fetchAsnData(Request $request)
    {
        try {
            $vendor_id = $request->input('vendor_id');

            if (!$vendor_id) {
                return response()->json(['Status' => 400, 'message' => 'VendorId is required']);
            }

            $po = new MDR_Asn();
            $po->vendor_id = $vendor_id;
            $po->mdr_po_no = $request->input('mdr_po_no');
            $po->mdr_plant = $request->input('mdr_plant');
            $po->mdr_buyer_name = $request->input('mdr_buyer_name');
            $po->mdr_buyer_mailid = $request->input('mdr_buyer_mailid');
            $po->mdr_no  = $request->input('mdr_no');
            $po->asn_no = $request->input('asn_no');
            $po->mdr_date = $request->input('mdr_date');
            $po->mdr_currency = $request->input('mdr_currency');
            $po->mdr_value = $request->input('mdr_value');
            $po->mdr_status = "Processing";
            $po->asn_confirm_date = "";
            $po->asn_currency = $request->input('asn_currency');
            $po->asn_value = $request->input('asn_value');
            $po->asn_status  = "Processing";
            $po->shipment_date = "";

            $po->save();

            return response()->json(['Status' => 200, 'data' => $po, 'message' => 'Saved Successfully']);
        } catch (\Exception $e) {
            // Log the error to laravel.log
            \Log::error('PO Save Error: ' . $e->getMessage());

            return response()->json(['Status' => 500, 'message' => 'Server Error', 'error' => $e->getMessage()]);
        }
    }






    public function getmaterials(Request $request)
    {
        $value = $_REQUEST['value'];
        $materialslist = Materials::where('code', 'like', '%' . $value . '%')->orWhere('description', 'like', '%' . $value . '%')->orderBy('id', 'asc')->get();
        $output = "";
        foreach ($materialslist as $list) {
            $output .= "<label><input type='checkbox' value='" . $list->code . "-" . $list->description . "' onchange='updateSelection4('selected-text4', 'options-list4')'> " . $list->code . "-" . $list->description . "</label>";
        }
        return $output;
    }
    public function getmaterialslist(Request $request)
    {

        $materialslist = Materials::groupBy('code', 'plant', 'description')->limit(10)->orderBy('id', 'asc')->get();
        $output = "";
        foreach ($materialslist as $list) {
            $output .= "<label><input type='checkbox' value='" . $list->code . "' onchange='updateSelection4('selected-text4', 'options-list4')'> " . $list->code . "</label>";
        }
        return $output;
    }
    public function getpoversion(Request $request)
    {
        $po = $_REQUEST['value'];

        $polist = PurchaseOrders::where('number', $po)->groupBy('poVersion')->orderBy('id', 'desc')->get();
        $output = "";
        $output .= '<select class="form-control" name="poversion"    aria-label="Default select example">';
        foreach ($polist as $list) {
            $output .= "<option value=" . $list->poVersion . "> " . $list->poVersion . "</option>";
        }
        $output .= ' </select>';
        return $output;
    }

    public function getmaterialdetails(Request $request)
    {
        $materialid =  $_REQUEST['materialid'];
        $material_code = DB::table('purchase_order_items')->where('id', $materialid)->first()->material_code;
        $shor_text = DB::table('purchase_order_items')->where('id', $materialid)->first()->shor_text;
        return $material_code . '/' . $shor_text;
    }
    public function getitemdetails(Request $request)
    {
        $materialid =  $_REQUEST['po_itemid'];
        $delivery_date = DB::table('purchase_order_items_update')->where('id', $materialid)->first()->delivery_date;
        $delivery_qty = DB::table('purchase_order_items_update')->where('id', $materialid)->first()->delivery_qty;
        $comments = DB::table('purchase_order_items_update')->where('id', $materialid)->first()->comments;
        return $delivery_date . '/' . $delivery_qty . '/' . $comments;
    }
    public function showmaterialdetails(Request $request)
    {
        $po_item =  $_REQUEST['po_item'];
        $pono =  $_REQUEST['pono'];
        $poversion =  $_REQUEST['poversion'];
        $pocurrentstatus = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->status;
        $mat_code = DB::table('purchase_order_items')->where('po_item', $po_item)->where('poVersion', $poversion)->first()->material_code;
        $mat_text = DB::table('purchase_order_items')->where('po_item', $po_item)->where('poVersion', $poversion)->first()->shor_text;
        $clist = DB::table('purchase_order_items')->where('po_item', $po_item)->where('poVersion', $poversion)->where('purchase_order_number', $pono)->orderBy('id', 'asc')->get();
        $i = 1;


        $output = "";
        foreach ($clist as $list) {
            if (!empty($list->delivery_date)) {
                $delivery_date = \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y');
            }
            if ($list->weeklyConsolidatedDate != "0000-00-00") {
                $weeklyConsolidatedDate = \Carbon\Carbon::parse($list->weeklyConsolidatedDate)->format('d-M-Y');
            } else {
                $weeklyConsolidatedDate = "";
            }

            $x = ($list->po_quantity) - ($list->grn_quantity);
            $poitemstatus = $list->poItemStatus;
            $pid = $list->id;
            $deliveryline = DB::table('purchase_order_items_update')->where('pid', $pid)->count();
            $deliverylineopenstatus = DB::table('purchase_order_items_update')->where('pid', $pid)->where('status', '0')->count();
            $deliverylineclosedstatus = DB::table('purchase_order_items_update')->where('pid', $pid)->where('status', '1')->count();
            if ($list->conf_date != "0000-00-00" && $list->conf_date != "--") {
                $confirm_date = \Carbon\Carbon::parse($list->conf_date)->format('d-M-Y');
            } else {
                $confirm_date = "";
            }
            if ($confirm_date == "30-Nov--0001") {
                $confirm_date = "";
            }

            $cnt = PurchaseOrderItemsUpdate::where('pid', $pid)->where('purchase_order_number', $pono)->count();
            if ($cnt > 0) {
                $maxId = DB::table('purchase_order_items_update')->where('pid', $pid)->where('user', 'Supplier.png')->max('id');
                $vqty = DB::table('purchase_order_items_update')->where('pid', $pid)->sum('delivery_qty') ?? null;
                $vdate = DB::table('purchase_order_items_update')->where('id', $maxId)->first()->delivery_date ?? null;
            } else {
                $vqty = '0';
                $vdate = "";
            }
            $cnt1 = PurchaseOrderItemsUpdate::where('pid', $pid)->where('purchase_order_number', $pono)->where('user', '!=', '')->count();
            if ($cnt1 > 0) {
                $maxId = DB::table('po_history')->where('pid', $pid)->where('user', 'Buyer.png')->max('id');
                $bqty = DB::table('purchase_order_items_update')->where('pid', $pid)->sum('buyer_delivery_qty');
                $bdate = DB::table('po_history')->where('id', $maxId)->first()->buyer_delivery_date ?? null;
                $bcomments = DB::table('po_history')->where('id', $maxId)->first()->buyer_comments ?? null;
                $bstatus = DB::table('po_history')->where('id', $maxId)->first()->status ?? null;
                if ($bstatus == "0") {
                    $status = "Open";
                } else {
                    $status = "Closed";
                }
            } else {
                $bqty = '0';
                $bdate = "";
                $bcomments = "";
                $status = "Open";
            }
            if (!empty($vdate)) {
                $vdate = \Carbon\Carbon::parse($vdate)->format('d-M-Y');
            }
            if (!empty($bdate)) {
                $bdate = \Carbon\Carbon::parse($bdate)->format('d-M-Y');
            }
            $output .= '<tr><td>';
            $openQtys = DB::table('purchase_order_items')->where('id', $pid)->first()->openQty;
            $cnta = Po_history::where('pid', $pid)->count();
            $cntb = Po_history::where('pid', $pid)->where('purchase_order_number', $pono)->where('user', 'Supplier.png')->where('status', '0')->count();
            if ($openQtys == '0.000') {
            } else {
                if ($cnta == 0) {
                    $output .= '<button style="background-color:red;width: 100px;" class="badge bg-warning text-dark w-100 h-100" id=' . $list->id . ' onclick="opendata(this.id),getpoupdatedata(this.id);" >Update Date</button>';
                } else {
                    $output .= '<button style="background-color:green;width: 100px;" class="badge bg-warning text-dark w-100 h-100" id=' . $list->id . ' onclick="opendata(this.id),getpoupdatedata(this.id);" >View Detail</button>';
                }
            }
            $output .= '</td><td><font color="blue">' . $list->po_item . '</font></td>';
            $output .= '<td style="width: 250px;">' . $pocurrentstatus . '</td>';
            $output .= '<td>' . $list->material_code . '</td><td>' . $list->shor_text . '</td>';

            $deliverdqty = $list->po_quantity - $list->openQty;
            $output .= '</td><td>' . $list->po_item_schedule  . '</td>';
            $output .= '<td>' . $delivery_date . '</td><td>' . $weeklyConsolidatedDate . '</td><td>' . $confirm_date . '</td><td>' . $list->po_quantity . '</td>';
            $output .= '<td>' . $list->openQty . '</td><td>' . $deliverdqty . '</td><td>' . $deliverdqty . '</td><td>' . $vqty . '</td><td>' . $vdate . '</td><td>' . $bqty . '</td><td>' . $bdate . '</td>';


            $output .= '</tr>';
        }

        $matlist = DB::table('pomaterialreceiptstatus')->where('poLineItem', $po_item)->where('pono', $pono)->where('dataCategory', 'R')->orderBy('id', 'asc')->get();

        $output1 = "";
        $k = 1;
        foreach ($matlist as $list) {
            $grnDate = \Carbon\Carbon::parse($list->grnDate)->format('d-M-Y');
            $irDate = \Carbon\Carbon::parse($list->irDate)->format('d-M-Y');
            $advancePaymentDate = \Carbon\Carbon::parse($list->advancePaymentDate)->format('d-M-Y');
            $batchno  = DB::table('purchase_orders')->where('number', $pono)->first()->batchno;
            $despatchReference   = DB::table('purchase_orders')->where('number', $pono)->first()->despatchReference;
            $dateOfSupply1  = DB::table('purchase_orders')->where('number', $pono)->first()->dateOfSupply;
            $dateOfSupply = \Carbon\Carbon::parse($dateOfSupply1)->format('d-M-Y');
            $uom = DB::table('purchase_order_items')->where('po_item', $po_item)->where('purchase_order_number', $pono)->first()->uom;
            $output1 .= '<tr><td>' . $k++ . '</td><td><font color="blue">' . $list->poLineItem . '</font></td><td>' . $list->InvoiceReference . '</td><td>' . $list->grnNo . '</td><td>' . $grnDate . '</td><td>' . $list->grnQty  . '</td>';
            $output1 .= '<td>' . $irDate . '</td><td></td><td>' . $batchno . '</td><td>' . $despatchReference . '</td>';
            $output1 .= '</tr>';
        }

        $matlist1 = DB::table('pomaterialreceiptstatus')->where('poLineItem', $po_item)->where('pono', $pono)->where('dataCategory', 'S')->orderBy('id', 'asc')->get();
        $output2 = "";
        $j = 1;
        foreach ($matlist1 as $list1) {

            $grnDate = \Carbon\Carbon::parse($list1->grnDate)->format('d-M-Y');
            $irDate = \Carbon\Carbon::parse($list1->irDate)->format('d-M-Y');
            $advancePaymentDate = \Carbon\Carbon::parse($list1->advancePaymentDate)->format('d-M-Y');
            $output2 .= '<tr><td>' . $j++ . '</td><td><font color="blue">' . $list1->poLineItem . '</font></td><td>' . $list1->matericalCode . '</td><td>' . $list1->matericalDesc . '</td><td>' . $list1->grnQty . '</td><td>' . $irDate  . '</td>';
            $output2 .= '<td></td><td></td><td>' . $list1->advancePaymentReference . '</td>';
            $output2 .= '</tr>';
        }

        return $output . 'xx' . $output2 . 'xx' . $output1 . 'xx' . $po_item . ' ' . $mat_code . ',' . $mat_text;
    }

    public function showmaterialdetailsupdate(Request $request)
    {
        $po_item =  $_REQUEST['po_itemid'];
        $pono =  $_REQUEST['pono'];
        $poversion =  $_REQUEST['poversion'];
        $chk =  $_REQUEST['chk'];
        if ($chk == 0) {
            $materialcode = DB::table('purchase_order_items')->where('id', $po_item)->where('purchase_order_number', $pono)->where('poVersion', $poversion)->first()->material_code;
            $clist = DB::table('purchase_order_items')->where('id', $po_item)->where('purchase_order_number', $pono)->where('poVersion', $poversion)->orderBy('id', 'asc')->get();
        }
        if ($chk == 1) {

            $materialcode = DB::table('purchase_order_items')->where('po_item', $po_item)->where('purchase_order_number', $pono)->where('poVersion', $poversion)->first()->material_code;
            $clist = DB::table('purchase_order_items')->where('po_item', $po_item)->where('purchase_order_number', $pono)->where('poVersion', $poversion)->groupBy('po_item')->orderBy('id', 'asc')->get();
        }

        $cnt = PurchaseOrderItems::where('material_code', $materialcode)->where('purchase_order_number', $pono)->where('poVersion', $poversion)->count();
        $pagelist1 = DB::table('purchase_order_items')->where('material_code', $materialcode)->where('openQty', '!=', '0.000')->where('purchase_order_number', $pono)->where('poVersion', $poversion)->orderBy('id', 'asc')->get();
        $itemclosed = DB::table('po_history')->where('purchase_order_number', $pono)->orderBy('pid', 'asc')->get();
        $j = 1;

        $output1 = '';
        $output1 .= '<nav><ul class="pagination">';

        foreach ($pagelist1 as $list) {
            $output1 .= '<li class="page-item">';
            if ($list->id == $po_item) {
                $output1 .= '<a class="page-link" style="background-color:yellow;"   id="' . $list->id . '" href="javascript:void(0);"
                    onclick="opendata(this.id),getpoupdatedata(this.id);">' . $j++ . '</a>';
            } else {
                $output1 .= '<a class="page-link"   id="' . $list->id . '" href="javascript:void(0);"
                    onclick="opendata(this.id),getpoupdatedata(this.id);">' . $j++ . '</a>';
            }
            $output1 .= '</li>';
        }

        $output1 .= '</ul></nav>';



        $pagelist2 = DB::table('purchase_order_items')->where('purchase_order_number', $pono)->where('poVersion', $poversion)->orderBy('id', 'asc')->get();

        $k = 1;
        $output2 = '';
        $output2 .= '<nav><ul class="pagination">';

        foreach ($pagelist2 as $list) {
            $output2 .= '<li class="page-item">';
            $output2 .= '<a class="page-link" id="' . $list->id . '" href="javascript:void(0);"
                    onclick="opendata(this.id),getpoupdatedata(this.id);">' . $k++ . '</a>';
            $output2 .= '</li>';
        }

        $output2 .= '</ul></nav>';



        $vqty = DB::table('purchase_order_items_update')->where('pid', $po_item)->where('status', '1')->sum('delivery_qty');
        $bqty = DB::table('purchase_order_items_update')->where('pid', $po_item)->where('status', '1')->sum('buyer_delivery_qty');
        $deliverylinestatus =  DB::table('purchase_order_items')->where('purchase_order_number', $pono)->where('poVersion', $poversion)->first()->po_status;
        $buyeraccstatus =  DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->status;

        $cnt = PurchaseOrderItemsUpdate::where('pid', $po_item)->count();
        if ($cnt > 0) {
            $maxId = DB::table('purchase_order_items_update')->where('pid', $po_item)->max('id');
            $vdate1 = DB::table('purchase_order_items_update')->where('id', $maxId)->first()->delivery_date;
            if (!empty($vdate1)) {
                $vdate = \Carbon\Carbon::parse($vdate1)->format('d-M-Y');
            }
            $bdate1 = DB::table('purchase_order_items_update')->where('id', $maxId)->first()->buyer_delivery_date;
            if (!empty($bdate1)) {
                $bdate = \Carbon\Carbon::parse($bdate1)->format('d-M-Y');
            }
            $confirmdate1 = DB::table('purchase_order_items_update')->where('id', $maxId)->first()->confirm_date;
            if (!empty($confirmdate1)) {
                $confirmdate = \Carbon\Carbon::parse($confirmdate1)->format('d-M-Y');
            }
        } else {
            $vdate = "";
            $bdate = "";
            $confirmdate = "";
        }


        $output = "";
        foreach ($clist as $list) {
            if (!empty($list->delivery_date)) {
                $delivery_date = \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y');
            }
            if (!empty($list->weeklyConsolidatedDate)) {
                $weeklyConsolidatedDate = \Carbon\Carbon::parse($list->weeklyConsolidatedDate)->format('d-M-Y');
            }
            $cntt = DB::table('purchase_order_items_update')->where('pid', $po_item)->count();
            if ($cntt == "0") {
                $bdate = "";
                $confirmdate = "";
            } else {
                $bdate1 = DB::table('purchase_order_items_update')->where('pid', $po_item)->first()->buyer_delivery_date;
                if (!empty($bdate1)) {
                    $bdate = \Carbon\Carbon::parse($bdate1)->format('d-M-Y');
                } else {
                    $bdate = "";
                }
                $confirmdate1 = DB::table('purchase_order_items_update')->where('pid', $po_item)->first()->confirm_date;
                if (!empty($confirmdate1)) {
                    $confirmdate = \Carbon\Carbon::parse($confirmdate1)->format('d-M-Y');
                } else {
                    $confirmdate = "";
                }
            }
            $x = ($list->po_quantity) - ($list->grn_quantity);
            $output .= '<tr><td>' . $list->po_item . '</td><td>' . $list->material_code . '</td><td>' . $list->shor_text . '</td><td>' . $list->po_item_schedule  . '</td>';
            $output .= '<td >' . $delivery_date . '</td><td style="color: blue;">' . $list->po_quantity . '</td><td style="color: red;">' . $list->openQty . '</td><td>' . $weeklyConsolidatedDate . '</td><td>' . $confirmdate . '</td>';
            $output .= '<td>' . $bqty . '</td><td>' . $list->asn_quantity . '</td><td>' . $vqty . '</td><td>' . $vdate . '</td><td>' . $bqty . '</td><td>' . $bdate . '</td><td>' . $buyeraccstatus . '</td><td>' . $deliverylinestatus . '</td></tr>';
        }
        $statuschk = Po_history::where('pid', $po_item)->where('status', '1')->count();

        return $output . 'kk' . $output1 . 'kk' . $output2 . 'kk' . $statuschk;
    }
    public function getpolineitem(Request $request)
    {
        $po_item =  $_REQUEST['po_itemid'];
        $pono =  $_REQUEST['pono'];
        $poversion =  $_REQUEST['poversion'];
        $materialcode = DB::table('purchase_order_items')->where('po_item', $po_item)->where('purchase_order_number', $pono)->where('poVersion', $poversion)->first()->material_code;
        $cnt = PurchaseOrderItems::where('material_code', $materialcode)->where('purchase_order_number', $pono)->where('poVersion', $poversion)->count();
        $pagelist1 = DB::table('purchase_order_items')->where('po_item', $po_item)->where('openQty', '!=', '0.000')->where('purchase_order_number', $pono)->where('poVersion', $poversion)->orderBy('id', 'asc')->get();
        $j = 1;
        $output1 = '';
        $output1 .= '<nav><ul class="pagination">';

        foreach ($pagelist1 as $list) {
            $output1 .= '<li class="page-item">';
            if ($list->id == $po_item) {
                $output1 .= '<a class="page-link" style="background-color:yellow;"   id="' . $list->id . '" href="javascript:void(0);"
                    onclick="opendata(this.id),getpoupdatedata(this.id);">' . $j++ . '</a>';
            } else {
                $output1 .= '<a class="page-link"   id="' . $list->id . '" href="javascript:void(0);"
                    onclick="opendata(this.id),getpoupdatedata(this.id);">' . $j++ . '</a>';
            }
            $output1 .= '</li>';
        }

        $output1 .= '</ul></nav>';







        return $output1;
    }
    public function viewpo(Request $request)
    {


        $pono = trim($_REQUEST['pono']);
        $poversion = trim($_REQUEST['version']);
        $vendorid = session()->get('vendor_id');
        $page = trim($_REQUEST['page']);
        $vendor_code = DB::table('vendor_users')->where('vendor_id', $vendorid)->first()->vendor_id;
        $poDoc = DB::table('purchase_order_items')->where('purchase_order_number', $pono)->first()->poDoc  ?? null;
        if ($poDoc != "") {
            $popdfdoc = "1";
        } else {
            $popdfdoc = "0";
        }


        $vendor_name = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->suppName;
        $vendor_address = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->suppAddress;
        $plantaddress = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->plantAddress;
        $po_acknowledge_date = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->po_acknowledge_date;
        $po_notifytobuyer = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->notifytobuyer;
        $incoTerm = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->incoTerm;
        $potext = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->POText;
        $incodesc = DB::table('purchase_order_items')->where('purchase_order_number', $pono)->where('poVersion', $poversion)->first()->inco_term_code;
        $toaddress =  DB::table('purchase_orders')->where('number', $pono)->where('vendor_id', $vendorid)->where('poVersion', $poversion)->first()->plantAddress;
        $buyeremail =  DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->buyerEmailID;
        $buyername =  DB::table('purchase_orders')->where('number', $pono)->where('vendor_id', $vendorid)->first()->buyerName;
        $plant = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->plantCode;
        $buyer_code = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->purchase_group;
        $amendmentHistory =  DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->amendmentHistory;
        $porecstatus = PoMaterialReceiptStatus::where('pono', $pono)->orderBy('id', 'desc')->get();
        $subconrma = PurchaseOrderItems::where('purchase_order_number', $pono)->where('poVersion', $poversion)->orderBy('id', 'desc')->get();
        $postatus = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->status;
        $poconfirm = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->notifyconfirmtovendor;

        $itemlist = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_number', '=', 'purchase_orders.number')
            ->where('purchase_orders.poVersion', $poversion)
            ->where('purchase_order_items.poVersion', $poversion)
            ->where('purchase_orders.vendor_id', $vendorid)
            ->where('purchase_order_items.purchase_order_number', $pono)
            ->groupBy('purchase_order_items.po_item')->orderBy('purchase_order_items.id', 'asc')->get();
        $itemxlist = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_number', '=', 'purchase_orders.number')
            ->where('purchase_orders.poVersion', $poversion)
            ->where('purchase_order_items.poVersion', $poversion)
            ->where('purchase_orders.vendor_id', $vendorid)
            ->where('purchase_order_items.openQty', '!=', '0.000')
            ->where('purchase_order_items.purchase_order_number', $pono)
            ->groupBy('purchase_order_items.po_item')->orderBy('purchase_order_items.id', 'asc')->get();
        // dd($itemxlist);

        $minid = PurchaseOrderItems::where('purchase_order_number', $pono)->where('poVersion', $poversion)->groupBy('po_item')->min('id');
        $poitemno = PurchaseOrderItems::where('purchase_order_number', $pono)->where('poVersion', $poversion)->where('id', $minid)->first()->po_item;
        $i = 1;
        $validity_date = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            // ->join('purchase_orders', 'purchase_order_items.poVersion', '=', 'purchase_orders.poVersion')
            ->where('purchase_order_items.purchase_order_number', $pono)
            ->where('purchase_order_items.poVersion', $poversion)
            ->first()->validity_date;
        $paymenttermcode = DB::table('purchase_orders')

            ->where('number', $pono)->where('poVersion', $poversion)
            ->first()->termsOfPaymentId;
        $paymenttermdesc = DB::table('purchase_orders')

            ->where('number', $pono)->where('poVersion', $poversion)
            ->first()->payment_term_code;
        $currency_code = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->currency_code;
        $buyerid = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->buyer_location_id;


        $buyer_description = 'test';
        $buyer_email = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->buyerEmailID;
        $fromaddname = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->suppName;
        $fromadd = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->suppAddress;


        $tax_value = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->where('poVersion', $poversion)->sum('taxper');
        $duty_value = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->where('poVersion', $poversion)->sum('dutyper');
        $pagelist2 = DB::table('purchase_order_items')->where('purchase_order_number', $pono)->where('poVersion', $poversion)->paginate(1)->appends(['pono' => $pono]);


        $totalValue = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->totalvalue;
        $totalPendingValue = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->pendingvalue;
        $base_povalue = $totalValue;
        $sumpoqty =  DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->totalqty;
        $openqty =  DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->openqty;
        $pendingvalue = $base_povalue / $sumpoqty * $openqty;
        $deliveredqty = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->where('vendor_id', $vendorid)->first()->deliveredqty;

        $poitemy = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_number', '=', 'purchase_orders.number')
            ->where('purchase_orders.poVersion', $poversion)
            ->where('purchase_order_items.poVersion', $poversion)
            ->where('purchase_orders.vendor_id', $vendorid)
            ->where('purchase_order_items.purchase_order_number', $pono)
            ->min('purchase_order_items.po_item');

        $materialcode = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_number', '=', 'purchase_orders.number')
            ->where('purchase_orders.poVersion', $poversion)
            ->where('purchase_order_items.poVersion', $poversion)
            ->where('purchase_orders.vendor_id', $vendorid)
            ->where('purchase_order_items.purchase_order_number', $pono)
            ->where('po_item', $poitemy)->first()->material_code;
        $materialdesc = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_number', '=', 'purchase_orders.number')
            ->where('purchase_orders.poVersion', $poversion)
            ->where('purchase_order_items.poVersion', $poversion)
            ->where('purchase_orders.vendor_id', $vendorid)
            ->where('purchase_order_items.purchase_order_number', $pono)
            ->where('po_item', $poitemy)->first()->shor_text;


        return view('vendor.viewpo', compact('page', 'poconfirm', 'popdfdoc', 'postatus', 'poitemy', 'materialcode', 'materialdesc', 'vendor_address', 'itemxlist', 'totalPendingValue', 'totalValue', 'pono', 'plantaddress', 'poversion', 'pendingvalue', 'potext', 'deliveredqty', 'duty_value', 'subconrma', 'buyeremail', 'buyername', 'amendmentHistory', 'toaddress', 'porecstatus', 'po_notifytobuyer', 'pagelist2', 'poitemno', 'po_acknowledge_date', 'vendor_code', 'vendor_name', 'base_povalue', 'tax_value', 'fromaddname', 'fromadd', 'plant', 'buyer_code', 'buyer_description', 'buyer_email', 'paymenttermcode', 'paymenttermdesc', 'currency_code', 'pono', 'incoTerm', 'vendorid', 'itemlist', 'i', 'incodesc', 'validity_date'));
    }



    public function deletelineitem(Request $request)
    {
        $id = $_REQUEST['pono'];
        DB::table('purchase_order_items_update')->where('id', $id)->delete();
        DB::table('po_history')->where('refid', $id)->delete();
        return 'ok';
    }





    public function asndata(Request $request)
    {
        $data = $request->all();

        if (empty($data) || !is_array($data)) {
            return response()->json(['error' => 'Data format error or empty data'], 400);
        }

        $batchSize = 1000; // Consider lowering to avoid memory issues
        $payloadCount = count($data);

        $successCount = 0;
        $errorCount = 0;
        $errorRows = [];

        for ($i = 0; $i < $payloadCount; $i += $batchSize) {
            $batchData = array_slice($data, $i, $batchSize);

            foreach ($batchData as $index => $row) {
                try {

                    //                    $originalDate = $row['poDate'];
                    //                    if($originalDate!="") {
                    //                        if (strpos($originalDate, '-') !== false) {
                    //                            $date = DateTime::createFromFormat('d-m-Y', $originalDate);
                    //                            $formattedDate = $date->format('Y-m-d');
                    //                        }
                    //                        if (strpos($originalDate, '.') !== false) {
                    //                            $date = DateTime::createFromFormat('d.m.Y', $originalDate);
                    //                            $formattedDate = $date->format('Y-m-d');
                    //                        }
                    //                    }else{ $formattedDate ="";}


                    //                    $cntt = MDR_Asn::where( 'mdr_po_no',$row['poNo'])->count();
                    //                    if($cntt==0) {
                    $asn = new MDR_Asn();
                    $buyerid = DB::table('buyer_purchasegroup')->where('groupName', $row['buyerCode'])->first()->buyerid ?? null;
                    $asn->token            = $row['token'] ?? null;
                    $asn->vendor_id        = $row['supplier'] ?? null;
                    $asn->supplier         = $row['supplier'] ?? null;
                    $asn->buyerid          = $buyerid;
                    $asn->buyerCode        = $row['buyerCode'] ?? null;
                    $asn->mdr_po_no        = $row['poNo'] ?? null;
                    $asn->mdr_plant        = $row['PlantCode'] ?? null;
                    $asn->mdr_buyer_name   = $row['buyerName'] ?? null;
                    $asn->mdr_buyer_mailid = $row['buyerEmailID'] ?? null;
                    $asn->mdr_no           = 'MDR' . $row['token'] ?? null;
                    $asn->asn_no           = "";
                    $asn->asnDate          = $row['ASNDate'] ?? null;
                    $asn->mdr_date         = "";
                    $asn->mdr_currency     = $row['mdrcurrency'] ?? null;
                    $asn->mdr_value        = $row['mdr_value'] ?? null;
                    $asn->mdr_status       = "";
                    $asn->asn_confirm_date = "";
                    $asn->asn_currency     = $row['asncurrency'] ?? null;
                    $asn->asn_value        = $row['asn_value'] ?? null;
                    $asn->suppName         = $row['suppName'] ?? null;
                    $asn->suppAddress      = $row['suppAddress'] ?? null;
                    $asn->plantAddress     = $row['plantAddress'] ?? null;
                    $asn->asn_status       = "InProgress";
                    $asn->shipment_date    = "";
                    $asn->status           = "Vendor To Confirm MDR";
                    $asn->save();

                    //   }




                    $mdrasnitems                             = new MDR_Asn_items();
                    $mdrasnitems->token                      = $row['token'] ?? null;
                    $mdrasnitems->mdr_po_no                  = $row['poNo'] ?? null;
                    $mdrasnitems->mdr_no                     = 'MDR' . $row['token'] ?? null;
                    $mdrasnitems->asn_no                     = "";
                    $mdrasnitems->po_items                   =  $row['poItems'] ?? null;
                    $mdrasnitems->sch_line_no                =  $row['schLineNo'] ?? null;
                    $mdrasnitems->item_unit_price            = $row['UnitPrice'] ?? null;
                    $mdrasnitems->item_currency              = "";
                    $mdrasnitems->material                   = $row['materialCode'];
                    $mdrasnitems->material_desc              = $row['materialDescription'];
                    $mdrasnitems->delivery_date              = $row['DeliveryDate'] ?? null;
                    $mdrasnitems->weekly_consolidated_date   = $row['weeklyConsolidatedDate'] ?? null;
                    $mdrasnitems->schd_qty                   = $row['ScheduledQty'] ?? null;
                    $mdrasnitems->delivered_qty              = "0";
                    $mdrasnitems->buyer_mdr_qty              = "0";
                    $mdrasnitems->vendor_asn_qty             = "0";
                    $mdrasnitems->buyer_accepted             = "In Progress";
                    $mdrasnitems->total_schd_qty             = $row['TotalScheduledQty'] ?? null;
                    $mdrasnitems->vendor_proposed_qty        = "0";
                    $mdrasnitems->vendor_proposed_date       = "";
                    $mdrasnitems->buyer_proposed_qty         = "0";
                    $mdrasnitems->buyer_proposed_date        = "";
                    $mdrasnitems->confirm_date               = "";
                    $mdrasnitems->history                    = $row['history'] ?? null;
                    $mdrasnitems->po_acknowledge_date        = "";
                    $mdrasnitems->purchase_doc_item          = $row['purchase_doc_item'];
                    $mdrasnitems->uom                        = $row['uom'];
                    $mdrasnitems->totalvalue                 = $row['ScheduledQty'] * $row['UnitPrice'];
                    $mdrasnitems->save();

                    $successCount++;
                } catch (\Exception $e) {
                    $errorCount++;
                    $errorRows[] = [
                        'index' => $i + $index,
                        'error' => $e->getMessage(),
                    ];
                    continue;
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'total_records' => $payloadCount,
            'saved' => $successCount,
            'failed' => $errorCount,
            'errors' => $errorRows, // Optionally remove if sensitive
        ]);
    }
    public function purchaseorderk(Request $request)
    {

        //        $data = $request->all();
        //
        //        if (!is_array($data)) {
        //            return response()->json(['status' => false, 'message' => 'Invalid JSON format'], 400);
        //        }
        //
        //        foreach ($data as $po) {
        //          echo $x= $po['token'];
        //        }
        //
        //        return response()->json(['status' => true, 'message' => 'POs received']);
        // Disable view rendering and allow POST requests
        //        $this->viewBuilder()->setLayout(false);
        //        $this->request->allowMethod(['post']);
        //
        //        // Load necessary models
        //        $this->loadModel('PurchaseOrders');
        //        $this->loadModel('PurchaseOrderItems');
        //        $this->loadModel('Vendors');
        //        $this->loadModel('Materials');
        //        $this->loadModel('BuyerLocations');
        //        $this->loadModel('Company');
        //        $this->loadModel('CurrencyMaster');
        //        $this->loadModel('PurchaseOrganisation');
        //        $this->loadModel('PaymentTermsMaster');
        //        $this->loadModel('IncotermMaster');
        //        $this->loadModel('StorageLocations');
        //        $this->loadModel('PurchaseGroups');
        //
        //        // Authentication
        //        $httpUser = isset($_SERVER['PHP_AUTH_USER']) ? $_SERVER['PHP_AUTH_USER'] : null;
        //        $httpPassword = isset($_SERVER['PHP_AUTH_PW']) ? $_SERVER['PHP_AUTH_PW'] : null;
        //
        //        // Authentication check
        //        if (!($httpUser === 'sasmos' && $httpPassword === 'AST@(531*)')) {
        //            return $this->jsonResponse(['error' => 'Authentication failed'], 401);
        //        }

        // Get request data
        $data = $request->all();
        if (empty($data) || !is_array($data)) {
            return response()->json(['error' => 'Data format error or empty data'], 400);
        }

        // Process data in batches
        $batchSize = 10000;
        $payloadCount = count($data);

        for ($i = 0; $i < $payloadCount; $i += $batchSize) {
            $batchData = array_slice($data, $i, $batchSize);

            $successCount = 0;
            $errorCount = 0;

            // Iterate over batch data
            foreach ($batchData as $row) {
                // Validate and process each row
                // $errorInfo = $this->validateRow($row);
                //this line check
                $vendor_id               = Vendors::where('code', '51824')->where('Purchaseorg', $row['purorg'])->first()->id;
                $buyer_location_id      = BuyerLocations::where('plant', $row['PlantCode'])->first()->id;
                $materialInfo           = Materials::where('code', $row['materialCode'])->first()->id;
                $companyInfo            = Company::where('compCode', $row['companyCode'])->first()->id;
                $purorgInfo             = Purchase_organisation::where('code', $row['purorg'])->first()->id;
                $incotermInfo           = IncotermMaster::where('code', $row['incoTerm'])->first()->id;
                $paymenttermInfo        = PaymentTermsMaster::where('code', $row['paymentTerm'])->first()->id;
                $currenyInfo            = CurrencyMaster::where('currency_type', $row['currency'])->first()->id;
                $purgroupInfo           = PurchaseGroups::where('code', $row['purGroup'])->first()->id;
                $storagelocInfo         = StorageLocations::where('code', $row['storageLoc'])->first()->id;
                $purchase_order_id      = PurchaseOrders::where('number', $row['poItemCat'])->first()->id;
                // $this->setPurchaseOrderpdf($row['PO_doc'],$row['poNo']);

                $exportEntity           = [];
                $exportEntity = [
                    "token"             => $row['token'],
                    "poNo"              => $row['poNo'],
                    "supplier"          => $row['supplier'],
                    "companyCode"       => $row['companyCode'],
                    "PlantCode"         => $row['PlantCode'],
                    "purorg"            => $row['purorg'],
                    "poDate"            => $row['poDate'],
                    "currency"          => $row['currency'],
                    "incoTerm"          => $row['incoTerm'],
                    "paymentTerm"       => $row['paymentTerm'],
                    "validityDate"      => $row['validityDate'],
                    "purGroup"          => $row['purGroup'],
                    "poClass"           => $row['poClass'],
                    "refPO"             => $row['refPO'],
                    "poItem"            => $row['poItem'],
                    "poItemSchedule"    => $row['poItemSchedule'],
                    "materialCode"      => $row['materialCode'],
                    "shorText"          => $row['shorText'],
                    "deliveryDate"      => $row['deliveryDate'],
                    "confDate"          => $row['confDate'],
                    "ackDate"           => $row['ackDate'],
                    "quantity"          => $row['quantity'],
                    "uom"               => $row['uom'],
                    "poItemStatus"      => $row['poItemStatus'],
                    "poAcczAss"         => $row['poAcczAss'],
                    "poItemCat"         => $row['poItemCat'],
                    "netPrice"          => $row['netPrice'],
                    "assValue"          => $row['assValue'],
                    "taxAmt"            => $row['taxAmt'],
                    "itemAmt"           => $row['itemAmt'],
                    "matGroup"          => $row['matGroup'],
                    "hsnCode"           => $row['hsnCode'],
                    "taxCode"           => $row['taxCode'],
                    "prNo"              => $row['prNo'],
                    "prItem"            => $row['prItem'],
                    "storageLoc"        => $row['storageLoc'],
                    "InitPORelDate"     => $row['InitPORelDate'],
                    "lastAmmendDate"    => $row['lastAmmendDate'],
                    "ammendCount"       => $row['ammendCount'],
                    "Remarks"           => $row['Remarks']
                ];

                //                if (!$errorInfo)
                //                {
                // Check if the purchase order already exists (update) or new (insert)
                $purchaseOrderData = [
                    "document_date"                       => (!empty($row['poDate']) && $row['poDate'] != '00.00.0000') ? date('Y-m-d', strtotime($row['poDate'])) : null,
                    "token"                               => $row['token'],
                    "number"                              => $row['poNo'],
                    "po_class"                            => $row['poClass'],
                    "vendor_id"                           => $vendor_id,
                    "buyer_location_id"                   => $buyer_location_id,
                    "purorg"                              => $row['purorg'],
                    "purchase_organisation_id"            => $purorgInfo['id'],
                    "company_code"                        => $row['companyCode'],
                    "company_id"                          => $companyInfo['id'],
                    "currency_code"                       => $row['currency'],
                    "currency_id"                         => $currenyInfo['id'],
                    "inco_term_code"                      => $row['incoTerm'],
                    "inco_term_id"                        => $incotermInfo['id'],
                    "payment_term_code"                   => $row['paymentTerm'],
                    "terms_of_payment_id"                 => $paymenttermInfo['id'],
                    "purchase_group"                      => $row['purGroup'],
                    // "purchase_group_id"                   => $purgroupInfo['id'],
                    "storage_loc"                         => $row['storageLoc'],
                    "storage_locations_id"                => $storagelocInfo['id'],
                    'log'                                 => ($row['ammendCount'] == '') ? 'Purchase Order updated successfully' : 'System successfully fetched P.O Amended'
                ];

                // echo '<pre>';
                // echo ($row['ammendCount'] == '') ? 'Purchase Order updated successfully' : 'System successfully fetched P.O Amended';
                // print_r($purchase_order_id['id']);
                // print_r($purchaseOrderData);
                // exit;


                //Po Items Array
                // "" - "Open PO","S" - "Blocked PO","l"- "Deleted PO",
                if ($row['poItemStatus'] == 'S') {
                    $is_restricted = 3;
                } else if ($row['poItemStatus'] == 'L') {
                    $is_restricted = 4;
                } else {
                    $is_restricted = 0;
                }


                $poItemData = [
                    "token"                 => $row['token'],
                    "material_division_id"  => $materialInfo['division_id'],
                    "material_group_id"     => $materialInfo['group_id'],
                    "material_id"           => $materialInfo['id'],
                    "material_code"         => $row['materialCode'],
                    "uom"                   => $row['uom'],
                    "validity_date"         => (!empty($row['validityDate']) && $row['validityDate'] != '00.00.0000') ? date('Y-m-d', strtotime($row['validityDate'])) : null,
                    "quantity"              => $row['quantity'],
                    "po_quantity"           => $row['quantity'],
                    "rate_per_unit"         => $row['perUnit'],
                    "delivery_date"         => (!empty($row['deliveryDate']) && $row['deliveryDate'] != '00.00.0000') ? date('Y-m-d', strtotime($row['deliveryDate'])) : null,
                    "is_restricted"         => $is_restricted,
                    "po_accz_ass"           => $row['poAcczAss'],
                    "po_item_cat"           => $row['poItemCat'],
                    "net_price"             => $row['netPrice'],
                    "ass_value"             => $row['assValue'],
                    "tax_amt"               => $row['taxAmt'],
                    "item_amt"              => $row['itemAmt'],
                    "ref_po"                => $row['refPO'],
                    "po_item"               => $row['poItem'],
                    "po_item_schedule"      => $row['poItemSchedule'],
                    "hsn_code"              => $row['hsnCode'],
                    "tax_code"              => $row['taxCode'],
                    "pr_no"                 => $row['prNo'],
                    "pr_item"               => $row['prItem'],
                    "storage_loc"           => $row['storageLoc'],
                    "storage_locations_id"  => $storagelocInfo['id'],
                    "inco_term_code"        => $row['incoTerm'],
                    "inco_term_id"          => $incotermInfo['id'],
                    "shor_text"             => $row['shorText'],
                    "init_po_rel_date"      => (!empty($row['InitPORelDate']) && $row['InitPORelDate'] != '00-00-0000') ? date('Y-m-d', strtotime($row['InitPORelDate'])) : null,
                    "last_ammend_date"      => (!empty($row['lastAmmendDate']) && $row['lastAmmendDate'] != '00-00-0000') ? date('Y-m-d', strtotime($row['lastAmmendDate'])) : null,
                    "ammend_count"           => $row['ammendCount'],
                    "remarks"                => $row['Remarks']
                ];


                if (!empty($purchase_order_id['id'])) {
                    // Update existing Purchase Order
                    $po_header = $this->PurchaseOrders->get($purchase_order_id['id']);
                    $POEntity = $this->PurchaseOrders->patchEntity($po_header, $purchaseOrderData);
                } else {
                    // Add new fields for a new Purchase Order
                    $purchaseOrderData["created_date"]  = date('Y-m-d');
                    $purchaseOrderData["number"]        = $row['poNo'];
                    // Create new Purchase Order
                    $POEntity = $this->PurchaseOrders->newEntity($purchaseOrderData);
                }


                // Save the entities
                if ($this->PurchaseOrders->save($POEntity)) {

                    $purchase_order_id = $POEntity->id;

                    // Prepare item entity (update or insert)
                    if ($row['ammendCount'] == '') {
                        // Create new item
                        $poItemData["purchase_order_id"]        = $purchase_order_id;
                        $poItemData["purchase_order_number"]    = $row['poNo'];
                        $poItemData["token"]                    = $row['token'];
                        $poItemData['log']                      = 'System successfully fetched P.O item';
                        $poItemsEntity = $this->PurchaseOrderItems->newEntity($poItemData);
                    } else {
                        $poItemEntity = $this->PurchaseOrderItems->find()
                            ->where(['purchase_order_number' => $row['poNo'], 'uom' => $row['uom'], 'material_code' => $row['materialCode'], "po_item_schedule" => $row['po_item_schedule']])
                            ->first();

                        if (!empty($poItemEntity)) {
                            // Update existing item
                            $poItemData['log']      = 'System successfully fetched P.O item Amendment';
                            $poItemData['status']   = 'Amended';

                            $poItemsEntity = $this->PurchaseOrderItems->patchEntity($poItemEntity, $poItemData);
                        }
                    }


                    // Save Purchase Order Item and handle errors
                    if ($this->PurchaseOrderItems->save($poItemsEntity)) {
                        $successCount++;
                        $exportSuccessData[] = $poItemsEntity;
                        $poitems_id = $poItemsEntity['id'];
                        $this->poMailCreate($poitems_id);
                    } else {
                        $errorCount++;
                        $errors = $poItemsEntity->getErrors();
                        // Initialize an array to store compiled error messages
                        $errorMessages = [];
                        // Loop through each field and its corresponding error(s)
                        foreach ($errors as $field => $fieldErrors) {
                            foreach ($fieldErrors as $errorKey => $errorMessage) {
                                $errorMessages[] = "$field: $errorMessage";  // Combine field name with error message
                            }
                        }
                        // Compile error messages into a string or an array
                        $exportEntity['error_info'] = implode(", ", $errorMessages); // Comma-separated string

                        // Add the entity with error information to error tracking array
                        $exportErrorData[] = $exportEntity;
                    }
                } else {
                    $errorCount++;
                    $errors = $POEntity->getErrors();
                    // Initialize an array to store compiled error messages
                    $errorMessages = [];
                    // Loop through each field and its corresponding error(s)
                    foreach ($errors as $field => $fieldErrors) {
                        foreach ($fieldErrors as $errorKey => $errorMessage) {
                            $errorMessages[] = "$field: $errorMessage";  // Combine field name with error message
                        }
                    }
                    // Compile error messages into a string or an array
                    $exportEntity['error_info'] = implode(", ", $errorMessages); // Comma-separated string

                    // Add the entity with error information to error tracking array
                    $exportErrorData[] = $exportEntity;
                }

                //                } else {
                //                    // If validation errors, collect the error data
                //                    $errorCount++;
                //                    $exportEntity['error_info'] = $errorInfo;
                //                    $exportErrorData[] = $exportEntity; // Add the row with errors to the error data array
                //
                //                }
            }

            // Return JSON response after processing the batch
            return $this->jsonResponse([
                "status" => "success",
                'code' => 200,
                'payload_count' => $payloadCount,
                'success_count' => $successCount,
                'error_count' => $errorCount,
                'error_data' => $exportErrorData,
            ]);
        }
    }

    public function poshowhistorybyid(Request $request)
    {
        $val = $_REQUEST['val'];
        $poversion = $_REQUEST['poversion'];



        $clist = DB::table('purchase_order_items_update')->where('id', $val)->orderBy('id', 'asc')->get();


        //  $clist = DB::table('po_history')->where('refid', '=', $val)->orderBy('id', 'asc')->get();
        $pid = DB::table('purchase_order_items_update')->where('id', $val)->first()->pid;
        $poid = DB::table('purchase_order_items_update')->where('id', $val)->first()->purchase_order_id; //exit();
        $material_code = DB::table('purchase_order_items')->where('id', $pid)->where('poVersion', $poversion)->where('purchase_order_id', $poid)->first()->material_code;
        $material_desc = DB::table('purchase_order_items')->where('id', $pid)->where('poVersion', $poversion)->where('purchase_order_id', $poid)->first()->shor_text;
        $pono = DB::table('purchase_order_items')->where('id', $pid)->where('poVersion', $poversion)->where('purchase_order_id', $poid)->first()->purchase_order_number;
        $poqty = DB::table('purchase_order_items')->where('id', $pid)->where('poVersion', $poversion)->where('purchase_order_id', $poid)->first()->quantity;
        $i = 1;
        $output  = "";

        // First table (fixed at the top)
        $output .= '<div style="position: sticky; top: 0; z-index: 1050; background: white;">';
        $output .= ' <table class="table mb-0">';
        $output .= '   <tr>';
        $output .= '     <td class="text-end">';
        $output .= '      <img src="../images/close.png" onclick="allhistoryclose();" width="30" height="30" /> ';
        $output .= '     </td>';
        $output .= '     <td colspan="10">';
        $output .= '       <h4 class="mb-0" style="color: blue;">';
        $output .= '         <strong>Supplier History (Po No : ' . $pono . ' &nbsp;&nbsp;Item Code : ' . $material_code . ' &nbsp;&nbsp; Item Desc : ' . $material_desc . ' &nbsp;&nbsp; Qty : <span style="color:green">' . $poqty . '</span>)</strong>';
        $output .= '       </h4>';
        $output .= '     </td>';

        $output .= '   </tr>';
        $output .= ' </table>';
        $output .= '</div>';

        // Second table (scrollable 200px height)
        $output .= '<div class="table-responsive" style="max-height: 200px; overflow-y: auto;">';
        $output .= ' <table class="table table-striped table-bordered">';
        $output .= '<thead  style="position: sticky; top: 0; background:#E6F7FF ; color: black; z-index: 1;">';
        $output .= '     <tr>';
        $output .= '       <th>#</th><th>User</th><th>Po No</th><th>Version</th><th>Po Item</th><th>Material Code</th><th>Material Desc</th>';
        $output .= '       <th>Supplier Proposed Qty</th><th>Supplier Proposed Date</th><th>Supplier Message</th>';
        $output .= '       <th>Buyer Proposed Qty</th><th>Buyer Proposed Date</th><th>Buyer Message</th>';
        $output .= '       <th>Status</th>';
        $output .= '     </tr>';
        $output .= '   </thead>';
        $output .= '   <tbody>';

        foreach ($clist as $list) {
            $status = $list->status == "1" ? "Closed" : "Open";
            $poitem = DB::table('purchase_order_items')->where('id', $list->pid)->value('po_item');
            $delivery_date = !empty($list->delivery_date) ? \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y') : "";
            $buyer_delivery_date = !empty($list->buyer_delivery_date) ? \Carbon\Carbon::parse($list->buyer_delivery_date)->format('d-M-Y') : "";
            $output .= '<tr>';
            $output .= '  <td>' . $i++ . '</td>';
            $output .= '  <td><img src="../images/' . $list->user . '" style="width:50px;height:50px;"/></td>';
            $output .= '  <td>' . $pono . '</td>';
            $output .= '  <td>' . $list->poVersion . '</td>';
            $output .= '  <td>' . $poitem . '</td>';
            $output .= '  <td>' . $material_code . '</td>';
            $output .= '  <td>' . $material_desc . '</td>';
            $output .= '  <td>' . $list->delivery_qty . '</td>';
            $output .= '  <td>' . $delivery_date . '</td>';
            $output .= '  <td>' . $list->comments . '</td>';
            $output .= '  <td>' . $list->buyer_delivery_qty . '</td>';
            $output .= '  <td>' . $buyer_delivery_date . '</td>';
            $output .= '  <td>' . $list->buyer_comments . '</td>';

            $output .= '  <td>' . $status . '</td>';
            $output .= '</tr>';
        }

        $output .= '   </tbody>';
        $output .= ' </table>';
        $output .= '</div>';
        return $output;
    }
    public function poshowhistory(Request $request)
    {
        //  $val= $_REQUEST['val'];
        $poitem = $_REQUEST['poitem'];
        $po = $_REQUEST['po'];
        $poversion = $_REQUEST['poversion'];
        $refid = DB::table('purchase_order_items')->where('purchase_order_number', $po)
            ->where('po_item', $poitem)->where('poVersion', $poversion)
            ->first()->purchase_order_id;

        $clist = DB::table('purchase_order_items_update')->where('purchase_order_id', $refid)->orderBy('id', 'asc')->get();


        //$clist = DB::table('po_history')->where('purchase_order_number', '=', $po)->where('status', '=', '1')->orderBy('pid', 'asc')->get();

        $material_code = DB::table('purchase_order_items')->where('purchase_order_number', $po)->where('poVersion', $poversion)->first()->material_code;
        $material_desc = DB::table('purchase_order_items')->where('purchase_order_number', $po)->where('poVersion', $poversion)->first()->shor_text;
        $pono = DB::table('purchase_order_items')->where('purchase_order_number', $po)->where('poVersion', $poversion)->first()->purchase_order_number;
        $poqty = DB::table('purchase_order_items')->where('purchase_order_number', $po)->where('poVersion', $poversion)->first()->quantity;
        $i = 1;
        $output  = "";

        // First table (fixed at the top)
        $output .= '<div style="position: sticky; top: 0; z-index: 1050; background: white;">';
        $output .= ' <table class="table mb-0">';
        $output .= '   <tr>';
        $output .= '     <td class="text-end">';
        $output .= '      <img src="../images/close.png" onclick="allhistoryclose();" width="30" height="30" /> ';
        $output .= '     </td>';
        $output .= '     <td colspan="10">';
        $output .= '       <h4 class="mb-0" style="color: blue;">';
        $output .= '         <strong>Supplier History (Po No : ' . $pono . ' &nbsp;&nbsp;Item Code : ' . $material_code . ' &nbsp;&nbsp; Item Desc : ' . $material_desc . ' &nbsp;&nbsp; Qty : <span style="color:green">' . $poqty . '</span>)</strong>';
        $output .= '       </h4>';
        $output .= '     </td>';

        $output .= '   </tr>';
        $output .= ' </table>';
        $output .= '</div>';

        // Second table (scrollable 200px height)
        $output .= '<div class="table-responsive" style="max-height: 200px; overflow-y: auto;">';
        $output .= ' <table class="table table-striped table-bordered">';
        $output .= '<thead  style="position: sticky; top: 0; background:#E6F7FF ; color: black; z-index: 1;">';
        $output .= '     <tr>';
        $output .= '       <th>#</th><th>User</th><th>Po No</th><th>Version</th><th>Po Item</th><th>Material Code</th><th>Material Desc</th>';
        $output .= '       <th>Supplier Proposed Qty</th><th>Supplier Proposed Date</th><th>Supplier Message</th>';
        $output .= '       <th>Buyer Proposed Qty</th><th>Buyer Proposed Date</th><th>Buyer Message</th>';
        $output .= '      <th>Status</th>';
        $output .= '     </tr>';
        $output .= '   </thead>';
        $output .= '   <tbody>';

        foreach ($clist as $list) {
            $pid = $list->pid;
            $status = $list->status == "1" ? "Closed" : "Open";
            $poitem = DB::table('purchase_order_items')->where('id', $pid)->first()->po_item;
            $delivery_date = !empty($list->delivery_date) ? \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y') : "";
            $buyer_delivery_date = !empty($list->buyer_delivery_date) ? \Carbon\Carbon::parse($list->buyer_delivery_date)->format('d-M-Y') : "";
            $output .= '<tr>';
            $output .= '  <td>' . $i++ . '</td>';
            $output .= '  <td><img src="../images/' . $list->user . '" style="width:50px;height:50px;"/></td>';
            $output .= '  <td>' . $pono . '</td>';
            $output .= '  <td>' . $list->poVersion . '</td>';
            $output .= '  <td>' . $poitem . '</td>';
            $output .= '  <td>' . $material_code . '</td>';
            $output .= '  <td>' . $material_desc . '</td>';
            $output .= '  <td>' . $list->delivery_qty . '</td>';
            $output .= '  <td>' . $delivery_date . '</td>';
            $output .= '  <td>' . $list->comments . '</td>';
            $output .= '  <td>' . $list->buyer_delivery_qty . '</td>';
            $output .= '  <td>' . $buyer_delivery_date . '</td>';
            $output .= '  <td>' . $list->buyer_comments . '</td>';
            $output .= '  <td>' . $status . '</td>';
            $output .= '</tr>';
        }

        $output .= '   </tbody>';
        $output .= ' </table>';
        $output .= '</div>';
        return $output;
    }

    public function getnotifydata(Request $request)
    {
        $pono = $_REQUEST['pono'];
        $clist = DB::table('purchase_order_items')->where('purchase_order_number', '=', $pono)->orderBy('id', 'asc')->get();

        $i = 1;
        $output = "";
        $output .= '<div class="table-responsive" style="max-height: 300px; overflow-y: auto;">';
        $output .= ' <table class="table table-striped table-bordered">';
        $output .= ' <thead class="thead-dark"><tr><th scope="col">#</th><th scope="col">User</th><th scope="col">Po&nbsp;No</th><th scope="col">Version</th><th scope="col">OpenQty</th><th scope="col">Po&nbsp;Item</th><th scope="col">Material&nbsp;Code</th><th scope="col">Material&nbsp;Desc</th><th scope="col">Supplier&nbsp;Proposed&nbsp;Qty</th><th scope="col">Supplier&nbsp;Proposed&nbsp;Date</th><th scope="col">Supplier&nbsp;Message</th><th scope="col">Status</th></tr></thead>';
        $output .= ' <tbody>';
        foreach ($clist as $list) {
            $id = $list->id;
            $cnt = Po_history::where('pid', $id)->count();
            if ($cnt == 0) {
                $output .= '<tr><th>' . $i++ . '</th><td><img src="../images/Supplier.png" style="width: 40px;height: 40px;"/></td><td>' . $pono . '</td><td>' . $list->poVersion . '</td><td>' . $list->openQty . '</td><td>' . $list->po_item . '</td><td>' . $list->material_code . '</td><td>' . $list->shor_text . '</td><td>0</td><td></td><td ></td><td >Open</td></tr>';
            } else {


                $po_item = DB::table('purchase_order_items')->where('id', $id)->first()->po_item;
                $material_code = DB::table('purchase_order_items')->where('id', $id)->first()->material_code;
                $material_desc = DB::table('purchase_order_items')->where('id', $id)->first()->shor_text;
                $poqty = DB::table('purchase_order_items')->where('id', $id)->first()->quantity;

                $maxId = DB::table('po_history')->where('pid', $id)->where('user', 'Supplier.png')->max('id');

                $vqty = DB::table('purchase_order_items_update')
                    ->where('pid', $id)->where('user', 'Supplier.png')
                    ->sum('delivery_qty');
                $vpdate = DB::table('po_history')->where('id', $maxId)->first()->delivery_date;
                $vmessage = DB::table('po_history')->where('id', $maxId)->first()->comments;
                $vcreateddate = DB::table('po_history')->where('id', $maxId)->first()->createddate;
                $vstatus = DB::table('po_history')->where('id', $maxId)->first()->status;
                if ($vstatus == "1") {
                    $status = "Closed";
                } else {
                    $status = "Open";
                }
                $output .= '<tr><th>' . $i++ . '</th><td><img src="../images/Supplier.png" style="width: 50px;height: 50px;"/> </td><td>' . $pono . '</td><td>' . $list->poVersion . '</td><td>' . $list->openQty . '</td><td>' . $po_item . '</td><td>' . $material_code . '</td><td>' . $material_desc . '</td><td>' . $vqty . '</td><td>' . $vpdate . '</td><td>' . $vmessage . '</td><td ><font color="blue">' . $status . '</font></td></tr>';
            }
        }

        $output .= ' <tbody></table>';
        $output .= '</div>';
        return $output;
    }
    public function showmdrnotifydata(Request $request)
    {
        $pono = $_REQUEST['pono'];
        $clist = DB::table('mdr_asn_items')->where('mdr_po_no', '=', $pono)->orderBy('id', 'asc')->get();
        $pocurrentstatus = DB::table('mdr_asn')->where('mdr_po_no', '=', $pono)->first()->status;
        if ($pocurrentstatus == 'Supplier To Confirm MDR') {
            $Purchaseorders = new MDR_Asn();
            $Purchaseorders::where('mdr_po_no', $pono)->update(['status' => 'Buyer to Confirm / Accept MDR', 'asn_status' => 'Approved']);
        }

        $i = 1;
        $output = "";
        $output .= '<div class="modal-table-container">';
        $output .= ' <table class="table"><tr colspan="5"><td ><strong><h4><font color="blue" >Supplier ASN  ( Po No : ' . $pono . '   )</font></h4></strong></td><td><label class="login2 pull-left pull-left-pro">Are you sure  send Notification to Buyer?</label>&nbsp;<button type="button" class="btn btn-sm btn-warning login-submit-cs" value="' . $pono . '" onclick="mdrnotifytobuyer(this.value);">Yes</button>&nbsp; <input type="button" value="No" style="background-color:blue;" onclick="asnnotifyclose();" class="btn btn-sm btn-primary login-submit-cs"  /></td><td><img src="../images/close.png" onclick="asnnotifyclose();" width="30" height="30" /></td></tr></table>';
        $output .= '<table class="table">';
        $output .= ' <thead class="thead-dark"><tr><th scope="col">#</th><th scope="col">User</th><th scope="col">Po Item</th><th scope="col">Material Code</th><th scope="col">Material Desc</th><th scope="col">Schd Qty</th><th scope="col">Supplier Proposed Qty</th><th scope="col">Supplier Proposed Date</th><th scope="col">Supplier Message</th><th scope="col">Status</th></tr></thead>';
        $output .= ' <tbody>';
        foreach ($clist as $list) {
            $id = $list->id;
            $cnt = Vendor_asn_history::where('mdr_key_id', $id)->count();
            if ($cnt == 0) {
                $output .= '<tr><th>' . $i++ . '</th><td><img src="../images/Supplier.png" style="width: 40px;height: 40px;"/></td><td>' . $list->po_items . '</td><td>' . $list->material . '</td><td>' . $list->material_desc . '</td><td>' . $list->schd_qty . '</td><td>0</td><td></td><td ></td><td >Open</td></tr>';
            } else {


                $po_item = DB::table('mdr_asn_items')->where('id', $id)->first()->po_items;
                $material_code = DB::table('mdr_asn_items')->where('id', $id)->first()->material;
                $material_desc = DB::table('mdr_asn_items')->where('id', $id)->first()->material_desc;
                $poqty = DB::table('mdr_asn_items')->where('id', $id)->first()->schd_qty;

                $maxId = DB::table('vendor_asn_history')->where('mdr_key_id', $id)->where('user', 'Supplier.png')->max('id');

                $vqty = DB::table('vendor_asn_history')->where('id', $maxId)->first()->vendor_proposed_qty;
                $vpdate = DB::table('vendor_asn_history')->where('id', $maxId)->first()->dates;
                $vmessage = DB::table('vendor_asn_history')->where('id', $maxId)->first()->message;
                $vcreateddate = DB::table('vendor_asn_history')->where('id', $maxId)->first()->created_at;
                $vstatus = DB::table('vendor_asn_history')->where('id', $maxId)->first()->status;
                if ($vstatus == "1") {
                    $status = "Closed";
                } else {
                    $status = "Open";
                }
                $output .= '<tr><th>' . $i++ . '</th><td><img src="../images/Supplier.png" style="width: 50px;height: 50px;"/> </td><td>' . $po_item . '</td><td>' . $material_code . '</td><td>' . $material_desc . '</td><td>' . $poqty . '</td><td>' . $vqty . '</td><td>' . $vpdate . '</td><td>' . $vmessage . '</td><td ><font color="blue">' . $status . '</font></td></tr>';
            }
        }

        $output .= ' <tbody></table>';
        $output .= '</div>';
        return $output;
    }
    public function autocomplete(Request $request)
    {
        $search = $request->get('query');
        $vendorid = session()->get('vendor_id');
        $vendor_code = DB::table('vendor_users')->where('vendor_id', $vendorid)->first()->vendor_id;

        $results = PurchaseOrders::where('number', 'LIKE', "%{$search}%")
            ->where('vendor_id', $vendor_code)
            ->groupBy('number')
            ->limit(5)
            ->pluck('number');

        return response()->json($results);
    }


    public function downloadPOData(Request $request)
    {
        $pono = $request->get('pono');
        $poversion = $request->get('poversion');

        $data = DB::table('purchase_order_items')
            ->where('purchase_order_number', $pono)
            ->where('poVersion', $poversion)
            ->where('openQty', '!=', '0.000')
            ->orderBy('id', 'asc')
            ->get();
        // dd($data);
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Headers
        $headers = ['Id', 'PoNo', 'Version', 'Category', 'PoItem', 'SchdLineNo', 'MaterialCode', 'MaterialDescription', 'OpenQty', 'SupplierProposedQty', 'SupplierProposedDate', 'SupplierComments', 'BuyerProposedQty', 'BuyerProposedDate', 'BuyerComments', 'Status', 'SupplierCode', 'SupplierName', 'SupplierEmail', 'BuyerCode', 'BuyerName', 'BuyerEmail'];
        $sheet->fromArray($headers, NULL, 'A1');

        // Style header background (A1:H1)
        $sheet->getStyle('A1:V1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFFFFF00');

        // Data
        $rowIndex = 2;
        foreach ($data as $row) {
            $pid = $row->id;
            $purchase_order_id = $row->purchase_order_id;

            $vendorcode = DB::table('purchase_orders')->where('id', $purchase_order_id)->first()->vendor_id;
            $buyercode = DB::table('purchase_orders')->where('id', $purchase_order_id)->first()->buyerCode;

            $vbuyrid = DB::table('buyer_purchasegroup')->where('groupName', $buyercode)->first()->buyerid;
            $buyername = DB::table('buyer_users')->where('id', $vbuyrid)->first()->username;
            $buyeremail = DB::table('buyer_users')->where('id', $vbuyrid)->first()->email;


            $vendorname = DB::table('vendor_users')->where('vendor_id', $vendorcode)->first()->username;
            $vendoremail = DB::table('vendor_users')->where('vendor_id', $vendorcode)->first()->email;


            $category = DB::table('purchase_order_items')->where('id', $pid)->first()->POcat;
            $poitem = DB::table('purchase_order_items')->where('id', $pid)->first()->po_item;
            $poitemsch = DB::table('purchase_order_items')->where('id', $pid)->first()->po_item_schedule;
            $material = DB::table('purchase_order_items')->where('id', $pid)->first()->material_code;
            $material_desc = DB::table('purchase_order_items')->where('id', $pid)->first()->shor_text;
            $openQty = DB::table('purchase_order_items')->where('id', $pid)->first()->openQty;
            $status = DB::table('purchase_order_items')->where('id', $pid)->first()->po_status;

            $check = DB::table('purchase_order_items_update')->where('pid', $pid)->count();
            if ($check > 0) {
                $vendor_delivery_qty = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->delivery_qty;
                $vendor_delivery_date = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->delivery_date;
                $buyer_delivery_qty = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_delivery_qty;
                $buyer_delivery_date = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_delivery_date;
                $vendor_comments = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->comments;
                $buyer_comments = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_comments;
            } else {
                $vendor_delivery_qty = '0';
                $vendor_delivery_date = "";
                $vendor_comments = "";
                $buyer_delivery_qty = '0';
                $buyer_delivery_date = "";
                $buyer_comments = "";
            }


            if ($buyer_delivery_qty == "") {
                $buyer_delivery_date = "";
            }

            $sheet->fromArray([
                $row->id,
                $row->purchase_order_number,
                $row->poVersion,
                $category,
                $poitem,
                $poitemsch,
                $material,
                $material_desc,
                $openQty,
                $vendor_delivery_qty,
                $vendor_delivery_date,
                $vendor_comments,
                $buyer_delivery_qty,
                $buyer_delivery_date,
                $buyer_comments,
                $status,
                $vendorcode,
                $vendorname,
                $vendoremail,
                $buyercode,
                $buyername,
                $buyeremail
            ], NULL, 'A' . $rowIndex);
            $rowIndex++;
        }
        foreach (['J', 'K', 'L', 'M', 'N', 'O', 'P'] as $col) {
            $sheet->getColumnDimension($col)->setWidth(20);
        }
        // Apply blue fill to columns D to G for all rows
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('J2:L' . $lastRow)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFADD8E6');

        $sheet->getStyle('P2:P' . $lastRow)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF98FB98');


        // Output
        date_default_timezone_set('Asia/Kolkata');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $datetime = date('Y-m-d H:i:s'); // YearMonthDay_HourMinute
        header('Content-Disposition: attachment; filename="' . $pono . '_Supplier_po_download_' . $datetime . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
    public function uploadPOData(Request $request)
    {
        $file = $request->file('excel_file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        $insertedCount = 0;

        foreach (array_slice($rows, 1) as $row) {

            if ($row[15] == "Pending") {
                if (empty(array_filter($row))) {
                    continue;
                }
                $pid = $row[0];
                $openqty = $row[8];
                $vqty = $row[9];
                if ($row[10] != "") {
                    if (is_numeric($row[10])) {
                        // Convert Excel serial to PHP DateTime
                        $phpDate = Date::excelToDateTimeObject($row[10]);
                        $formattedDate = $phpDate->format('Y-m-d'); // or 'd-m-Y'
                    } else {
                        // Assume it's already a string and convert from d-m-Y
                        $phpDate = DateTime::createFromFormat('d-m-Y', $row[10]) ?: DateTime::createFromFormat('m/d/Y', $row[10]);
                        $formattedDate = $phpDate ? $phpDate->format('Y-m-d') : null;
                    }
                    $vdate = $formattedDate;
                } else {
                    $vdate = "";
                }

                $today = date('Y-m-d');
                if ($vqty == "") {
                    $vqty = 0;
                }
                // echo $vdate;echo $today;echo $vqty;echo $openqty;exit();
                if ((strtotime($vdate) > strtotime($today) || $vdate == "") && $vqty <= $openqty) {
                    $cnt = PurchaseOrderItemsUpdate::where('pid', $pid)->count();
                    if ($cnt == 0) {
                        if ($vqty != '0') {
                            $poupdate = new PurchaseOrderItemsUpdate();
                            $poupdate->pid = $pid;
                            $poupdate->purchase_order_id = DB::table('purchase_order_items')->where('id', $pid)->first()->purchase_order_id;
                            $poupdate->purchase_order_number = DB::table('purchase_order_items')->where('id', $pid)->first()->purchase_order_number;
                            $poupdate->delivery_qty = $row[9];
                            $poupdate->delivery_date = $vdate;
                            $poupdate->comments = $row[11];
                            $poupdate->createdby = '0';
                            $poupdate->createddate = date("Y-m-d");
                            $poupdate->buyer_delivery_date = "0000-00-00";
                            $poupdate->buyer_delivery_qty = "";
                            $poupdate->buyer_comments = "";
                            $poupdate->buyer_createdby = '0';
                            $poupdate->buyer_createddate = '';
                            $poupdate->user = 'Supplier.png';
                            $poupdate->status = "0";
                            $poupdate->poVersion = $row[2];
                            $poupdate->confirm_date = '';
                            $poupdate->save();

                            $maxId = DB::table('purchase_order_items_update')->max('id');


                            $pohist = new Po_history();
                            $pohist->purchase_order_number = DB::table('purchase_order_items')->where('id', $pid)->first()->purchase_order_number;
                            $pohist->refid = $maxId;
                            $pohist->pid = $pid;
                            $pohist->delivery_date = $vdate;
                            $pohist->delivery_qty = $row[9];
                            $pohist->comments = $row[11];
                            $pohist->createdby =  '0';;
                            $pohist->createddate = date("Y-m-d");
                            $pohist->user = 'Supplier.png';
                            $pohist->buyer_delivery_date = "";
                            $pohist->buyer_delivery_qty = "";
                            $pohist->buyer_comments = "";
                            $pohist->buyer_createdby = "";
                            $pohist->poVersion =  $row[2];
                            $pohist->buyer_createddate = "";
                            $pohist->save();


                            $this->helper->one_time_message('success', 'Saved Successfully');
                        }
                    }
                } else {
                    $this->helper->one_time_message('error', 'File Upload Failed, Qty or Date wrong');
                }
            }
        }

        return back()->with('success', "$insertedCount records inserted successfully.");
    }
    public function downloadPoDoc($pono)
    {
        $poDoc = DB::table('purchase_order_items')
            ->where('purchase_order_number', $pono)
            ->first()->poDoc ?? null;

        if (!$poDoc) {
            return redirect()->back()->with('error', 'No document found.');
        }

        // Decode the Base64
        $pdfData = base64_decode($poDoc);

        // Return as downloadable file
        return response($pdfData)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="PO_' . $pono . '.pdf"');
    }
}
