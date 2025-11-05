<?php

namespace App\Http\Controllers\Buyer;
//require 'vendor/autoload.php';
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;
use App\Models\Buyer;
use App\Models\RoleAdmin;
use App\Models\PermissionRole;
use App\Models\Po_history;
use App\Models\Vendor_asn_history;
use App\Models\Quick_source;
use App\Models\Qacount;
use App\Models\Roles;
use Illuminate\Support\Facades\Http;
use App\Models\PurchaseOrders;
use App\Models\MDR_Asn;
use App\Models\PurchaseOrderItems;
use App\Models\Qasetting;
use App\Models\PurchaseOrderItemsUpdate;
use App\Models\BuyerLocations;
use App\Models\MaterialDivisions;
use App\Models\MaterialGroups;
use App\Models\Materials;
use App\Http\Helpers\Common;
use Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\DataTables\AdminuserDataTable;
use App\Models\Announcement;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VendorAsnExport;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\IOFactory;
use DateTime;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;

class BuyerController extends Controller
{
    protected $helper;

    public function __construct()
    {
        $this->helper = new Common;
    }

    public function notifytovendor(Request $request)
    {
        $pono =  $_REQUEST['pono'];
        $buyerauthid = Auth::guard('buyer')->id();
        //Mail Fn


        $po = PurchaseOrders::where('number', $pono)->where('buyerid', $buyerauthid)->first(); // adjust query to match your schema

        $poItems = PurchaseOrders::where('number', $pono)->orderBy('id', 'asc')->get();

        if ($po) {
            // Send mail to Vendor
            Mail::send('buyer.emails.pobuyerconfirmtovendor', [
                'username' => $po->suppName,
                'poItems'  => $poItems,
            ], function ($mail) use ($po) {
                $mail->to($po->supplierEmail)->subject('Purchase Order DELIVERY DATES are CHANGED');
            });
        }

        //Mail End

        $Purchaseorders = new purchaseorders();
        $Purchaseorders::where('number', $pono)->update(['notifytovendor' => '1', 'notifytobuyer' => '0', 'status' => 'Vendor To Update PO Delivery Date']);

        return "ok";
    }

    public function confirmnotifytovendor(Request $request)
    {
        $pono =  $_REQUEST['pono'];
        $buyerauthid = Auth::guard('buyer')->id();

        $po = PurchaseOrders::where('number', $pono)->where('buyerid', $buyerauthid)->first(); // adjust query to match your schema

        $poItems = PurchaseOrders::where('number', $pono)->orderBy('id', 'asc')->get();

        if ($po) {
            // Send mail to Vendor
            Mail::send('buyer.emails.pobuyerconfirmtovendor', [
                'username' => $po->suppName,
                'poItems'  => $poItems,
            ], function ($mail) use ($po) {
                $mail->to($po->supplierEmail)->subject('Purchase Order DELIVERY DATES are ACCEPTED');
            });
        }



        $pocurrentstatus = Purchaseorders::where('number', $pono)->first()->status;
        if ($pocurrentstatus == 'Buyer to Confirm / Accept PO Delivery Date') {
            $Purchaseorders = new PurchaseOrders();
            $Purchaseorders::where('number', $pono)->update(['status' => 'PO Confirmed By Buyer']);
            $PurchaseOrderItems = new PurchaseOrderItems();
            $PurchaseOrderItems::where('purchase_order_number', $pono)->update(['po_status' => 'Completed']);
        }
        $Purchaseorders = new purchaseorders();
        $Purchaseorders::where('number', $pono)->update(['notifyconfirmtovendor' => '1', 'notifytovendor' => '1', 'notifytobuyer' => '1', 'confirmdate_acceptedbybuyer' => date("Y-m-d")]);


        //Post api to sap

        $poItems = [];
        $xlist = DB::table('purchase_order_items_update')->where('purchase_order_number', $pono)->orderBy('id', 'asc')->get();
        foreach ($xlist as $list) {
            $pid = $list->pid;
            $Poupdate = new PurchaseOrderItemsUpdate();
            $Poupdate::where('purchase_order_number', $pono)->where('pid', $pid)->update(['status' => '1']);



            $material_code = DB::table('purchase_order_items')->where('id', $list->pid)->first()->material_code;
            $plant = DB::table('purchase_order_items')->where('id', $list->pid)->first()->storage_loc;
            $po_item = DB::table('purchase_order_items')->where('id', $list->pid)->first()->po_item;
            $po_item_schd = DB::table('purchase_order_items')->where('id', $list->pid)->first()->po_item_schedule;
            $buyer_delivery_qty = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_delivery_qty;
            $buyer_delivery_date = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_delivery_date;
            //            $poItems[] = [
            //                'Ebeln'    => $pono,
            //                'Ebelp'    => $po_item,
            //                'Etenr'    => $po_item_schd,
            //                'Plant'    => $plant,
            //                'Material' => $material_code,
            //                'ConfQty'  => $buyer_delivery_qty,
            //                'ConfDate' => $buyer_delivery_date
            //            ];
        }

        // Build the full JSON structure
        //        $payload = [
        //            'd' => [
        //                'UpdateDate' => date('d.m.Y'),
        //                'POITEM' => [
        //                    'results' => $poItems
        //                ]
        //            ]
        //        ];
        //
        //        // Send POST API call
        //        $response = Http::withHeaders([
        //            'Content-Type' => 'application/json',
        //            'Accept' => 'application/json'
        //        ])->post('http://10.15.11.128:8000/sap/opu/odata/sap/ZVPN_API_SRV/POHDRSet?sap-client=500', $payload);
        //
        //        // Handle response
        //        if (!$response->successful()) {
        //            Log::error('SAP POST Failed: ' . $response->body());
        //            return response()->json(['message' => 'SAP Update Failed'], 500);
        //        }

        //api close


        return "ok";
    }
    public function dashboard(Request $request)
    {
        $buyerauthid = Auth::guard('buyer')->id();
        $buyerid = DB::table('buyer_users')->where('id', $buyerauthid)->first()->buyer_id;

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

        //1st

        $totpo = DB::table('purchase_orders')->where('purchase_orders.buyerid', '=', $buyerauthid)->distinct('number')->count('number');
        $totpovalue = DB::table('purchase_orders')->where('purchase_orders.buyerid', '=', $buyerauthid)->sum('totalvalue');

        if ($totpo == 0) {
            $totpovalue = 0;
        }
        //2nd

        $poackpending = DB::table('purchase_orders')->where('purchase_orders.buyerid', '=', $buyerauthid)->where('po_acknowledge_date', '')->count();
        $poackpendingvalue = DB::table('purchase_orders')->where('purchase_orders.buyerid', '=', $buyerauthid)->where('po_acknowledge_date', '')->sum('totalvalue');



        //3rd

        $podeliverypendingCount = DB::table('purchase_orders')
            ->where('purchase_orders.buyerid', '=', $buyerauthid)
            ->where('notifytobuyer', '0')
            ->groupBy('number')
            ->select('number')
            ->get()
            ->count();
        $podeliverypendingvalue = DB::table('purchase_orders')->where('purchase_orders.buyerid', '=', $buyerauthid)->where('purchase_orders.notifytobuyer', '0')->sum('totalvalue');


        //4th

        $pendingwithbuyer = DB::table('purchase_orders')
            ->where('buyerid', $buyerauthid)
            ->where('notifytobuyer', '0')
            ->groupBy('number')
            ->select('number')
            ->get()
            ->count();
        $pendingwithbuyervalue = DB::table('purchase_orders')->where('purchase_orders.buyerid', $buyerauthid)->where('purchase_orders.notifytobuyer', '0')->sum('totalvalue');


        //5th

        $pendingasnrequest = DB::table('mdr_asn')
            ->where('buyerid', $buyerauthid)
            ->where('notifytobuyer', '0')
            ->select('mdr_po_no')
            ->groupBy('mdr_po_no')
            ->get()
            ->count();

        $pendingasnrequestvalue = DB::table('mdr_asn')
            ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
            ->where('mdr_asn.buyerid', $buyerauthid)->where('mdr_asn.notifytobuyer', '0')
            ->select(DB::raw('SUM(mdr_asn_items.schd_qty *  mdr_asn_items.item_unit_price) as total'))
            ->value('total');
        if ($pendingasnrequest == 0) {
            $pendingasnrequestvalue = 0;
        }

        //6th

        $pendingasnwithvendor = DB::table('mdr_asn')->where('buyerid', $buyerauthid)->where('notifytovendor', '0')->select('mdr_po_no')
            ->groupBy('mdr_po_no')
            ->get()
            ->count();
        $pendingasnwithvendorvalue = DB::table('mdr_asn')
            ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
            ->where('mdr_asn.buyerid', $buyerauthid)->where('mdr_asn.notifytovendor', '0')
            ->select(DB::raw('SUM(mdr_asn_items.schd_qty *  mdr_asn_items.item_unit_price) as total'))
            ->value('total');

        if ($pendingasnwithvendor == 0) {
            $pendingasnwithvendorvalue = 0;
        }



        //7th

        $completedasn = DB::table('mdr_asn')->where('buyerid', $buyerauthid)->where('notifyconfirmtovendor', '1')->select('mdr_po_no')
            ->groupBy('mdr_po_no')
            ->get()
            ->count();
        $completedasnvalue = DB::table('mdr_asn')
            ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
            ->where('mdr_asn.buyerid', $buyerauthid)->where('notifyconfirmtovendor', '1')
            ->select(DB::raw('SUM(mdr_asn_items.schd_qty *  mdr_asn_items.item_unit_price) as total'))
            ->value('total');
        if ($completedasn == 0) {
            $completedasnvalue = 0;
        }

        //8th

        $pocompleted = DB::table('purchase_orders')->where('buyerid', $buyerauthid)->where('notifyconfirmtovendor', '1')->count();

        $pocompletedvalue = DB::table('purchase_orders')->where('purchase_orders.buyerid', $buyerauthid)->where('purchase_orders.notifyconfirmtovendor', '1')->sum('totalvalue');


        $announcelist = Announcement::where('last_date', '>=', date('Y-m-d'))
            ->orderBy('id', 'desc')
            ->get();
        return view('buyer.dashboard', compact(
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
    public function postatus(Request $request)
    {

        $buyerauthid = Auth::guard('buyer')->id();
        $buyerid = DB::table('buyer_users')->where('id', $buyerauthid)->first()->buyer_id;

        $type = $request['type'];
        $i = 1;
        $recordlist = [];
        $grouplist = DB::table('buyer_purchasegroup')->where('buyerid', $buyerauthid)->orderBy('id', 'asc')->get();


        if ($type == 'totalpo') {
            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->where('purchase_orders.buyerid', '=', $buyerauthid)
                //                    ->where(function ($query) {
                //                        $query->where('purchase_order_items.po_status', 'Pending')
                //                            ->orWhere('purchase_order_items.postatus', 'Amended');
                //                    })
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
                ->join('purchase_order_items', 'purchase_orders.number', '=', 'purchase_order_items.purchase_order_number')
                ->where('purchase_orders.buyerid', '=', $buyerauthid)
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
                ->join('purchase_order_items', 'purchase_orders.number', '=', 'purchase_order_items.purchase_order_number')
                ->where('purchase_orders.buyerid', '=', $buyerauthid)
                ->where('purchase_orders.notifytobuyer', '0')
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            $status = "Pending Confirmation Date";
        }


        if ($type == 'pendingwithbuyer') {

            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_orders.number', '=', 'purchase_order_items.purchase_order_number')
                ->where('purchase_orders.buyerid', '=', $buyerauthid)
                ->where('purchase_orders.notifytobuyer', '0')
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            $status = "PO Pending With Buyer";
        }


        if ($type == 'completedpo') {

            $recordlist = DB::table('purchase_orders')
                ->join('purchase_order_items', 'purchase_orders.number', '=', 'purchase_order_items.purchase_order_number')
                ->where('purchase_orders.buyerid', '=', $buyerauthid)
                ->where('purchase_orders.notifyconfirmtovendor', '1')
                ->groupBy('purchase_orders.number')
                ->orderBy('purchase_orders.id', 'desc')
                ->orderBy('purchase_order_items.postatus', 'asc')
                ->orderBy('purchase_orders.document_date', 'desc')
                ->get();
            $status = "Completed POs";
        }

        $recordlistnew = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->where('purchase_orders.buyerid', '=', $buyerauthid)
            //                ->where(function ($query) {
            //                    $query->where('purchase_order_items.po_status', 'Pending')
            //                        ->orWhere('purchase_order_items.postatus', 'Amended');
            //                })
            ->groupBy('purchase_orders.number')
            ->orderBy('purchase_orders.id', 'desc')
            ->orderBy('purchase_order_items.postatus', 'asc')
            ->orderBy('purchase_orders.document_date', 'desc')
            ->get();


        $materiallist = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->where('purchase_orders.buyerid', '=', $buyerauthid)
            ->groupBy('purchase_order_items.material_code')
            ->orderBy('purchase_order_items.id', 'desc')
            ->get();


        $purlist = DB::table('purchase_orders')
            ->where('purchase_orders.buyerid', '=', $buyerauthid)
            ->groupBy('purchase_orders.purorg')
            ->orderBy('purchase_orders.id', 'desc')
            ->get();


        return view('buyer.postatus', compact('recordlist', 'buyerauthid', 'i', 'buyerid', 'status', 'recordlistnew', 'materiallist', 'purlist'));
    }
    public function asnstatus(Request $request)
    {

        $buyerauthid = Auth::guard('buyer')->id();
        $buyerid = DB::table('buyer_users')->where('id', $buyerauthid)->first()->buyer_id;

        $type = $request['type'];
        $i = 1;

        $grouplist = DB::table('buyer_purchasegroup')->where('buyerid', $buyerauthid)->orderBy('id', 'asc')->get();



        if ($type == 'pendingasnrequest') {


            $recordlist = DB::table('mdr_asn')
                ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
                ->where('mdr_asn.buyerid', $buyerid)->where('mdr_asn.notifytobuyer', '0')
                ->groupBy('mdr_asn.mdr_po_no')
                ->orderBy('mdr_asn.id', 'desc')
                ->get();
            $status = "Pending Material Despatch Request";
        }



        if ($type == 'completedasn') {

            $recordlist = DB::table('mdr_asn')
                ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
                ->where('mdr_asn.buyerid', $buyerid)->where('notifyconfirmtovendor', '1')
                ->groupBy('mdr_asn.mdr_po_no')
                ->orderBy('mdr_asn.id', 'desc')
                ->get();
            $status = "Completed ASNs";
        }

        if ($type == 'pendingasnwithvendor') {

            $recordlist = DB::table('mdr_asn')
                ->join('mdr_asn_items', 'mdr_asn.mdr_po_no', '=', 'mdr_asn_items.mdr_po_no')
                ->where('mdr_asn.buyerid', $buyerid)->where('mdr_asn.notifytovendor', '0')
                ->groupBy('mdr_asn.mdr_po_no')
                ->orderBy('mdr_asn.id', 'desc')
                ->get();
            $status = "Pending ASN With Vendor";
        }

        $mdrplant = DB::table('mdr_asn')

            ->where('buyerid', $buyerid)
            ->groupBy('mdr_plant')
            ->orderBy('id', 'desc')
            ->get();

        $mdr_buyer_name = DB::table('mdr_asn')
            ->where('buyerid', $buyerid)
            ->groupBy('mdr_buyer_name')
            ->orderBy('id', 'desc')
            ->get();

        $asnno = DB::table('mdr_asn')
            ->where('buyerid', $buyerid)->where('asn_no', '!=', '')
            ->groupBy('asn_no')
            ->orderBy('id', 'desc')
            ->get();

        $vendorlist = DB::table('mdr_asn')
            ->join('vendor_users', 'vendor_users.vendor_id', '=', 'mdr_asn.vendor_id')
            ->where('mdr_asn.buyerid', $buyerid)
            ->groupBy('vendor_users.vendor_id')
            ->orderBy('vendor_users.id', 'desc')
            ->get();



        return view('buyer.asnstatus', compact('recordlist', 'i', 'buyerid', 'status', 'mdrplant', 'vendorlist', 'mdr_buyer_name', 'asnno'));
    }
    public function purchase_orders()
    {
        $buyerauthid = Auth::guard('buyer')->id();
        $buyerid = DB::table('buyer_users')->where('id', $buyerauthid)->first()->buyer_id;


        $recordlist = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->where('purchase_orders.buyerid', '=', $buyerauthid)
            ->groupBy('purchase_orders.number')
            ->orderBy('purchase_orders.id', 'desc')
            ->orderBy('purchase_order_items.postatus', 'asc')
            ->orderBy('purchase_orders.document_date', 'desc')
            ->get();

        //  dd($recordlist);

        $recordlistnew = DB::table('purchase_orders')
            ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->where('purchase_orders.buyerid', '=', $buyerauthid)

            ->groupBy('purchase_orders.number')
            ->orderBy('purchase_orders.id', 'desc')
            ->orderBy('purchase_order_items.postatus', 'asc')
            ->orderBy('purchase_orders.document_date', 'desc')
            ->get();



        $materiallist = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->where('purchase_orders.buyerid', '=', $buyerauthid)
            ->groupBy('purchase_order_items.material_code')
            ->orderBy('purchase_order_items.id', 'desc')
            ->get();


        $purlist = DB::table('purchase_orders')
            ->where('purchase_orders.buyerid', '=', $buyerauthid)
            ->groupBy('purchase_orders.purorg')
            ->orderBy('purchase_orders.id', 'desc')
            ->get();

        $i = 1;
        return view('buyer.purchase-orders', compact('i', 'buyerauthid', 'buyerid', 'recordlist', 'materiallist', 'purlist', 'recordlistnew'));
    }

    public function purchase_orders_filter()
    {
        $buyerauthid = Auth::guard('buyer')->id();
        $buyerid = DB::table('buyer_users')->where('id', $buyerauthid)->first()->buyer_id;

        $i = 1;

        $materiallist = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->where('purchase_orders.buyerid', '=', $buyerauthid)
            ->groupBy('purchase_order_items.material_code')
            ->orderBy('purchase_order_items.id', 'desc')
            ->get();


        $purlist = DB::table('purchase_orders')
            ->where('purchase_orders.buyerid', '=', $buyerauthid)
            ->groupBy('purchase_orders.purorg')
            ->orderBy('purchase_orders.id', 'desc')
            ->get();

        $pono = trim($_REQUEST['pono']);


        $podateRange = trim($_REQUEST['podate']);
        $pofromdate = substr($podateRange, 0, 10);
        $potodate = substr($podateRange, 14, 25);


        $view = trim($_REQUEST['view']);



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
            ->where('purchase_orders.buyerid', '=', $buyerauthid);


        if (!empty($pono)) {
            $query->where('purchase_orders.number', $pono);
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
            ->where('purchase_orders.buyerid', '=', $buyerauthid)

            ->groupBy('purchase_orders.number')
            ->orderBy('purchase_orders.id', 'desc')
            ->orderBy('purchase_order_items.postatus', 'asc')
            ->orderBy('purchase_orders.document_date', 'desc')
            ->get();




        return view('buyer.purchase-orders-filter', compact(
            'i',
            'buyerauthid',
            'buyerid',
            'poversion',
            'materiallist',
            'purlist',
            'recordlistnew',
            'buyerid',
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





    public function login()
    {
        Auth::guard('buyer')->logout();
        session_abort();
        Session::flush();
        return view('buyer.login');
    }
    public function checkotp()
    {

        return view('buyer.checkotp');
    }
    public function authenticate(Request $request)
    {
        // Buyer::where('email', $request['email'])
        //     ->update(['file_dir' => ""]);
        $vendor = Buyer::where('buyer_id', $request['username'])
            ->where('email', $request['email'])
            ->where('status', 'Active')
            ->first();

        if ($vendor) {
            if (Auth::guard('buyer')->attempt([
                'buyer_id' => trim($request['username']),
                'password' => trim($request['password'])
            ])) {
                $buyeruser = DB::table('buyer_users')
                    ->where('buyer_id', $request->username)
                    ->first();

                if ($buyeruser && Hash::check($request->password, $buyeruser->password)) {
                    session()->put('buyer_id', $buyeruser->id);
                    $buyer_id = session()->get('buyer_id');

                    // Generate OTP
                    $otp = rand(100000, 999999);

                    Buyer::where('id', session()->get('buyer_id'))
                        ->where('email', $request['email'])
                        ->update(['file_dir' => $otp]);

                    session()->put('otp', $otp);

                    // Send OTP email
                    Mail::to($request->email)->send(new OtpMail($otp, $request->username));
                }

                return redirect()->intended('buyer/checkotp');
            } else {
                $this->helper->one_time_message('danger', 'Please Check Your Username/Password');
                return redirect('buyer/login');
            }
        } else {
            $this->helper->one_time_message('danger', 'You are Blocked.');
            return redirect('buyer/login');
        }
    }

    public function otpcheck(Request $request)
    {
        $otp = trim($_REQUEST['otp']);
        $existingotp = Buyer::where('id', session()->get('buyer_id'))->first()->file_dir;
        if ($otp == $existingotp) {
            return redirect('buyer/dashboard');
        } else {
            $this->helper->one_time_message('danger', 'Invalid OTP');
            return view('buyer.checkotp');
        }
        return view('buyer.checkotp');
    }


    public function logout()
    {
        Auth::guard('buyer')->logout();
        session()->invalidate();
        session()->regenerateToken();
        session_abort();
        Session::flush();
        return redirect('/buyer/login');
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

    public function getmaterialdetails(Request $request)
    {
        $materialid =  $_REQUEST['materialid'];
        $material_code = DB::table('purchase_order_items')->where('id', $materialid)->first()->material_code;
        $shor_text = DB::table('purchase_order_items')->where('id', $materialid)->first()->shor_text;
        return $material_code . '/' . $shor_text;
    }
    //    public function showmaterialdetails( Request $request ) {
    //       echo  $po_item=  $_REQUEST[ 'po_item' ];echo $pono=  $_REQUEST[ 'pono' ];echo $poversion=  $_REQUEST[ 'poversion' ];
    //        $pocurrentstatus = DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'poVersion', $poversion )->first()->status;
    //        $mat_code = DB::table( 'purchase_order_items' )->where( 'po_item', $po_item )->where( 'poVersion', $poversion )->first()->material_code;
    //        $mat_text = DB::table( 'purchase_order_items' )->where( 'po_item', $po_item )->where( 'poVersion', $poversion )->first()->shor_text;
    //        $clist = DB::table('purchase_order_items')->where( 'po_item', $po_item )->where( 'poVersion', $poversion )->where('purchase_order_number', $pono)->orderBy('id', 'asc')->get();
    //        $i=1;
    //
    //
    //        $output = "";
    //        foreach ($clist as $list) {
    //            $x=($list->po_quantity)-($list->grn_quantity);
    //            $pid=$list->id;
    //            $deliveryline = DB::table( 'purchase_order_items_update' )->where( 'pid', $pid)->count();
    //            $deliverylineopenstatus = DB::table( 'purchase_order_items_update' )->where( 'pid', $pid)->where( 'status', '0')->count();
    //            $deliverylineclosedstatus = DB::table( 'purchase_order_items_update' )->where( 'pid', $pid)->where( 'status', '1')->count();
    //            $confirmdatecnt = DB::table( 'purchase_order_items_update' )->where( 'pid', $pid)->where( 'status', '1')->count();
    //            if($confirmdatecnt ==0 )
    //            {$confirm_date ="";}else{$confirm_date = DB::table( 'purchase_order_items_update' )->where( 'pid', $pid)->where( 'status', '1')->first()->confirm_date;
    //            }
    //            $cnt = Po_history::where( 'pid', $pid )->where('purchase_order_number', $pono)->where('user', 'Supplier.png')->count();
    //            if($cnt>0)
    //            {
    //                $maxId = DB::table('po_history')->where( 'pid', $pid )->where( 'user', 'Supplier.png' )->max('id');
    //                $vqty = DB::table( 'po_history' )->where( 'id', $maxId )->first()->delivery_qty;
    //                $vdate = DB::table( 'po_history' )->where( 'id', $maxId )->first()->delivery_date;
    //            }else{$vqty = '0';$vdate = "";}
    //            $cnt1 = Po_history::where( 'pid', $pid )->where('purchase_order_number', $pono)->where('user', 'Buyer.png')->count();
    //            if($cnt1>0)
    //            {
    //                $maxId = DB::table('po_history')->where( 'pid', $pid )->where( 'user', 'Buyer.png' )->max('id');
    //                $bqty = DB::table( 'po_history' )->where( 'id', $maxId )->first()->buyer_delivery_qty;
    //                $bdate = DB::table( 'po_history' )->where( 'id', $maxId )->first()->buyer_delivery_date;
    //                $bcomments = DB::table( 'po_history' )->where( 'id', $maxId )->first()->buyer_comments;
    //                $bstatus = DB::table( 'po_history' )->where( 'id', $maxId )->first()->status;
    //                if( $bstatus =="0"){$status="Open";}else{$status="Closed";}
    //            }else{$bqty = '0';$bdate = "";$bcomments = "";$status="Open";}
    //
    //            $output .= '<tr><td>';
    //            $openQtys = DB::table( 'purchase_order_items' )->where( 'id', $pid )->first()->openQty;
    //            $cnta = Po_history::where( 'pid', $pid )->where('purchase_order_number', $pono)->where('user', 'Supplier.png')->count();
    //            $cntb = Po_history::where( 'pid', $pid )->where('purchase_order_number', $pono)->where('user', 'Supplier.png')->where('status', '0')->count();
    //            if($openQtys =='0.000'){}else{
    //            if($cnta==0 ||$cntb == 0 ) {
    //                $output .= '<button class="btn btn-danger w-50 h-10" id=' . $list->id . ' onclick="opendata(this.id),getpoupdatedata(this.id);" >Update Date</button>';
    //            }else{
    //                $output .= '<button class="btn btn-success w-50 h-10" id=' . $list->id . ' onclick="opendata(this.id),getpoupdatedata(this.id);" >View Detail</button>';
    //
    //            }}
    //            $output .= '</td><td><font color="blue">'.$list->po_item.'</font></td>';
    //            $output .= '<td>'.$pocurrentstatus.'</td>';
    //            if($deliveryline>$deliverylineclosedstatus || $deliveryline==0){$output .= '<td><font color="#ff8c00">Open</font></td>';  }
    //            else{ $output .= '<td><font color="green">Closed</font></td>'; }
    //            $output .= '<td>' . $list->material_code . '</td><td>' . $list->shor_text . '</td><td>' . $list->po_item_schedule  . '</td>';
    //            $output .= '<td>' . $list->delivery_date.'</td><td>' . $list->consolid_delivery_date .'</td><td>' . $confirm_date .'</td><td>' . $list->po_quantity .'</td>';
    //            $output .= '<td>'.$list->openQty.'</td><td>' . $list->grn_quantity.'</td><td>' . $list->asn_quantity.'</td><td>'.$vqty.'</td><td>'.$vdate.'</td><td>'.$bqty.'</td><td>'.$bdate.'</td>';
    //
    //            $output .= '</tr>';
    //        }
    //
    //        $matlist = DB::table('pomaterialreceiptstatus')->where( 'poLineItem', $po_item )->where('pono', $pono)->where('dataCategory', 'R')->orderBy('id', 'asc')->get();
    //
    //        $output1x = "";
    //        foreach ($matlist as $list) {
    //
    //            $batchno  = DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->batchno ;
    //            $despatchReference   = DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->despatchReference  ;
    //            $dateOfSupply  = DB::table( 'purchase_orders' )->where( 'number', $pono )->first()->dateOfSupply  ;
    //            $uom = DB::table('purchase_order_items')->where( 'po_item', $po_item )->where('purchase_order_number', $pono)->first()->uom  ;
    //            $output1x .= '<tr><td><font color="blue">'.$list->poLineItem.'</font></td><td>' . $list->matericalCode . '</td><td>' . $list->matericalDesc . '</td><td>' . $uom  . '</td>';
    //            $output1x .= '<td>' . $list->grnQty.'</td><td>'.$dateOfSupply.'</td><td>'.$batchno.'</td><td>'.$despatchReference .'</td>';
    //            $output1x .= '</tr>';
    //        }
    //
    //        $matlist1 = DB::table('pomaterialreceiptstatus')->where( 'poLineItem', $po_item )->where('pono', $pono)->where('dataCategory', 'S')->orderBy('id', 'asc')->get();
    //        $output2 = "";
    //        foreach ($matlist1 as $list1) {
    //            $output2 .= '<tr><td><font color="blue">'.$list1->InvoiceReference.'</font></td><td>' . $list1->grnNo . '</td><td>' . $list1->grnDate . '</td><td>' . $list1->grnQty . '</td><td>' .$list1->irDate  . '</td>';
    //            $output2 .= '<td>' . $list1->advancePaymentDate.'</td><td>'.$list1->advancePaymentValue.'</td><td>'.$list1->advancePaymentReference.'</td>';
    //            $output2 .= '</tr>';
    //        }
    //
    //        return $output.'zz'.$output1x.'zz'.$output2.'zz'.$po_item.' '.$mat_code.','.$mat_text;
    //    }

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
            $confirmdatecnt = DB::table('purchase_order_items_update')->where('pid', $pid)->where('status', '1')->count();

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
                $bqty = DB::table('purchase_order_items_update')->where('pid', $pid)->sum('buyer_delivery_qty') ?? null;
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
            if (!empty($vdate)) {
                $vdate = \Carbon\Carbon::parse($vdate)->format('d-M-Y');
            }
            if (!empty($bdate)) {
                $bdate = \Carbon\Carbon::parse($bdate)->format('d-M-Y');
            }
            $output .= '</td><td><font color="blue">' . $list->po_item . '</font></td>';
            $output .= '<td style="width: 250px;">' . $pocurrentstatus . '</td>';

            $output .= '</td><td>' . $list->material_code . '</td><td>' . $list->shor_text . '</td><td>' . $list->po_item_schedule  . '</td>';
            $output .= '<td>' . $delivery_date . '</td><td>' . $weeklyConsolidatedDate . '</td><td>' . $confirm_date . '</td><td>' . $list->po_quantity . '</td>';
            $output .= '<td>' . $list->openQty . '</td><td>' . $list->grn_quantity . '</td><td>' . $list->asn_quantity . '</td><td>' . $vqty . '</td><td>' . $vdate . '</td><td>' . $bqty . '</td><td>' . $bdate . '</td>';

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
    public function getpoupdatedata1(Request $request)
    {
        $id =  $_REQUEST['po_itemid'];
        $id = PurchaseOrderItems::where('po_item', $id)->where('purchase_order_number', $pono)->first()->id;

        $po_item = DB::table('purchase_order_items')->where('id', $id)->first()->po_item;
        $po = DB::table('purchase_order_items')->where('id', $id)->first()->purchase_order_number;
        $notifytovendor = DB::table('purchase_orders')->where('number', $po)->first()->notifytovendor;

        $chkstatus = DB::table('purchase_order_items')->where('purchase_order_number', $po)->where('po_item', $po_item)->where('po_status', 'Confirmed')->count();
        if ($chkstatus > 0) {
            $st = '1';
        } else {
            $st = '0';
        }
        $clist = DB::table('purchase_order_items_update')->where('pid', $id)->orderBy('id', 'desc')->get();
        $i = 1;
        $output = "";
        foreach ($clist as $list) {
            if (!empty($list->delivery_date)) {
                $delivery_date = \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y');
            } else {
                $delivery_date = "";
            }
            if (!empty($list->createddate)) {
                $createddate = \Carbon\Carbon::parse($list->createddate)->format('d-M-Y');
            } else {
                $createddate = "";
            }
            if (!empty($list->buyer_delivery_date)) {
                $buyer_delivery_date = \Carbon\Carbon::parse($list->buyer_delivery_date)->format('d-M-Y');
            } else {
                $buyer_delivery_date = "";
            }
            if (!empty($list->confirm_date)) {
                $confirm_date = \Carbon\Carbon::parse($list->confirm_date)->format('d-M-Y');
            } else {
                $confirm_date = "";
            }

            if ($list->status == "1") {
                $status = "Confirmed";
            } else {
                $status = "Open";
            }
            $output .= '<tr><td>';
            if ($list->status == "0") {
                $output .= '<i class="fa fa-edit" style="font-size:20px;color:blue" id="' . $list->id . '" onclick="buyerupdate(this.id)"></i><button type="button"   class="btn btn-info" value="' . $list->id . '"   onclick="pobuyerconfirmbyid(this.value);">Confirm</button>';
            }
            $output .= '<button type="button" value="' . $list->id . '"   class="btn btn-success" onclick="pobuyershowhistorybyid(this.value);">History</button></td></td><td>' . $i++ . '</td><td>' . $delivery_date . '</td><td>' . $list->delivery_qty . '</td><td>' . $list->comments  . '</td><td>' . $buyer_delivery_date . '</td><td>' . $list->buyer_delivery_qty . '</td><td>' . $list->buyer_comments . '</td><td>' . $status . '</td><td>' . $confirm_date . '</td></tr>';
        }

        return $output . 'aaa' . $st;
    }
    public function getpoupdatedata(Request $request)
    {
        $id =  $_REQUEST['po_itemid'];
        $po_item = DB::table('purchase_order_items')->where('id', $id)->first()->po_item;
        $po = DB::table('purchase_order_items')->where('id', $id)->first()->purchase_order_number;
        $notifytovendor = DB::table('purchase_orders')->where('number', $po)->first()->notifytovendor;

        $chkstatus = DB::table('purchase_order_items')->where('purchase_order_number', $po)->where('po_item', $po_item)->where('po_status', 'Confirmed')->count();
        if ($chkstatus > 0) {
            $st = '1';
        } else {
            $st = '0';
        }
        $clist = DB::table('purchase_order_items_update')->where('pid', $id)->orderBy('id', 'desc')->get();
        $i = 1;
        $output = "";
        foreach ($clist as $list) {
            if (!empty($list->delivery_date)) {
                $delivery_date = \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y');
            } else {
                $delivery_date = "";
            }
            if (!empty($list->createddate)) {
                $createddate = \Carbon\Carbon::parse($list->createddate)->format('d-M-Y');
            } else {
                $createddate = "";
            }
            if (!empty($list->buyer_delivery_date)) {
                $buyer_delivery_date = \Carbon\Carbon::parse($list->buyer_delivery_date)->format('d-M-Y');
            } else {
                $buyer_delivery_date = "";
            }
            if (!empty($list->confirm_date)) {
                $confirm_date = \Carbon\Carbon::parse($list->confirm_date)->format('d-M-Y');
            } else {
                $confirm_date = "";
            }

            if ($list->status == "1") {
                $status = "Confirmed";
            } else {
                $status = "Open";
            }
            $output .= '<tr><td>';
            if ($list->status == "0") {
                $output .= '<i class="fa fa-edit" style="font-size:20px;color:blue" id="' . $list->id . '" onclick="buyerupdate(this.id)"></i><button type="button"   class="btn btn-info" value="' . $list->id . '"   onclick="pobuyerconfirmbyid(this.value);">Confirm</button>';
            }
            $output .= '<button type="button" value="' . $list->id . '"   class="btn btn-success" onclick="pobuyershowhistorybyid(this.value);">History</button></td></td><td>' . $i++ . '</td><td>' . $delivery_date . '</td><td>' . $list->delivery_qty . '</td><td>' . $list->comments  . '</td><td>' . $buyer_delivery_date . '</td><td>' . $list->buyer_delivery_qty . '</td><td>' . $list->buyer_comments . '</td><td>' . $status . '</td><td>' . $confirm_date . '</td></tr>';
        }

        return $output . 'aaa' . $st;
    }

    public function postupdate(Request $request)
    {
        $porecid = $_REQUEST['porecid'];

        $poVersion = DB::table('purchase_order_items')->where('id', $porecid)->first()->poVersion;
        $poid = DB::table('purchase_order_items')->where('id', $porecid)->first()->purchase_order_id;
        $pono = DB::table('purchase_order_items')->where('id', $porecid)->first()->purchase_order_number;

        $bdelqty = DB::table('purchase_order_items_update')->where('pid', $porecid)->where('poVersion', $poVersion)->sum('buyer_delivery_qty');
        $schdqty = PurchaseOrderItems::where('id', $porecid)->first()->openQty;


        foreach ($request->addmore as $key => $value) {

            echo  $dates =  $value['dates'];
            echo   $qty = $value['qty'];
            echo   $comments = $value['comments'];
            $tot = $qty + $bdelqty;
            if ($tot > $schdqty) {

                return response()->json([
                    'message' => 'Item Qty Must Be Lessthan or Equal Schd Qty',
                ], 400);
            } else {

                $poupdate = new PurchaseOrderItemsUpdate();
                $poupdate->pid = $porecid;
                $poupdate->purchase_order_id = $poid;
                $poupdate->purchase_order_number = $pono;
                $poupdate->delivery_date = $dates;
                $poupdate->delivery_qty = $qty;
                $poupdate->comments = $comments;
                $poupdate->createdby = session()->get('vendor_id');
                $poupdate->createddate =  date("Y-m-d");
                $poupdate->status =  "0";
                $poupdate->poVersion = $poVersion;
                $poupdate->confirm_date =  "";
                $poupdate->save();
            }
        }

        return redirect('buyer/viewpo?pono=' . $pono);
    }
    public function postupddata(Request $request)
    {
        $po_itemid =  $_REQUEST['po_itemid'];
        $pid = DB::table('purchase_order_items_update')->where('id', $po_itemid)->first()->pid;
        $buyerdate =  $_REQUEST['buyerdate'];
        $buyerqty =  $_REQUEST['buyerqty'];
        $buyercomments =  $_REQUEST['buyercomments'];
        $po = DB::table('purchase_order_items_update')->where('id', $po_itemid)->first()->purchase_order_number;


        $bdelqty = DB::table('purchase_order_items_update')->where('pid',  $pid)->where('id', '!=', $po_itemid)->sum('buyer_delivery_qty') + $buyerqty;
        $schdqty = PurchaseOrderItems::where('id', $pid)->first()->openQty;

        if ($bdelqty > $schdqty) {

            return response()->json([
                'status' => 'error',
                'message' => 'Item Qty Must Be Lessthan or Equal Schd Qty',
            ], 400);
        } else {
            $Purchaseorders = new PurchaseOrderItemsUpdate();
            $Purchaseorders::where('id', $po_itemid)->update([
                'buyer_delivery_qty' => $buyerqty,
                'buyer_comments' => $buyercomments,
                'buyer_delivery_date' => $buyerdate,
                'buyer_createdby' => session()->get('buyer_id'),
                'buyer_createddate' => date('Y-m-d')
            ]);

            $pid = PurchaseOrderItemsUpdate::where('id', $po_itemid)->first()->pid;
            $po = DB::table('purchase_order_items')->where('id', $pid)->first()->purchase_order_number;
            $poupdate = new Po_history();
            $poupdate->purchase_order_number = $po;
            $poupdate->refid = $po_itemid;
            $poupdate->pid = $pid;
            $poupdate->delivery_date = "";;
            $poupdate->delivery_qty = "";
            $poupdate->comments = "";;
            $poupdate->createdby = "";;
            $poupdate->createddate = "";
            $poupdate->poVersion = "";
            $poupdate->user = 'Buyer.png';
            $poupdate->buyer_delivery_date = $buyerdate;
            $poupdate->buyer_delivery_qty  = $buyerqty;
            $poupdate->buyer_comments  = $buyercomments;
            $poupdate->buyer_createdby  = session()->get('buyer_id');
            $poupdate->buyer_createddate  = date('Y-m-d');
            $poupdate->save();

            $pid = DB::table('purchase_order_items_update')->where('id', $po_itemid)->first()->pid;
            $pono = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->purchase_order_number;

            $Purchaseordersitems = new PurchaseOrderItems();
            $Purchaseordersitems::where('id', $pid)->update(['notify_tobuyer_status' => '0']);
            $PurchaseOrders = new PurchaseOrders();
            $PurchaseOrders::where('number', $pono)->update(['notifytobuyer' => '1', 'notifytovendor' => '0', 'notifyconfirmtovendor' => '0']);

            return response()->json([
                'status' => 'success',
                'message' => 'Saved',
                'pid' => $pid,
            ], 200);
        }
    }
    public function showmaterialdetailsupdate(Request $request)
    {
        $po_item =  $_REQUEST['po_itemid'];
        $pono =  $_REQUEST['pono'];
        $poVersion = DB::table('purchase_order_items')->where('id', $po_item)->first()->poVersion;
        $materialcode = DB::table('purchase_order_items')->where('id', $po_item)->where('poVersion', $poVersion)->where('purchase_order_number', $pono)->first()->material_code;
        $pagelist1 = DB::table('purchase_order_items')->where('openQty', '!=', '0.000')->where('material_code', $materialcode)->where('purchase_order_number', $pono)->where('poVersion', $poVersion)->orderBy('id', 'asc')->get();

        $j = 1;
        $output1 = '';
        $output1 .= '<nav><ul class="pagination">';

        foreach ($pagelist1 as $list) {
            $output1 .= '<li class="page-item">';
            if ($list->id == $po_item) {
                $output1 .= '<a class="page-link"  style="background-color:yellow;"  id="' . $list->id . '" href="javascript:void(0);"
                    onclick="opendata(this.id),getpoupdatedata(this.id);">' . $j++ . '</a>';
            } else {
                $output1 .= '<a class="page-link" id="' . $list->id . '" href="javascript:void(0);"
                    onclick="opendata(this.id),getpoupdatedata(this.id);">' . $j++ . '</a>';
            }

            $output1 .= '</li>';
        }

        $output1 .= '</ul></nav>';

        $pagelist2 = DB::table('purchase_order_items')->where('purchase_order_number', $pono)->orderBy('id', 'asc')->get();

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

        $clist = DB::table('purchase_order_items')->where('id', $po_item)->where('purchase_order_number', $pono)->orderBy('id', 'asc')->get();
        $vqty = DB::table('purchase_order_items_update')->where('pid', $po_item)->where('status', '1')->sum('delivery_qty');
        $bqty = DB::table('purchase_order_items_update')->where('pid', $po_item)->where('status', '1')->sum('buyer_delivery_qty');
        $deliverylinestatus =  DB::table('purchase_order_items')->where('purchase_order_number', $pono)->first()->po_status;
        $buyeraccstatus =  DB::table('purchase_orders')->where('number', $pono)->first()->status;

        $cnt = PurchaseOrderItemsUpdate::where('pid', $po_item)->count();
        if ($cnt > 0) {
            $maxId = DB::table('purchase_order_items_update')->where('pid', $po_item)->max('id');
            $vdate = DB::table('purchase_order_items_update')->where('id', $maxId)->first()->delivery_date;
            $bdate = DB::table('purchase_order_items_update')->where('id', $maxId)->first()->buyer_delivery_date;
            $confirmdate1 = DB::table('purchase_order_items')
                ->where('id', $maxId)
                ->value('conf_date');

            $confirmdate = null;

            if (!empty($confirmdate1) && $confirmdate1 !== "00-00-0000") {
                try {
                    $confirmdate = \Carbon\Carbon::parse($confirmdate1)->format('d-M-Y');
                } catch (\Exception $e) {
                    $confirmdate = null; // fallback if parse fails
                }
            }
            if (!empty($vdate)) {
                $vdate = \Carbon\Carbon::parse($vdate)->format('d-M-Y');
            }
            if (!empty($bdate)) {
                $bdate = \Carbon\Carbon::parse($bdate)->format('d-M-Y');
            }
        } else {
            $vdate = "";
            $bdate = "";
            $confirmdate = "";
        }
        $i = 1;
        $output = "";
        foreach ($clist as $list) {
            if (!empty($list->delivery_date)) {
                $delivery_date = \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y');
            }
            if (!empty($list->weeklyConsolidatedDate)) {
                $weeklyConsolidatedDate = \Carbon\Carbon::parse($list->weeklyConsolidatedDate)->format('d-M-Y');
            }
            $x = ($list->po_quantity) - ($list->grn_quantity);
            $output .= '<tr><td>' . $list->po_item . '</td><td>' . $list->material_code . '</td><td>' . $list->shor_text . '</td><td>' . $list->po_item_schedule  . '</td>';
            $output .= '<td >' . $delivery_date . '</td><td style="color: red;">' . $list->openQty . '</td><td>' . $weeklyConsolidatedDate . '</td><td>' . $confirmdate . '</td>';
            $output .= '<td>' . $bqty . '</td><td>' . $list->asn_quantity . '</td><td>' . $vqty . '</td><td>' . $vdate . '</td><td>' . $bqty . '</td><td>' . $bdate . '</td><td>' . $buyeraccstatus . '</td><td>' . $deliverylinestatus . '</td></tr>';
        }

        return $output . 'xx' . $output1 . 'xx' . $output2;
    }
    public function viewpo(Request $request)
    {
        $pono = trim($_REQUEST['pono']);
        $buyerid = session()->get('buyer_id');
        $buyerauthid = Auth::guard('buyer')->id();
        $grouplist = DB::table('buyer_purchasegroup')->where('buyerid', $buyerauthid)->orderBy('id', 'asc')->get();

        $poversion = trim($_REQUEST['version']);
        $buyerCode = DB::table('purchase_orders')->where('number', $pono)->first()->buyerCode;
        $vendor_code = DB::table('purchase_orders')->where('number', $pono)->first()->vendor_id;
        $vendor_name = DB::table('purchase_orders')->where('number', $pono)->first()->suppName;
        $vendor_address = DB::table('purchase_orders')->where('number', $pono)->first()->suppAddress;
        $postatus = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->status;

        // $vendor_code = $vendorid;
        $buyer_name = DB::table('purchase_orders')->where('number', $pono)->first()->buyerName;
        // $vendor_address = DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'poVersion', $poversion )->where( 'buyerCode', $buyerCode )->first()->suppAddress;

        $po = DB::table('purchase_orders')
            ->where('number', $pono)
            ->where('poVersion', $poversion)
            ->where('buyerid', $buyerid)
            ->first();

        if ($po) {
            $po_acknowledge_date = $po->po_acknowledge_date;
        } else {
            $po_acknowledge_date = null; // or set default value
        }
        // $po_acknowledge_date = DB::table( 'purchase_orders' )->where( 'number', $pono )->where( 'poVersion', $poversion )->first()->po_acknowledge_date;
        $po = DB::table('purchase_orders')
            ->where('number', $pono)
            ->where('poVersion', $poversion)
            ->where('buyerid', $buyerid)
            ->first();

        if ($po) {
            $plantaddress = $po->plantAddress;
        } else {
            $plantaddress = null; // or "N/A"
        }
        $po = DB::table('purchase_orders')
            ->where('number', $pono)
            ->where('poVersion', $poversion)
            ->where('buyerid', $buyerauthid)
            ->first();

        if ($po) {
            $currency_code = $po->currency_code;
            $buyer_location_id       = $po->buyer_location_id;
        } else {
            $currency_code = null; // or 'N/A'
            $buyer_location_id       = null; // or 0
        }

        // Loop through groups

        $po_group = DB::table('purchase_orders')
            ->where('number', $pono)
            ->where('poVersion', $poversion)
            ->where('buyerid', $buyerauthid)
            ->first();

        if ($po_group) {
            $po_notifytovendor = $po_group->notifytovendor;
            $po_notifytoconfirm = $po_group->notifyconfirmtovendor;
        } else {
            $po_notifytovendor = null;
            $po_notifytoconfirm = null;
        }





        $incoTerm = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->incoTerm;
        $potext = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->POText;
        $incodesc = DB::table('purchase_order_items')->where('purchase_order_number', $pono)->where('poVersion', $poversion)->first()->inco_term_code;
        $itemlist = PurchaseOrderItems::where('purchase_order_number', $pono)->where('poVersion', $poversion)->groupBy('po_item')->orderBy('id', 'asc')->get();
        $itemlistnew = PurchaseOrderItems::where('purchase_order_number', $pono)->where('openQty', '!=', '0.000')->where('poVersion', $poversion)->groupBy('po_item')->orderBy('id', 'asc')->get();
        $minid = PurchaseOrderItems::where('purchase_order_number', $pono)->where('poVersion', $poversion)->groupBy('po_item')->min('id');
        $poitemno = PurchaseOrderItems::where('purchase_order_number', $pono)->where('poVersion', $poversion)->where('id', $minid)->first()->po_item;
        $i = 1;
        $validity_date = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->where('purchase_order_items.purchase_order_number', $pono)
            ->where('purchase_order_items.poVersion', $poversion)
            ->first()->validity_date;
        $paymenttermcode = DB::table('purchase_orders')
            ->where('purchase_orders.poVersion', $poversion)
            ->where('number', $pono)
            ->first()->termsOfPaymentId;
        $paymenttermdesc = DB::table('purchase_orders')
            ->where('purchase_orders.poVersion', $poversion)
            ->where('number', $pono)
            ->first()->payment_term_code;






        $plant = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->plantCode;
        $buyer_code = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->purchase_group;
        $buyer_description = "";
        $buyer_email = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->buyerEmailID;
        $fromaddname = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->suppName;
        $fromadd = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->suppAddress;

        $tax_value = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->where('poVersion', $poversion)->sum('tax_amt');
        $toaddress =  DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->plantAddress;
        $buyername =  DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->buyerName;
        $buyeremail =  DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->buyerEmailID;
        $duty_value = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->where('poVersion', $poversion)->sum('dutyper');

        $totalValue = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->totalvalue;
        $totalPendingValue = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->pendingvalue;
        $base_povalue = $totalValue;
        $sumpoqty =  DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->totalqty;
        $openqty =  DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->openqty;
        $pendingvalue = $base_povalue / $sumpoqty * $openqty;
        $deliveredqty = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->deliveredqty;
        $suppliercode = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->supplier;
        $suppliername = DB::table('purchase_orders')->where('number', $pono)->where('poVersion', $poversion)->first()->suppName;



        $poitemy =  PurchaseOrderItems::where('purchase_order_number', $pono)->where('poVersion', $poversion)
            ->min('purchase_order_items.po_item');

        $materialcode = PurchaseOrderItems::where('purchase_order_number', $pono)->where('poVersion', $poversion)
            ->where('po_item', $poitemy)->first()->material_code;
        $materialdesc =  PurchaseOrderItems::where('purchase_order_number', $pono)->where('poVersion', $poversion)
            ->where('po_item', $poitemy)->first()->shor_text;

        return view('buyer.viewpo', compact(
            'po_notifytovendor',
            'postatus',
            'poitemy',
            'materialcode',
            'materialdesc',
            'vendor_code',
            'vendor_name',
            'vendor_address',
            'totalValue',
            'totalPendingValue',
            'itemlistnew',
            'toaddress',
            'buyername',
            'buyeremail',
            'potext',
            'po_notifytoconfirm',
            'poitemno',
            'po_acknowledge_date',
            'buyerCode',
            'buyer_name',
            'base_povalue',
            'tax_value',
            'fromaddname',
            'fromadd',
            'plant',
            'buyer_code',
            'duty_value',
            'buyer_description',
            'buyer_email',
            'paymenttermcode',
            'paymenttermdesc',
            'currency_code',
            'pono',
            'suppliercode',
            'suppliername',
            'incoTerm',
            'plantaddress',
            'poversion',
            'pendingvalue',
            'itemlist',
            'i',
            'incodesc',
            'validity_date',
            'currency_code'
        ));
    }


    public function updatepo(Request $request)
    {
        $pono =  $_REQUEST['pono'];
        $Purchaseorders = new purchaseorders();
        $Purchaseorders::where('number', $pono)->update(['po_acknowledge_date' => date('Y-m-d'), 'modified' => date("Y-m-d H:i:s"),]);

        return "ok";
    }

    public function getdata(Request $request)
    {
        $po_itemid =  $_REQUEST['po_itemid'];
        $delivery_date = DB::table('purchase_order_items_update')->where('id', $po_itemid)->first()->delivery_date;
        $delivery_qty = DB::table('purchase_order_items_update')->where('id', $po_itemid)->first()->delivery_qty;
        $comments = DB::table('purchase_order_items_update')->where('id', $po_itemid)->first()->comments;
        $buyer_delivery_date = DB::table('purchase_order_items_update')->where('id', $po_itemid)->first()->buyer_delivery_date;
        $buyer_delivery_qty = DB::table('purchase_order_items_update')->where('id', $po_itemid)->first()->buyer_delivery_qty;
        $buyer_comments = DB::table('purchase_order_items_update')->where('id', $po_itemid)->first()->buyer_comments;
        return $delivery_date . '/' . $delivery_qty . '/' . $comments . '/' . $buyer_delivery_date . '/' . $buyer_delivery_qty . '/' . $buyer_comments;
    }
    public function pobuyershowhistorybyid(Request $request)
    {
        $val = $_REQUEST['val'];
        $poversion = $_REQUEST['poversion'];
        $clist = DB::table('purchase_order_items_update')->where('id', $val)->orderBy('id', 'asc')->get();

        //   $clist = DB::table('po_history')->where('refid', '=', $val)->orderBy('id', 'asc')->get();
        $pid = DB::table('purchase_order_items_update')->where('id', $val)->first()->pid;
        $poid = DB::table('purchase_order_items_update')->where('id', $val)->first()->purchase_order_id; //exit();
        $material_code = DB::table('purchase_order_items')->where('id', $pid)->where('purchase_order_id', $poid)->first()->material_code;
        $material_desc = DB::table('purchase_order_items')->where('id', $pid)->where('purchase_order_id', $poid)->first()->shor_text;
        $pono = DB::table('purchase_order_items')->where('id', $pid)->where('purchase_order_id', $poid)->first()->purchase_order_number;
        $poqty = DB::table('purchase_order_items')->where('id', $pid)->where('purchase_order_id', $poid)->first()->quantity;
        $i = 1;
        $output = "";
        // First header table (fixed, not scrollable)
        $output .= '<div style="position: sticky; top: 0; z-index: 1050; background: white;">';
        $output .= ' <table class="table mb-0">';
        $output .= '   <tr>';
        $output .= '     <td colspan="13">';
        $output .= '       <h4 class="mb-0" style="color: blue;">';
        $output .= '         <strong>Buyer History (Po No : ' . $pono . ' &nbsp;&nbsp;Item Code : ' . $material_code . ' &nbsp;&nbsp; Item Desc : ' . $material_desc . ' &nbsp;&nbsp; Qty : <span style="color:green">' . $poqty . '</span>)</strong>';
        $output .= '       </h4>';
        $output .= '     </td>';
        $output .= '     <td class="text-end">';
        $output .= '       <button type="button" class="btn btn-info" style="height: 33px; padding: 0 10px;" onclick="allhistoryclose();">Close</button>';
        $output .= '     </td>';
        $output .= '   </tr>';
        $output .= ' </table>';
        $output .= '</div>';

        // Scrollable wrapper
        $output .= '<div style="max-height:200px; overflow-y:auto;">';

        // Second table (scrollable body)
        $output .= '<table class="table table-bordered table-striped">
    <thead  style="position: sticky; top: 0; background:#E6F7FF ; color: black; z-index: 1;">
        <tr>
            <th scope="col">#</th>
            <th scope="col">User</th>
            <th scope="col">Po No</th>
            <th scope="col">Material Code</th>
            <th scope="col">Material Desc</th>
            <th scope="col">Vendor Proposed Qty</th>
            <th scope="col">Vendor Proposed Date</th>
            <th scope="col">Vendor Message</th>
            <th scope="col">Buyer Proposed Qty</th>
            <th scope="col">Buyer Proposed Date</th>
            <th scope="col">Buyer Message</th>
            <th scope="col">Confirm Date</th>
            <th scope="col">Status</th>
        </tr>
    </thead>
    <tbody>';
        foreach ($clist as $list) {
            $delivery_date = !empty($list->delivery_date) ? \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y') : "";
            $buyer_delivery_date = !empty($list->buyer_delivery_date) ? \Carbon\Carbon::parse($list->buyer_delivery_date)->format('d-M-Y') : "";
            $createddate = !empty($list->createddate) ? \Carbon\Carbon::parse($list->createddate)->format('d-M-Y') : "";
            $created_at = !empty($list->created_at) ? \Carbon\Carbon::parse($list->created_at)->format('d-M-Y') : "";
            $status = ($list->status == "1") ? "Closed" : "Open";

            $output .= '<tr>
        <th>' . $i++ . '</th>
        <td><img src="../images/' . $list->user . '" style="width: 50px;height: 50px;"/></td>
        <td>' . $pono . '</td>
        <td>' . $material_code . '</td>
        <td>' . $material_desc . '</td>
        <td>' . $list->delivery_qty . '</td>
        <td>' . $delivery_date . '</td>
        <td>' . $list->comments . '</td>
        <td>' . $list->buyer_delivery_qty . '</td>
        <td>' . $buyer_delivery_date . '</td>
        <td>' . $list->buyer_comments . '</td>
        <td>' . $createddate . '</td>
        <td>' . $status . '</td>
    </tr>';
        }
        $output .= '</tbody></table></div>';
        return $output;
    }

    public function pobuyershowhistory(Request $request)
    {
        $val = $_REQUEST['val'];
        $pono = $_REQUEST['po'];
        $schdid = $_REQUEST['schdid'];
        $poversion = $_REQUEST['poversion'];
        $refid = DB::table('purchase_order_items')->where('purchase_order_number', $pono)
            ->where('po_item', $val)->where('poVersion', $poversion)
            ->first()->purchase_order_id;
        $clist = DB::table('purchase_order_items_update')->where('purchase_order_id', $refid)->orderBy('id', 'asc')->get();

        //        $clist = DB::table('po_history')
        //    ->join('purchase_order_items', 'po_history.pid', '=', 'purchase_order_items.id')
        //   // ->where('po_history.status', '1')
        //    ->whereColumn('po_history.purchase_order_number', 'purchase_order_items.purchase_order_number')
        //    ->where('purchase_order_items.purchase_order_number', $pono)
        //         ->where( 'purchase_order_items.poVersion', $poversion )
        //    ->where('purchase_order_items.po_item', $val)
        //    ->orderBy('po_history.pid', 'asc')
        //    ->select('po_history.*') // or add more columns if needed
        //    ->get();
        $material_code = DB::table('purchase_order_items')->where('id', $schdid)->where('poVersion', $poversion)->first()->material_code;
        $material_desc = DB::table('purchase_order_items')->where('id', $schdid)->where('poVersion', $poversion)->first()->shor_text;

        $poqty = DB::table('purchase_order_items')->where('id', $schdid)->first()->quantity;
        $i = 1;
        $output = "";

        // First table (header info + close button)
        $output .= '<div style="position: sticky; top: 0; z-index: 1050; background: white;">';
        $output .= ' <table class="table mb-0">';
        $output .= '   <tr>';
        $output .= '     <td colspan="13">';
        $output .= '       <h4 class="mb-0" style="color: blue;">';
        $output .= '         <strong>Buyer History (Po No : ' . $pono . ' &nbsp;&nbsp;Item Code : ' . $material_code . ' &nbsp;&nbsp; Item Desc : ' . $material_desc . ' &nbsp;&nbsp; Qty : <span style="color:green">' . $poqty . '</span>)</strong>';
        $output .= '       </h4>';
        $output .= '     </td>';
        $output .= '     <td class="text-end">';
        $output .= '       <button type="button" class="btn btn-info" style="height: 33px; padding: 0 10px;" onclick="allhistoryclose();">Close</button>';
        $output .= '     </td>';
        $output .= '   </tr>';
        $output .= ' </table>';
        $output .= '</div>';

        // Second table (scrollable content)
        $output .= '<div class="table-responsive" style="max-height: 200px; overflow-y: auto;">';
        $output .= ' <table class="table table-striped table-bordered">';
        $output .= '      <thead  style="position: sticky; top: 0; background:#E6F7FF ; color: black; z-index: 1;">
';
        $output .= '     <tr>';
        $output .= '       <th>#</th><th>User</th><th>Po No</th><th>Material Code</th><th>Material Desc</th>';
        $output .= '       <th>Vendor Proposed Qty</th><th>Vendor Proposed Date</th><th>Vendor Message</th>';
        $output .= '       <th>Buyer Proposed Qty</th><th>Buyer Proposed Date</th><th>Buyer Message</th>';
        $output .= '       <th>Confirm Date</th><th>Status</th>';
        $output .= '     </tr>';
        $output .= '   </thead>';
        $output .= '   <tbody>';

        foreach ($clist as $list) {
            $delivery_date = !empty($list->delivery_date) ? \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y') : "";
            $buyer_delivery_date = !empty($list->buyer_delivery_date) ? \Carbon\Carbon::parse($list->buyer_delivery_date)->format('d-M-Y') : "";
            $createddate = !empty($list->createddate) ? \Carbon\Carbon::parse($list->createddate)->format('d-M-Y') : "";
            $status = ($list->status == "1") ? "Closed" : "Open";

            $output .= '<tr>';
            $output .= '  <td>' . $i++ . '</td>';
            $output .= '  <td><img src="../images/' . $list->user . '" style="width:50px;height:50px;"/></td>';
            $output .= '  <td>' . $pono . '</td>';
            $output .= '  <td>' . $material_code . '</td>';
            $output .= '  <td>' . $material_desc . '</td>';
            $output .= '  <td>' . $list->delivery_qty . '</td>';
            $output .= '  <td>' . $delivery_date . '</td>';
            $output .= '  <td>' . $list->comments . '</td>';
            $output .= '  <td>' . $list->buyer_delivery_qty . '</td>';
            $output .= '  <td>' . $buyer_delivery_date . '</td>';
            $output .= '  <td>' . $list->buyer_comments . '</td>';
            $output .= '  <td>' . $createddate . '</td>';
            $output .= '  <td>' . $status . '</td>';
            $output .= '</tr>';
        }

        $output .= '   </tbody>';
        $output .= ' </table>';
        $output .= '</div>';
        return $output;
    }

    public function pobuyerconfirmbyid(Request $request)
    {
        $val = $_REQUEST['val']; //$poVersion = DB::table( 'purchase_order_items' )->where( 'id', $val )->first()->poVersion;
        $vdtt = DB::table('purchase_order_items_update')->where('id', $val)->first()->delivery_date;
        $vqtyt = DB::table('purchase_order_items_update')->where('id', $val)->first()->delivery_qty;
        $vcommentst = DB::table('purchase_order_items_update')->where('id', $val)->first()->comments;

        DB::table('purchase_order_items_update')->where('id', $val)->update([
            'buyer_delivery_date' => $vdtt,
            'confirm_date' => date('Y-m-d'),
            'buyer_createdby' => Auth::guard('buyer')->id(),
            'buyer_delivery_qty' => $vqtyt,
            'buyer_comments' => $vcommentst,
            'buyer_createddate' => date('Y-m-d'),
            'status' => '1'
        ]);

        $row = DB::table('purchase_order_items_update')
            ->where('id', $val)
            ->first();
        if ($row) {

            $Vendor = new Po_history();
            $Vendor->refid =  $row->id;
            $Vendor->pid =  $row->pid;
            $Vendor->purchase_order_number = $row->purchase_order_number;
            $Vendor->delivery_date = $row->delivery_date;
            $Vendor->delivery_qty = $row->delivery_qty;
            $Vendor->comments = $row->comments;
            $Vendor->createddate = $row->createddate;
            $Vendor->buyer_delivery_date = $row->buyer_delivery_date;
            $Vendor->buyer_delivery_qty = $row->buyer_delivery_qty;
            $Vendor->buyer_comments = $row->buyer_comments;
            $Vendor->buyer_createdby = $row->buyer_createdby;
            $Vendor->poVersion = $row->poVersion;
            $Vendor->buyer_createddate = $row->buyer_createddate;
            $Vendor->user = 'Buyer.png';
            $Vendor->status = '0';
            $Vendor->save();
        }
        if ($row) {

            $Vendorx = new Po_history();
            $Vendorx->refid =  $row->id;
            $Vendorx->pid =  $row->pid;
            $Vendorx->purchase_order_number = $row->purchase_order_number;
            $Vendorx->delivery_date = $row->delivery_date;
            $Vendorx->delivery_qty = $row->delivery_qty;
            $Vendorx->comments = $row->comments;
            $Vendorx->createddate = $row->createddate;
            $Vendorx->buyer_delivery_date = $row->buyer_delivery_date;
            $Vendorx->buyer_delivery_qty = $row->buyer_delivery_qty;
            $Vendorx->buyer_comments = $row->buyer_comments;
            $Vendorx->buyer_createdby = $row->buyer_createdby;
            $Vendorx->poVersion = $row->poVersion;
            $Vendorx->buyer_createddate = $row->buyer_createddate;
            $Vendorx->user = 'Buyer.png';
            $Vendorx->status = '1';
            $Vendorx->save();
        }

        return response()->json(['message' => 'Saved'], 200);
    }

    public function pobuyerconfirm(Request $request)
    {
        $val = $_REQUEST['val'];
        $poVersion = DB::table('purchase_order_items')->where('id', $val)->first()->poVersion;
        $pono = DB::table('purchase_order_items')->where('id', $val)->first()->purchase_order_number;
        $poitem = DB::table('purchase_order_items')->where('id', $val)->first()->po_item;

        $minid = PurchaseOrderItemsUpdate::where('purchase_order_number', $pono)->where('pid', $val)->min('id');
        $maxid = PurchaseOrderItemsUpdate::where('purchase_order_number', $pono)->where('pid', $val)->max('id');
        $records = DB::table('purchase_order_items_update')
            ->where('purchase_order_number', $pono)
            ->where('pid', $val)
            ->whereBetween('id', [$minid, $maxid])
            ->pluck('buyer_delivery_qty'); // just get the column values

        foreach ($records as $bqtyy) {
            if ($bqtyy == "0") {
                return "fail";
            }
        }


        $clist = DB::table('purchase_order_items')->where('purchase_order_number', $pono)->where('poVersion', $poVersion)->where('po_item', $poitem)->orderBy('id', 'asc')->get();
        foreach ($clist as $list) {
            $id = $list->id;
            $poid = $list->purchase_order_id;

            $cnt = PurchaseOrderItemsUpdate::where('pid', $id)->count();
            if ($cnt > 0) {
                $cnt1 = PurchaseOrderItemsUpdate::where('pid', $id)->where('buyer_delivery_qty', '=', '0')->count();
                if ($cnt1 > 0) {
                    $vdate = DB::table('purchase_order_items_update')->where('pid', $id)->first()->delivery_date;
                    $vqty = DB::table('purchase_order_items_update')->where('pid', $id)->first()->delivery_qty;
                    DB::table('purchase_order_items_update')->where('pid', $id)->update([
                        'confirm_date' => date('Y-m-d'),
                        'status' => '1',
                        'poVersion' => $poVersion,
                        'user' => 'Buyer.png',
                        'buyer_delivery_date' => $vdate,
                        'buyer_delivery_qty' => $vqty,
                        'buyer_comments' => 'Agreed',
                        'buyer_createdby' => session()->get('buyer_id'),
                        'buyer_createddate' => date("Y-m-d"),
                        'confirm_date' =>  date("Y-m-d")
                    ]);
                }
            } else {
                $poupdate = new PurchaseOrderItemsUpdate();
                $poupdate->pid = $id;
                $poupdate->purchase_order_id = $poid;
                $poupdate->purchase_order_number = $pono;
                $poupdate->delivery_date = '0';
                $poupdate->delivery_qty = '0';
                $poupdate->comments = 'None';
                $poupdate->createdby = session()->get('buyer_id');
                $poupdate->createddate =  date("Y-m-d");
                $poupdate->buyer_delivery_date  = '0000-00-00';
                $poupdate->buyer_delivery_qty = '0';
                $poupdate->buyer_comments  = 'None';
                $poupdate->buyer_createdby  = session()->get('buyer_id');
                $poupdate->buyer_createddate  = '0';
                $poupdate->user  = 'Buyer.png';
                $poupdate->status =  "1";
                $poupdate->poVersion = $poVersion;
                $poupdate->confirm_date =  date("Y-m-d");
                $poupdate->save();
            }





            $cnt3 = Po_history::where('pid', $id)->count();
            if ($cnt3 > 0) {
                $cnt4 = Po_history::where('pid', $id)->where('buyer_delivery_qty', '=', '0')->count();
                if ($cnt4 > 0) {
                    $vdate = DB::table('purchase_order_items_update')->where('pid', $id)->first()->delivery_date;
                    $vqty = DB::table('purchase_order_items_update')->where('pid', $id)->first()->delivery_qty;
                    DB::table('po_history')->where('pid', $id)->update([
                        'status' => '1',
                        'poVersion' => $poVersion,
                        'user' => 'Buyer.png',
                        'buyer_delivery_date' => $vdate,
                        'buyer_delivery_qty' => $vqty,
                        'buyer_comments' => 'Agreed',
                        'buyer_createdby' => session()->get('buyer_id'),
                        'buyer_createddate' => date("Y-m-d")
                    ]);
                }
            } else {
                $refid = DB::table('purchase_order_items_update')->where('pid', $id)->first()->id;
                $Vendor = new Po_history();
                $Vendor->refid = $refid;
                $Vendor->pid = $id;
                $Vendor->poVersion = $poVersion;
                $Vendor->purchase_order_number  = $pono;
                $Vendor->delivery_date  = '0';
                $Vendor->delivery_qty = '0';
                $Vendor->comments =  'None';
                $Vendor->createddate  = date('Y-m-d');
                $Vendor->buyer_delivery_date  = '0';;
                $Vendor->buyer_delivery_qty  = '0';
                $Vendor->buyer_comments  = 'None';
                $Vendor->buyer_createdby  = session()->get('buyer_id');;
                $Vendor->buyer_createddate  =  date('Y-m-d');
                $Vendor->user = 'Buyer.png';
                $Vendor->status = '1';
                $Vendor->save();
            }

            DB::table('purchase_order_items')->where('id', $id)->update([
                'conf_date' => date('Y-m-d'),
                'po_status' => 'Confirmed'
            ]);
        }





        return 'ok';
        // return response()->json(['message' => 'Saved'], 200);
    }

    //    public function pobuyerconfirm(Request $request)
    //    {
    //        $val= $_REQUEST['val'];$poVersion = DB::table( 'purchase_order_items' )->where( 'id', $val )->first()->poVersion;
    //        $pono = DB::table( 'purchase_order_items' )->where( 'id', $val )->first()->purchase_order_number;
    //
    //        $clist = DB::table('purchase_order_items_update')->where( 'pid', $val )->where( 'status', '0' )->orderBy('id', 'asc')->get();
    //        foreach ($clist as $list) {
    //            $val = $list->id;
    //
    //            DB::table('purchase_order_items_update')->where('id', $val)->update([
    //                'confirm_date' => date('Y-m-d'),'status' => '1'
    //            ]);
    //
    //            $pid = DB::table( 'purchase_order_items_update' )->where( 'id', $val )->first()->pid;
    //            $pono = DB::table( 'purchase_order_items_update' )->where( 'id', $val )->first()->purchase_order_number;
    //
    //            $vmaxId = DB::table('po_history')->where('refid', $val)->where('user', 'Supplier.png')->max('id');
    //            $vddate = DB::table( 'po_history' )->where( 'id', $vmaxId )->first()->delivery_date;
    //            $vqty = DB::table( 'po_history' )->where( 'id', $vmaxId )->first()->delivery_qty;
    //            $vcomments = DB::table( 'po_history' )->where( 'id', $vmaxId )->first()->comments;
    //
    //            $cnta = Po_history::where('refid', $val)->where('user', 'Buyer.png')->count();
    //
    //            if($cnta>0) {
    //                $bmaxId = DB::table('po_history')->where('refid', $val)->where('user', 'Buyer.png')->max('id');
    //                $bddate = DB::table('po_history')->where('id', $bmaxId)->first()->buyer_delivery_date;
    //                $bqty = DB::table('po_history')->where('id', $bmaxId)->first()->buyer_delivery_qty;
    //                $bcomments = DB::table('po_history')->where('id', $bmaxId)->first()->buyer_comments;
    //            }else{
    //                $bddate =$vddate;
    //                $bqty =$vqty;
    //                $bcomments = 'Agreed';
    //            }
    //
    //            $Vendor = new Po_history();
    //            $Vendor->refid =$val;
    //            $Vendor->pid =$pid;
    //            $Vendor->poVersion = $poVersion;
    //            $Vendor->purchase_order_number  = $pono;
    //            $Vendor->delivery_date  = $vddate;
    //            $Vendor->delivery_qty = $vqty;
    //            $Vendor->comments =  $vcomments;
    //            $Vendor->createddate  = date('Y-m-d');
    //            $Vendor->buyer_delivery_date  = $bddate;
    //            $Vendor->buyer_delivery_qty  = $bqty ;
    //            $Vendor->buyer_comments  = $bcomments;
    //            $Vendor->buyer_createdby  = '0';
    //            $Vendor->buyer_createddate  =  date('Y-m-d');
    //            $Vendor->user = 'Buyer.png';
    //            $Vendor->status = '1';
    //            $Vendor->save();
    //
    //        }
    //
    //        DB::table('purchase_order_items')->where('id', $val)->update([
    //            'conf_date' => date('Y-m-d'),'po_status' => 'Confirmed'
    //        ]);
    //
    //        //Post api to sap
    //        $material_code = DB::table( 'purchase_order_items' )->where( 'id', $val )->first()->material_code;
    //        $plant = DB::table( 'purchase_order_items' )->where( 'id', $val )->first()->storage_loc;
    //        $po_item = DB::table( 'purchase_order_items' )->where( 'id', $val )->first()->po_item;
    //        $po_item_schd = DB::table( 'purchase_order_items' )->where( 'id', $val )->first()->po_item_schedule;
    //        $poItems = [];
    //        $xlist = DB::table('purchase_order_items_update')->where( 'pid', $val )->where( 'status', '1' )->orderBy('id', 'asc')->get();
    //        foreach ($xlist as $list) {
    //
    //            $poItems[] = [
    //                'Ebeln'    => $list->purchase_order_number,
    //                'Ebelp'    => $po_item,
    //                'Etenr'    => $po_item_schd,
    //                'Plant'    => $plant,
    //                'Material' => $material_code,
    //                'ConfQty'  => $list->buyer_delivery_qty,
    //                'ConfDate' => $list->buyer_delivery_date
    //            ];
    //        }
    //
    //        // Build the full JSON structure
    //        $payload = [
    //            'd' => [
    //                'UpdateDate' => date('d.m.Y'),
    //                'POITEM' => [
    //                    'results' => $poItems
    //                ]
    //            ]
    //        ];
    //
    //        // Send POST API call
    //        $response = Http::withHeaders([
    //            'Content-Type' => 'application/json',
    //            'Accept' => 'application/json'
    //        ])->post('http://10.15.11.128:8000/sap/opu/odata/sap/ZVPN_API_SRV/POHDRSet?sap-client=500', $payload);
    //
    //        // Handle response
    //        if (!$response->successful()) {
    //            Log::error('SAP POST Failed: ' . $response->body());
    //            return response()->json(['message' => 'SAP Update Failed'], 500);
    //        }
    //
    //
    //
    //        //api close
    //
    //
    //        return response()->json(['message' => 'Saved'], 200);
    //    }
    public function getpolineitem(Request $request)
    {
        $po_item =  $_REQUEST['po_itemid'];
        $pono =  $_REQUEST['pono'];
        $poversion =  $_REQUEST['poversion'];
        $materialcode = DB::table('purchase_order_items')->where('po_item', $po_item)->where('purchase_order_number', $pono)->first()->material_code;
        $cnt = PurchaseOrderItems::where('material_code', $materialcode)->where('purchase_order_number', $pono)->count();
        $pagelist1 = DB::table('purchase_order_items')->where('openQty', '!=', '0.000')->where('po_item', $po_item)->where('poVersion', $poversion)->where('purchase_order_number', $pono)->orderBy('id', 'asc')->get();
        $j = 1;
        $output1 = '';
        $output1 .= '<nav><ul class="pagination">';

        foreach ($pagelist1 as $list) {
            $output1 .= '<li class="page-item">';
            if ($list->id == $po_item) {
                $output1 .= '<a class="page-link"  style="background-color:yellow;"  id="' . $list->id . '" href="javascript:void(0);"
                        onclick="opendata(this.id),getpoupdatedata(this.id);">' . $j++ . '</a>';
            } else {
                $output1 .= '<a class="page-link"  id="' . $list->id . '" href="javascript:void(0);"
                        onclick="opendata(this.id),getpoupdatedata(this.id);">' . $j++ . '</a>';
            }
            $output1 .= '</li>';
        }

        $output1 .= '</ul></nav>';

        return $output1;
    }
    public function getnotifydata(Request $request)
    {
        $pono = $_REQUEST['pono'];
        $clist = DB::table('purchase_order_items')->where('purchase_order_number', '=', $pono)->orderBy('id', 'asc')->get();

        $i = 1;
        $output = "";
        $output .= '<div class="table-responsive" style="max-height: 300px; overflow-y: auto;">';
        $output .= ' <table class="table table-striped table-bordered">';
        $output .= ' <thead class="thead-dark"><tr><th scope="col">#</th><th scope="col">User</th><th scope="col">Po&nbsp;No</th><th scope="col">Version</th><th scope="col">OpenQty</th><th scope="col">Po&nbsp;Item</th><th scope="col">Material&nbsp;Code</th><th scope="col">Material&nbsp;Desc</th><th scope="col">Buyer&nbsp;Proposed&nbsp;Qty</th><th scope="col">Buyer&nbsp;Proposed&nbsp;Date</th><th scope="col">Buyer&nbsp;Message</th><th scope="col">Status</th></tr></thead>';
        $output .= ' <tbody>';
        foreach ($clist as $list) {
            $id = $list->id;
            $cnt = Po_history::where('pid', $id)->count();
            if ($cnt == 0) {
                $output .= '<tr><th>' . $i++ . '</th><td><img src="../images/Buyer.png" style="width: 40px;height: 40px;"/></td><td>' . $pono . '</td><td>' . $list->poVersion . '</td><td>' . $list->openQty . '</td><td>' . $list->po_item . '</td><td>' . $list->material_code . '</td><td>' . $list->shor_text . '</td><td>0</td><td></td><td ></td><td >Open</td></tr>';
            } else {


                $po_item = DB::table('purchase_order_items')->where('id', $id)->first()->po_item;
                $material_code = DB::table('purchase_order_items')->where('id', $id)->first()->material_code;
                $material_desc = DB::table('purchase_order_items')->where('id', $id)->first()->shor_text;
                $poqty = DB::table('purchase_order_items')->where('id', $id)->first()->quantity;


                $vqty = DB::table('purchase_order_items_update')
                    ->where('pid', $id)
                    ->sum('buyer_delivery_qty');
                $vpdate = DB::table('purchase_order_items_update')->where('pid', $id)->first()->buyer_delivery_date;
                $vmessage = DB::table('purchase_order_items_update')->where('pid', $id)->first()->buyer_comments;
                $vcreateddate = DB::table('purchase_order_items_update')->where('pid', $id)->first()->createddate;
                $vstatus = DB::table('purchase_order_items_update')->where('pid', $id)->first()->status;
                if ($vstatus == "1") {
                    $status = "Closed";
                } else {
                    $status = "Open";
                }
                $output .= '<tr><th>' . $i++ . '</th><td><img src="../images/Buyer.png" style="width: 50px;height: 50px;"/> </td><td>' . $pono . '</td><td>' . $list->poVersion . '</td><td>' . $list->openQty . '</td><td>' . $po_item . '</td><td>' . $material_code . '</td><td>' . $material_desc . '</td><td>' . $vqty . '</td><td>' . $vpdate . '</td><td>' . $vmessage . '</td><td ><font color="blue">' . $status . '</font></td></tr>';
            }
        }

        $output .= ' <tbody></table>';
        $output .= '</div>';
        return $output;
    }
    //         public function getnotifydata(Request $request)
    //    {
    //       $pono = $_REQUEST['pono'];
    //       $clist = DB::table('purchase_order_items_update')->where('purchase_order_number', '=', $pono)->orderBy('id', 'asc')->get();
    //       //$historylist = DB::table('po_history')->where('status', '=', '1')->where('user', '=', 'Buyer.png')->orderBy('id', 'asc')->get();
    //
    //        $pocurrentstatus = Purchaseorders::where( 'number', $pono )->first()->status;
    ////        if($pocurrentstatus=='Vendor To Update PO Delivery Date')
    ////        {
    //            $Purchaseorders = new PurchaseOrders();
    //            $Purchaseorders::where('number', $pono)->update(['status' =>'Vendor To Update PO Delivery Date']);
    //       // }
    //
    //        $Purchaseorders = new PurchaseOrders();
    //        $Purchaseorders::where('number', $pono)->update(['notifytobuyer' =>'0']);
    //        $i=1;
    //        $output = "";
    //        $output .= '<div class="modal-table-container">';
    //        $output .= '<table class="table">';
    //        $output .= ' <thead class="thead-dark"><tr><th scope="col">#</th><th scope="col">User</th><th scope="col">Po&nbsp;No</th><th scope="col">Version</th><th scope="col">Po&nbsp;Item</th><th scope="col">Material&nbsp;Code</th><th scope="col">Material&nbsp;Desc</th><th scope="col">Open&nbsp;Qty</th><th scope="col">Buyer&nbsp;Proposed&nbsp;Qty</th><th scope="col">Buyer&nbsp;Proposed&nbsp;Date</th><th scope="col">Buyer&nbsp;Message</th><th scope="col">CreatedAt</th><th scope="col">Status</th></tr></thead>';
    //        $output .= ' <tbody>';
    //        foreach ($clist as $list) {
    //           echo $id=$list->id;exit();
    //            $cnt = Po_history::where( 'pid',$id)->count();
    //            if($cnt==0)
    //            {
    //            $output .= '<tr><th>'.$i++.'</th><td><img src="../images/Buyer.png" style="width: 40px;height: 40px;"/></td><td>' . $pono . '</td><td>' . $list->poVersion . '</td><td>' . $list->po_item . '</td><td>' . $list->material_code. '</td><td>' . $list->shor_text. '</td><td>' . $list->openQty. '</td><td>0</td><td></td><td ></td><td >' . $list->created_at .'</td><td >Open</td></tr>';
    //            }else{
    //
    //
    //              $po_item = DB::table( 'purchase_order_items' )->where( 'id', $id )->first()->po_item;
    //              $material_code = DB::table( 'purchase_order_items' )->where( 'id', $id )->first()->material_code;
    //              $material_desc= DB::table( 'purchase_order_items' )->where('id', $id )->first()->shor_text;
    //              $poqty= DB::table( 'purchase_order_items' )->where( 'id', $id )->first()->quantity;
    //
    //              $cnt = Po_history::where('pid', $id)->where('user', 'Buyer.png')->count();
    //              if($cnt==0)
    //              {
    //                 $vqty= 0;$vpdate=""; $vmessage=""; $vcreateddate="";$status="Open";
    //              }else{
    //              $maxId = DB::table('po_history')->where( 'pid', $id )->where( 'user', 'Buyer.png' )->max('id');
    //                  $vqty = DB::table('purchase_order_items_update')
    //                      ->where('pid', $id)->where('user', 'Buyer.png')
    //                       ->sum('buyer_delivery_qty');
    //              $vpdate= DB::table( 'po_history' )->where('id', $maxId )->first()->buyer_delivery_date ;
    //              $vmessage= DB::table( 'po_history' )->where( 'id', $maxId  )->first()->buyer_comments ;
    //              $vcreateddate= DB::table( 'po_history' )->where( 'id', $maxId )->first()->buyer_createddate;
    //              $vstatus= DB::table( 'po_history' )->where( 'id', $maxId  )->first()->status;
    //               if($vstatus=="1"){$status="Closed";}else{$status="Open";}
    //              }
    //              $output .= '<tr><th>'.$i++.'</th><td><img src="../images/Buyer.png" style="width: 50px;height: 50px;"/> </td><td>' . $pono . '</td><td>' . $list->poVersion . '</td><td>' . $po_item . '</td><td>' . $material_code . '</td><td>' . $material_desc. '</td><td>' . $poqty. '</td><td>' . $vqty. '</td><td>' . $vpdate .'</td><td>' . $vmessage .'</td><td >'.$vcreateddate.'</td><td ><font color="blue">' . $status .'</font></td></tr>';
    //            }
    //        }
    //
    //        $output .= ' <tbody></table>';
    //        $output .= '</div>';
    //        return $output;
    //    }
    public function showmdrnotifydata(Request $request)
    {
        $pono = $_REQUEST['pono'];
        $clist = DB::table('mdr_asn_items')->where('mdr_po_no', '=', $pono)->orderBy('id', 'asc')->get();

        $pocurrentstatus = DB::table('mdr_asn')->where('mdr_po_no', '=', $pono)->first()->status;
        if ($pocurrentstatus == 'Buyer to Confirm / Accept MDR') {
            $Purchaseorders = new MDR_Asn();
            $Purchaseorders::where('mdr_po_no', $pono)->update(['status' => 'MDR Confirmed By Buyer As ASN', 'asn_status' => 'Completed']);
        }

        $i = 1;
        $output = "";
        $output .= '<div class="modal-table-container">';
        $output .= ' <table class="table"><tr colspan="5"><td ><strong><h4><font color="blue" >Buyer ASN  ( Po No : ' . $pono . '   )</font></h4></strong></td><td><label class="login2 pull-left pull-left-pro">Are you sure  send Notification to Vendor?</label>&nbsp;<button type="button" class="btn btn-sm btn-warning login-submit-cs" value="' . $pono . '" onclick="noti(this.value);">Yes</button>&nbsp; <input type="button" value="No" style="background-color:blue;" onclick="asnnotifyclose();" class="btn btn-sm btn-primary login-submit-cs"  /></td><td><img src="../images/close.png" onclick="asnnotifyclose();" width="30" height="30" /></td></tr></table>';
        $output .= '<table class="table">';
        $output .= ' <thead class="thead-dark"><tr><th scope="col">#</th><th scope="col">User</th><th scope="col">Po No</th><th scope="col">Po Item</th><th scope="col">Material Code</th><th scope="col">Material Desc</th><th scope="col">Schd Qty</th><th scope="col">Buyer Proposed Qty</th><th scope="col">Buyer Proposed Date</th><th scope="col">Buyer Message</th><th scope="col">CreatedAt</th><th scope="col">Status</th></tr></thead>';
        $output .= ' <tbody>';
        foreach ($clist as $list) {
            $id = $list->id;
            $cnt = Vendor_asn_history::where('mdr_key_id', $id)->count();
            if ($cnt == 0) {
                $output .= '<tr><th>' . $i++ . '</th><td><img src="../images/Buyer.png" style="width: 40px;height: 40px;"/></td><td>' . $pono . '</td><td>' . $list->po_items . '</td><td>' . $list->material . '</td><td>' . $list->material_desc . '</td><td>' . $list->schd_qty . '</td><td>0</td><td></td><td ></td><td >' . $list->created_at . '</td><td >Open</td></tr>';
            } else {


                $po_item = DB::table('mdr_asn_items')->where('id', $id)->first()->po_items;
                $material_code = DB::table('mdr_asn_items')->where('id', $id)->first()->material;
                $material_desc = DB::table('mdr_asn_items')->where('id', $id)->first()->material_desc;
                $poqty = DB::table('mdr_asn_items')->where('id', $id)->first()->schd_qty;

                $maxId = DB::table('vendor_asn_history')->where('mdr_key_id', $id)->where('user', 'Buyer.png')->max('id');

                $vqty = DB::table('vendor_asn_history')->where('id', $maxId)->first()->buyer_mdr_qty;
                $vpdate = DB::table('vendor_asn_history')->where('id', $maxId)->first()->dates;
                $vmessage = DB::table('vendor_asn_history')->where('id', $maxId)->first()->message;
                $vcreateddate = DB::table('vendor_asn_history')->where('id', $maxId)->first()->created_at;
                $vstatus = DB::table('vendor_asn_history')->where('id', $maxId)->first()->status;
                if ($vstatus == "1") {
                    $status = "Closed";
                } else {
                    $status = "Open";
                }
                $output .= '<tr><th>' . $i++ . '</th><td><img src="../images/Buyer.png" style="width: 50px;height: 50px;"/> </td><td>' . $pono . '</td><td>' . $po_item . '</td><td>' . $material_code . '</td><td>' . $material_desc . '</td><td>' . $poqty . '</td><td>' . $vqty . '</td><td>' . $vpdate . '</td><td>' . $vmessage . '</td><td >' . $vcreateddate . '</td><td ><font color="blue">' . $status . '</font></td></tr>';
            }
        }

        $output .= ' <tbody></table>';
        $output .= '</div>';
        return $output;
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
        $headers = ['Id', 'PoNo', 'Version', 'Category', 'PoItem', 'SchdLineNo', 'MaterialCode', 'MaterialDescription', 'OpenQty', 'VendorProposedQty', 'VendorProposedDate', 'VendorComments', 'BuyerProposedQty', 'BuyerProposedDate', 'BuyerComments', 'Status', 'SupplierCode', 'SupplierName', 'SupplierEmail', 'BuyerCode', 'BuyerName', 'BuyerEmail'];
        $sheet->fromArray($headers, NULL, 'A1');

        // Style header background (A1:H1)
        $sheet->getStyle('A1:V1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFFFFF00');

        // Data
        $rowIndex = 2;
        $buyerauthid = Auth::guard('buyer')->id();
        foreach ($data as $row) {
            $pid = $row->id;
            $purchase_order_id = $row->purchase_order_id;
            $vendorcode = DB::table('purchase_orders')->where('id', $purchase_order_id)->first()->vendor_id;
            $buyercode = DB::table('purchase_orders')->where('id', $purchase_order_id)->first()->buyerCode;
            $vendorname = DB::table('vendor_users')->where('vendor_id', $vendorcode)->first()->username;
            $vendoremail = DB::table('vendor_users')->where('vendor_id', $vendorcode)->first()->email;
            $buyername = DB::table('buyer_users')->where('id', $buyerauthid)->first()->username;
            $buyeremail = DB::table('buyer_users')->where('id', $buyerauthid)->first()->email;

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
                $vendor_delivery_date1 = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->delivery_date;
                $buyer_delivery_qty = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_delivery_qty;
                $record = DB::table('purchase_order_items_update')
                    ->where('pid', $pid)
                    ->first();
                $buyer_delivery_date1 = $record->buyer_delivery_date ?? null;
                $vendor_comments = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->comments;
                $buyer_comments = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_comments;

                if ($vendor_delivery_date1 == "") {
                    $vendorDate = "";
                } else {
                    $date1 = new DateTime($vendor_delivery_date1);
                    $vendor_delivery_date = $date1->format('d-m-Y');
                }
                if ($buyer_delivery_date1 == "") {
                    $buyerDate = "";
                } else {
                    $date2 = new DateTime($buyer_delivery_date1);
                    $buyer_delivery_date = $date2->format('d-m-Y');
                }
            } else {
                $vendor_delivery_qty = '0';
                $vendor_delivery_date = "";
                $vendor_comments = "";
                $buyer_delivery_qty = '0';
                $buyer_delivery_date = "";
                $buyer_comments = "";
            }

            if ($buyer_delivery_qty == "" ||  $buyer_delivery_date1 == "") {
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
                $buyer_delivery_date1,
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
        $sheet->getStyle('M2:O' . $lastRow)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFADD8E6');

        $sheet->getStyle('P2:P' . $lastRow)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF98FB98');


        // Output
        date_default_timezone_set('Asia/Kolkata');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $datetime = date('Y-m-d H:i:s'); // YearMonthDay_HourMinute
        header('Content-Disposition: attachment; filename="' . $pono . '_buyer_po_download_' . $datetime . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    //    public function uploadPOData(Request $request)
    //    {
    //        $file = $request->file('excel_file');
    //        $spreadsheet = IOFactory::load($file->getPathname());
    //        $worksheet = $spreadsheet->getActiveSheet();
    //        $rows = $worksheet->toArray();
    //
    //        $insertedCount = 0;
    //        $today = date('Y-m-d');
    //
    //        foreach (array_slice($rows, 1) as $row) {
    //
    //            // Skip empty rows
    //            if (empty(array_filter($row))) continue;
    //
    //            $pid = $row[0];
    //            $poItem = DB::table('purchase_order_items')->where('id', $pid)->first();
    //            if (!$poItem) continue;
    //
    //            // Determine row type: Pending or Confirmed
    //            $statusFlag = ($row[15] ?? '') == 'Pending' ? 'Pending' : 'Confirmed';
    //
    //            // Get buyer qty and date based on row type
    //            if ($statusFlag == 'Pending') {
    //                $buyerQty = $row[12] ?? 0;
    //                $rawDate = $row[13] ?? '';
    //            } else { // Confirmed
    //                $buyerQty = $row[9] ?? 0;
    //                $rawDate = $row[10] ?? '';
    //            }
    //
    //            // Parse buyer delivery date safely
    //            $buyerDate = null;
    //            if (!empty($rawDate)) {
    //                if (is_numeric($rawDate) && $rawDate > 31) {
    //                    // Excel serial date
    //                    $buyerDate = Date::excelToDateTimeObject($rawDate)->format('Y-m-d');
    //                } else {
    //                    $phpDate = DateTime::createFromFormat('d-m-Y', $rawDate)
    //                        ?: DateTime::createFromFormat('m/d/Y', $rawDate);
    //                    $buyerDate = $phpDate ? $phpDate->format('Y-m-d') : null;
    //                }
    //            }
    //
    //            $openQty = $row[8] ?? 0;
    //
    //            // Skip if buyer quantity exceeds open qty or date is past
    //            if ($buyerQty > $openQty || ($buyerDate && strtotime($buyerDate) < strtotime($today))) {
    //                $this->helper->one_time_message('error', "Row $pid: Qty or Date invalid");
    //                continue;
    //            }
    //
    //            // Update or create PurchaseOrderItemsUpdate
    //            $poUpdate = PurchaseOrderItemsUpdate::updateOrCreate(
    //                ['pid' => $pid],
    //                [
    //                    'purchase_order_id' => $poItem->purchase_order_id,
    //                    'purchase_order_number' => $poItem->purchase_order_number,
    //                    'delivery_qty' => $row[9] ?? 0,
    //                    'delivery_date' => $row[10] ?? null,
    //                    'comments' => $row[11] ?? '',
    //                    'createdby' => '0',
    //                    'createddate' => $today,
    //                    'buyer_delivery_date' => $buyerDate,
    //                    'buyer_delivery_qty' => $buyerQty,
    //                    'buyer_comments' => $row[14] ?? ($statusFlag == 'Pending' ? '' : 'Agreed'),
    //                    'buyer_createdby' => '0',
    //                    'buyer_createddate' => $today,
    //                    'user' => 'Buyer.png',
    //                    'status' => '0',
    //                    'poVersion' => $row[2] ?? '',
    //                    'confirm_date' => null
    //                ]
    //            );
    //
    //            // Confirm PO if delivery matches buyer delivery
    //            if ($poUpdate->delivery_qty == $poUpdate->buyer_delivery_qty &&
    //                $poUpdate->delivery_date == $poUpdate->buyer_delivery_date) {
    //
    //                $poUpdate->update([
    //                    'status' => '1',
    //                    'confirm_date' => $today,
    //                    'buyer_createddate' => $today,
    //                    'user' => 'Buyer.png'
    //                ]);
    //
    //                PurchaseOrderItems::where('id', $pid)->update(['po_status' => 'Confirmed']);
    //            }
    //
    //            // Insert PO history
    //            Po_history::create([
    //                'purchase_order_number' => $poItem->purchase_order_number,
    //                'refid' => $poUpdate->id,
    //                'pid' => $pid,
    //                'delivery_date' => $poUpdate->delivery_date ?? '',
    //                'delivery_qty' => $poUpdate->delivery_qty ?? 0,
    //                'comments' => $poUpdate->comments ?? '',
    //                'createdby' => '0',
    //                'createddate' => $today,
    //                'user' => 'Buyer.png',
    //                'buyer_delivery_date' => $poUpdate->buyer_delivery_date ?? '',
    //                'buyer_delivery_qty' => $poUpdate->buyer_delivery_qty ?? 0,
    //                'buyer_comments' => $poUpdate->buyer_comments ?? '',
    //                'buyer_createdby' => $poUpdate->buyer_createdby ?? '',
    //                'poVersion' => $poUpdate->poVersion ?? '',
    //                'status' => $poUpdate->status,
    //                'buyer_createddate' => $poUpdate->buyer_createddate ?? $today,
    //            ]);
    //
    //            $insertedCount++;
    //        }
    //
    //        $this->helper->one_time_message('success', "$insertedCount records processed successfully.");
    //        return back()->with('success', "$insertedCount records processed successfully.");
    //    }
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
                echo $pid = $row[0];
                $openqty = $row[8];
                $bqty = $row[12];
                if ($row[13] != "") {
                    if (is_numeric($row[13])) {
                        // Convert Excel serial to PHP DateTime
                        $phpDate = Date::excelToDateTimeObject($row[13]);
                        $formattedDate = $phpDate->format('Y-m-d'); // or 'd-m-Y'
                    } else {
                        // Assume it's already a string and convert from d-m-Y
                        $phpDate = DateTime::createFromFormat('d-m-Y', $row[13]) ?: DateTime::createFromFormat('m/d/Y', $row[13]);
                        $formattedDate = $phpDate ? $phpDate->format('Y-m-d') : null;
                    }
                    $bdate = $formattedDate;
                } else {
                    $bdate = "";
                }

                $today = date('Y-m-d');
                if ($bqty == "") {
                    $bqty = 0;
                }
                // echo $bdate;echo $today;echo $bqty;echo $openqty;exit();
                if ((strtotime($bdate) > strtotime($today) || $bdate == "") && $bqty <= $openqty) {
                    $cnt = PurchaseOrderItemsUpdate::where('pid', $pid)->count();
                    if ($cnt > 0) {
                        if ($bqty != '0') {

                            $poItem = DB::table('purchase_order_items')->where('id', $pid)->first();

                            if ($poItem) {
                                PurchaseOrderItemsUpdate::where('pid', $pid)
                                    ->where('purchase_order_id', $poItem->purchase_order_id)
                                    ->where('purchase_order_number', $poItem->purchase_order_number)
                                    ->update([
                                        'createdby' => '0',
                                        'createddate' => date("Y-m-d"),
                                        'buyer_delivery_date' => $bdate,
                                        'buyer_delivery_qty' => $row[12],
                                        'buyer_comments' => $row[14],
                                        'buyer_createdby' => '0',
                                        'buyer_createddate' => '',
                                        'user' => 'Buyer.png',
                                        'status' => "0",
                                        'poVersion' => $row[2],
                                        'confirm_date' => ''
                                    ]);
                            }

                            $vdelqty = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->delivery_qty;
                            $vdeldate = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->delivery_date;
                            $vcomments = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->comments;
                            $bdelqty = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_delivery_qty;
                            $bdeldate = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_delivery_date;
                            $bcomments = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_comments;
                            if ($vdelqty == $bdelqty && $vdeldate == $bdeldate) {
                                PurchaseOrderItemsUpdate::where('pid', $pid)
                                    ->where('purchase_order_id', $poItem->purchase_order_id)
                                    ->where('purchase_order_number', $poItem->purchase_order_number)
                                    ->update([

                                        'buyer_createddate' => date('Y-m-d'),
                                        'user' => 'Buyer.png',
                                        'status' => "1",
                                        'confirm_date' =>  date('Y-m-d'),
                                    ]);
                            }

                            $xId = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->id;


                            $pohist = new Po_history();
                            $pohist->purchase_order_number = DB::table('purchase_order_items')->where('id', $pid)->first()->purchase_order_number;
                            $pohist->refid = $xId;
                            $pohist->pid = $pid;
                            $pohist->delivery_date = "";
                            $pohist->delivery_qty = '0';
                            $pohist->comments = "";
                            $pohist->createdby =  '0';
                            $pohist->createddate = date("Y-m-d");
                            $pohist->user = 'Buyer.png';
                            $pohist->buyer_delivery_date =  $bdate;
                            $pohist->buyer_delivery_qty =  $row[12];
                            $pohist->buyer_comments =  $row[14];
                            $pohist->buyer_createdby = "";
                            $pohist->poVersion =  $row[2];
                            $pohist->status =  '0';
                            $pohist->buyer_createddate = date("Y-m-d");
                            $pohist->save();

                            if ($vdelqty == $bdelqty && $vdeldate == $bdeldate) {

                                $pohist1 = new Po_history();
                                $pohist1->purchase_order_number = DB::table('purchase_order_items')->where('id', $pid)->first()->purchase_order_number;
                                $pohist1->refid = $xId;
                                $pohist1->pid = $pid;
                                $pohist1->delivery_date = $vdeldate;
                                $pohist1->delivery_qty = $vdelqty;
                                $pohist1->comments = $vcomments;
                                $pohist1->createdby =  '0';
                                $pohist1->createddate = date("Y-m-d");
                                $pohist1->user = 'Buyer.png';
                                $pohist1->buyer_delivery_date =  $bdeldate;
                                $pohist1->buyer_delivery_qty =   $bdelqty;
                                $pohist1->buyer_comments =  $bcomments;
                                $pohist1->status =  '1';
                                $pohist1->buyer_createdby = "";
                                $pohist1->poVersion =  $row[2];
                                $pohist1->buyer_createddate = date("Y-m-d");
                                $pohist1->save();





                                PurchaseOrderItems::where('id', $pid)

                                    ->update([


                                        'po_status' => "Confirmed"
                                    ]);
                            }

                            $this->helper->one_time_message('success', 'Saved Successfully');
                        }
                    }
                } else {
                    $this->helper->one_time_message('error', 'File Upload Failed, Qty or Date wrong');
                }
            } else {
                if (empty(array_filter($row))) {
                    continue;
                }
                $pid = $row[0];
                $openqty = $row[8];
                $bqty = $row[9];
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
                    $bdate = $formattedDate;
                } else {
                    $bdate = "";
                }

                $today = date('Y-m-d');
                if ($bqty == "") {
                    $bqty = 0;
                }
                // echo $vdate;echo $today;echo $vqty;echo $openqty;exit();
                if ((strtotime($bdate) > strtotime($today) || $bdate == "") && $bqty <= $openqty) {
                    $cnt = PurchaseOrderItemsUpdate::where('pid', $pid)->count();
                    if ($cnt > 0) {
                        if ($bqty != '0') {

                            $poItem = DB::table('purchase_order_items')->where('id', $pid)->first();

                            if ($poItem) {
                                PurchaseOrderItemsUpdate::where('pid', $pid)
                                    ->where('purchase_order_id', $poItem->purchase_order_id)
                                    ->where('purchase_order_number', $poItem->purchase_order_number)
                                    ->update([
                                        'createdby' => '0',
                                        'createddate' => date("Y-m-d"),
                                        'buyer_delivery_date' => $bdate,
                                        'buyer_delivery_qty' => $row[9],
                                        'buyer_comments' => 'Agreed',
                                        'buyer_createdby' => '0',
                                        'buyer_createddate' => '',
                                        'user' => 'Buyer.png',
                                        'status' => "0",
                                        'poVersion' => $row[2],
                                        'confirm_date' => ''
                                    ]);
                            }

                            $vdelqty = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->delivery_qty;
                            echo  $vdeldate = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->delivery_date;
                            $vcomments = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->comments;
                            $bdelqty = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_delivery_qty;
                            echo    $bdeldate = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_delivery_date;
                            $bcomments = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->buyer_comments;
                            if ($vdelqty == $bdelqty && $vdeldate == $bdeldate) {
                                PurchaseOrderItemsUpdate::where('pid', $pid)
                                    ->where('purchase_order_id', $poItem->purchase_order_id)
                                    ->where('purchase_order_number', $poItem->purchase_order_number)
                                    ->update([

                                        'buyer_createddate' => date('Y-m-d'),
                                        'user' => 'Buyer.png',
                                        'status' => "1",
                                        'confirm_date' =>  date('Y-m-d'),
                                    ]);
                            }

                            $xId = DB::table('purchase_order_items_update')->where('pid', $pid)->first()->id;


                            $pohist = new Po_history();
                            $pohist->purchase_order_number = DB::table('purchase_order_items')->where('id', $pid)->first()->purchase_order_number;
                            $pohist->refid = $xId;
                            $pohist->pid = $pid;
                            $pohist->delivery_date = "";
                            $pohist->delivery_qty = '0';
                            $pohist->comments = "";
                            $pohist->createdby =  '0';
                            $pohist->createddate = date("Y-m-d");
                            $pohist->user = 'Buyer.png';
                            $pohist->buyer_delivery_date =  $bdate;
                            $pohist->buyer_delivery_qty =  $row[9];
                            $pohist->buyer_comments =  'Agreed';
                            $pohist->buyer_createdby = "";
                            $pohist->poVersion =  $row[2];
                            $pohist->status =  '0';
                            $pohist->buyer_createddate = date("Y-m-d");
                            $pohist->save();

                            if ($vdelqty == $bdelqty && $vdeldate == $bdeldate) {

                                $pohist1 = new Po_history();
                                $pohist1->purchase_order_number = DB::table('purchase_order_items')->where('id', $pid)->first()->purchase_order_number;
                                $pohist1->refid = $xId;
                                $pohist1->pid = $pid;
                                $pohist1->delivery_date = $vdeldate;
                                $pohist1->delivery_qty = $vdelqty;
                                $pohist1->comments = $vcomments;
                                $pohist1->createdby =  '0';
                                $pohist1->createddate = date("Y-m-d");
                                $pohist1->user = 'Buyer.png';
                                $pohist1->buyer_delivery_date =  $bdeldate;
                                $pohist1->buyer_delivery_qty =   $bdelqty;
                                $pohist1->buyer_comments =  $bcomments;
                                $pohist1->status =  '1';
                                $pohist1->buyer_createdby = "";
                                $pohist1->poVersion =  $row[2];
                                $pohist1->buyer_createddate = date("Y-m-d");
                                $pohist1->save();

                                PurchaseOrderItems::where('id', $pid)
                                    ->update([


                                        'po_status' => "Confirmed"
                                    ]);
                            }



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

    //    public function confirmnotifytovendor( Request $request ) {
    //        $pono=  $_REQUEST[ 'pono' ];
    //
    //
    //        $pocurrentstatus = Purchaseorders::where( 'number', $pono )->first()->status;
    //        if($pocurrentstatus=='Buyer to Confirm / Accept PO Delivery Date')
    //        {
    //            $Purchaseorders = new PurchaseOrders();
    //            $Purchaseorders::where('number', $pono)->update(['status' =>'PO Confirmed By Buyer']);
    //            $PurchaseOrderItems = new PurchaseOrderItems();
    //            $PurchaseOrderItems::where('purchase_order_number', $pono)->update(['po_status' =>'Completed']);
    //        }
    //
    //        $Purchaseorders= new purchaseorders();
    //        $Purchaseorders::where( 'number', $pono )->update( [ 'notifyconfirmtovendor' => '1','notifytovendor' => '1','notifytobuyer' => '1', 'confirmdate_acceptedbybuyer' => date("Y-m-d")] );
    //
    //        //Post api to sap
    //        $material_code = DB::table( 'purchase_order_items' )->where( 'id', $val )->first()->material_code;
    //        $plant = DB::table( 'purchase_order_items' )->where( 'id', $val )->first()->storage_loc;
    //        $po_item = DB::table( 'purchase_order_items' )->where( 'id', $val )->first()->po_item;
    //        $po_item_schd = DB::table( 'purchase_order_items' )->where( 'id', $val )->first()->po_item_schedule;
    //        $poItems = [];
    //        $xlist = DB::table('purchase_order_items_update')->where( 'pid', $val )->where( 'status', '1' )->orderBy('id', 'asc')->get();
    //        foreach ($xlist as $list) {
    //
    //            $poItems[] = [
    //                'Ebeln'    => $pono,
    //                'Ebelp'    => $po_item,
    //                'Etenr'    => $po_item_schd,
    //                'Plant'    => $plant,
    //                'Material' => $material_code,
    //                'ConfQty'  => $list->buyer_delivery_qty,
    //                'ConfDate' => $list->buyer_delivery_date
    //            ];
    //        }
    //
    //        // Build the full JSON structure
    //        $payload = [
    //            'd' => [
    //                'UpdateDate' => date('d.m.Y'),
    //                'POITEM' => [
    //                    'results' => $poItems
    //                ]
    //            ]
    //        ];
    //
    //        // Send POST API call
    //        $response = Http::withHeaders([
    //            'Content-Type' => 'application/json',
    //            'Accept' => 'application/json'
    //        ])->post('http://10.15.11.128:8000/sap/opu/odata/sap/ZVPN_API_SRV/POHDRSet?sap-client=500', $payload);
    //
    //        // Handle response
    //        if (!$response->successful()) {
    //            Log::error('SAP POST Failed: ' . $response->body());
    //            return response()->json(['message' => 'SAP Update Failed'], 500);
    //        }
    //
    //        //api close
    //
    //
    //        return "ok";
    //    }

    public function quicksource(Request $request)
    {
        $pono = "";
        $mdrno = "";
        $i = 1;
        $today = date('d-M-Y');
        echo   $buyerid = session()->get('buyer_id');

        $partnolist = DB::table('quicksource')
            ->where('createdby', session()->get('buyer_id'))
            ->groupBy('customer_partno')
            ->get();
        $rfqlist = DB::table('quicksource')
            ->where('createdby', session()->get('buyer_id'))
            ->groupBy('rfqNo')
            ->get();


        $po_group = DB::table('purchase_orders')
            ->where('buyerid', $buyerid)
            ->first();

        if ($po_group) {

            $buyername           = $po_group->buyerName;
            $buyercode          = $po_group->purchase_group;
            $buyeremail  = $po_group->buyerEmailID;
        } else {

            $buyername           = null;
            $buyercode          = null;
            $buyeremail  = null;
        }


        $recordlist = DB::table('quicksource')
            ->where('createdby', session()->get('buyer_id'))
            ->where('createddate', date('Y-m-d'))
            // ->where('created_at', $latestTime)
            ->where('status', '0')
            ->get();
        $cnt = Quick_source::where('createdby', session()->get('buyer_id'))->where('createddate', date('Y-m-d'))->where('status', '0')->count();
        if ($cnt > 0) {
            $rfqNo = Quick_source::where('createdby', session()->get('buyer_id'))->where('createddate', date('Y-m-d'))->where('status', '0')->first()->rfqNo;
        } else {
            $rfqNo = "";
        }
        $cnt = DB::table('qacount')->where('createdby', session()->get('buyer_id'))->count();
        $check = Quick_source::where('createdby', session()->get('buyer_id'))
            ->where('status', '0')->where('createddate', date('Y-m-d'))->count();
        return view('buyer.quicksource', compact('rfqNo', 'partnolist', 'rfqlist', 'buyeremail', 'cnt', 'pono', 'i', 'recordlist', 'mdrno', 'check', 'today', 'buyercode', 'buyername'));
    }
    public function buyer_download_quick_resource(Request $request)
    {
        $path = public_path('assets/Quick Source Template.xlsx');
        return response()->download($path);
    }
    public function buyer_upload_quick_resource(Request $request)
    {
    $validator = Validator::make($request->all(), [
        'excel_file' => 'required|mimes:xlsx,xls,csv'
    ]);

    if ($validator->fails()) {
        return back()->with('error', 'Please upload a valid Excel file.');
    }

    $file = $request->file('excel_file');
    $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
    $worksheet = $spreadsheet->getActiveSheet();
    $rows = $worksheet->toArray();

    $insertedCount = 0;
    $skippedCount = 0;
    $buyerId = session()->get('buyer_id');
    $today = date('Y-m-d');

    // deactivate old records
    DB::table('quicksource')
        ->where('createdby', $buyerId)
        ->update(['status' => 1]);

    foreach (array_slice($rows, 1) as $row) {
        if (empty(array_filter($row))) continue; // skip empty rows

        $countrycode = $row[11] ?? 'GB';
        $currency = $row[12] ?? 'USD';

        if (empty($countrycode) || empty($currency)) {
            $skippedCount++;
            continue;
        }

        Quick_source::create([
            'createdby'      => $buyerId,
            'createddate'    => $today,
            'customer_partno'=> $row[1] ?? null,
            'smhet_part'     => $row[2] ?? null,
            'mfg_partno'     => $row[3] ?? null,
            'descrp'         => $row[4] ?? null,
            'manufacturer'   => $row[5] ?? null,
            'commodity'      => $row[6] ?? null,
            'uom'            => $row[7] ?? null,
            'qty'            => $row[8] ?? null,
            'project_qty'    => $row[9] ?? null,
            'project_code'   => $row[10] ?? null,
            'countrycode'    => $countrycode,
            'currency'       => $currency,
            'status'         => '0',
            'latest'         => '0',
            'rfqNo'          => '',
        ]);

        $insertedCount++;
    }

    $message = "{$insertedCount} records inserted successfully.";
    if ($skippedCount > 0) {
        $message .= " ({$skippedCount} rows skipped due to missing country code or currency)";
    }

    return back()->with('success', $message);
    }


    public function buyer_remove_qs(Request $request)
    {
        Quick_source::where('createdby', session()->get('buyer_id'))->where('status', '0')->where('createddate', date('Y-m-d'))
            ->delete();

        return redirect()->back()->with('success', 'Removed Successfully.');
    }
    public function insertParts()
    {
        $buyerId = session()->get('buyer_id');
        $today = date('Y-m-d');

        // Get API settings
        $po = Qasetting::find(1);
        if (!$po) {
            return response()->json(['success' => false, 'error' => 'API Key Failure']);
        }

        $apikey = $po->apikey;
        $qaurl = $po->qaurl;






        // Determine the latest created_at time
        // $latestTime = DB::table('quicksource')->where('createdby', $buyerId)->max('created_at');

        // Update 'latest' for older records


        $client = new Client();
        $qas = DB::table('quicksource')
            ->where('createdby', $buyerId)
            ->where('status', '0')
            ->where('createddate', $today)
            ->select('id', 'customer_partno', 'countrycode', 'currency', 'created_at')
            ->get();
        if ($qas->isEmpty()) {
            return response()->json(['success' => true, 'message' => 'No new items to process']);
        }
        $number = rand(1000, 9999);
        foreach ($qas as $prodct) {

            $Qsc = new Qacount();
            $Qsc->createdby     = $buyerId;
            $Qsc->dt   = $today;
            $Qsc->cnt = 1;
            $Qsc->save();


            // Call API
            try {
                $response = $client->get($qaurl, [
                    'query' => [
                        'searchTerm'  => $prodct->customer_partno,
                        'countryCode' => $prodct->countrycode,
                        'currency'    => $prodct->currency,
                        'apiKey'      => $apikey
                    ]
                ]);
                $json = json_decode($response->getBody()->getContents(), true);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Api Limit Exceeded']);
                Log::error("API call failed for part {$prodct->customer_partno}: " . $e->getMessage());
                continue; // skip this product if API fails
            }

            DB::beginTransaction();
            try {
                // Insert into parts table
                $partId = DB::table('parts')->insertGetId([
                    'search_term' => $json['search_term'] ?? null,
                    'country_code' => $json['country_code'] ?? null,
                    'version' => $json['version'] ?? null,
                    'status' => $json['status'] ?? null,
                    'created_date' => $today,
                    'itemid' => $prodct->id,
                    'parts_returned' => $json['parts_returned'] ?? null,
                ]);

                // Process stock items
                $stockItems = $json['stock'] ?? $json['stocks'] ?? [];
                foreach ($stockItems as $item) {
                    if (!is_array($item)) continue;

                    $stockId = DB::table('stocks')->insertGetId([
                        'part_id' => $partId,
                        'mpn_aliases' => $item['mpn_aliases'] ?? null,
                        'category' => $item['category'] ?? null,
                        'packsize' => $item['packsize'] ?? null,
                        'description' => $item['description'] ?? null,
                        'manufacturer' => $item['manufacturer'] ?? null,
                        'moq' => $item['moq'] ?? null,
                        'special_flag' => $item['special_flag'] ?? null,
                        'cpn_aliases' => $item['cpn_aliases'] ?? null,
                        'partner_stock_quantity' => $item['partner_stock_quantity'] ?? null,
                        'on_order_quantity' => $item['on_order_quantity'] ?? null,
                        'packaging' => $item['packaging'] ?? null,
                        'sku' => $item['sku'] ?? null,
                        'factory_stock_quantity' => $item['factory_stock_quantity'] ?? null,
                        'source_manufacturer' => $item['source_manufacturer'] ?? null,
                        'source_packaging' => $item['source_packaging'] ?? null,
                        'lead_time_format' => $item['lead_time_format'] ?? null,
                        'source_currency' => $item['source_currency'] ?? null,
                        'quantity_in_stock' => $item['quantity_in_stock'] ?? null,
                        'source_part_number' => $item['source_part_number'] ?? null,
                        'part_number' => $item['part_number'] ?? null,
                        'distributor_authorisation_status' => $item['distributor_authorisation_status'] ?? null,
                        'part_series' => $item['part_series'] ?? null,
                        'image_url' => $item['image_url'] ?? null,
                        'buy_now_url' => $item['buy_now_url'] ?? null,
                        'life_cycle' => $item['life_cycle'] ?? null,
                        'lead_time' => $item['lead_time'] ?? null,
                        'lead_time_weeks' => $item['lead_time_weeks'] ?? null,
                        'source_lead_time' => $item['source_lead_time'] ?? null,
                        'date_code' => $item['date_code'] ?? null,
                        'datasheet_url' => $item['datasheet_url'] ?? null,
                    ]);

                    // Stock prices
                    if (isset($item['prices']) && is_array($item['prices'])) {
                        foreach ($item['prices'] as $currency => $priceList) {
                            foreach ($priceList as $p) {
                                DB::table('stock_prices')->insert([
                                    'stock_id' => $stockId,
                                    'currency' => $currency,
                                    'unit_break' => $p['unit_break'] ?? null,
                                    'unit_price' => $p['unit_price'] ?? null,
                                ]);
                            }
                        }
                    }

                    // Compliance
                    if (isset($item['compliance']) && is_array($item['compliance'])) {
                        DB::table('stock_compliance')->insert([
                            'stock_id' => $stockId,
                            'rohs' => $item['compliance']['rohs'] ?? 0,
                            'pb_status' => $item['compliance']['pb_status'] ?? null,
                        ]);
                    }

                    // Distributor
                    if (isset($item['distributor']) && is_array($item['distributor'])) {
                        DB::table('stock_distributor')->insert([
                            'stock_id' => $stockId,
                            'distributor_name' => $item['distributor']['distributor_name'] ?? null,
                            'distributor_common_name' => $item['distributor']['distributor_common_name'] ?? null,
                            'distributor_region' => $item['distributor']['distributor_region'] ?? null,
                            'distributor_country' => $item['distributor']['distributor_country'] ?? null,
                            'distributor_logo' => $item['distributor']['distributor_logo'] ?? null,
                            'distributor_id' => $item['distributor']['distributor_id'] ?? null,
                            'distributor_common_id' => $item['distributor']['distributor_common_id'] ?? null,
                        ]);
                    }
                }

                // Update quicksource record
                Quick_source::where('id', $prodct->id)
                    ->update(['rfqno' => 'XYZ' . $number, 'status' => '0', 'latest' => '0']);

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("Failed to process part {$prodct->customer_partno}: " . $e->getMessage());
                continue;
            }
        }

        return response()->json(['success' => true, 'message' => 'All  data saved successfully']);
    }

    public function rfqsearch(Request $request)
    {

        $rules = array(
            'rfqno'      => 'required',

        );

        $fieldNames = array(
            'rfqno'          => 'RFQ Number',
        );

        $validator = Validator::make($request->all(), $rules);
        $validator->setAttributeNames($fieldNames);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        } else {

            $rfqno = trim($_REQUEST['rfqno']);
            $podateRange = trim($_REQUEST['podate']);

            $pofromdate = null;
            $potodate   = null;

            if (!empty($podateRange)) {
                [$pofromdate, $potodate] = array_map('trim', explode('to', $podateRange));
            }

            $query = DB::table('quicksource')
                ->where('createdby', session()->get('buyer_id'))
                ->select('quicksource.*');

            $fruits = $request->input('partno', []);
            if (!empty($fruits)) {
                $query->whereIn('quicksource.customer_partno', $fruits);
            }

            if (!empty($pofromdate) && !empty($potodate)) {
                $query->whereBetween('quicksource.createddate', [$pofromdate, $potodate]);
            }

            if (!empty($rfqno)) {
                $query->where('quicksource.rfqNo', $rfqno);
            }

            $recordlist = $query->orderBy('quicksource.createddate', 'desc')->get();

            $i = 1;
            $today = date('d-M-Y');
            $buyerid = session()->get('buyer_id');

            $partnolist = DB::table('quicksource')
                ->where('createdby', session()->get('buyer_id'))
                ->groupBy('customer_partno')
                ->get();
            $rfqlist = DB::table('quicksource')
                ->where('createdby', session()->get('buyer_id'))
                ->groupBy('rfqNo')
                ->get();


            $po_group = DB::table('purchase_orders')
                ->where('buyerid', $buyerid)
                ->first();

            if ($po_group) {

                $buyername           = $po_group->buyerName;
                $buyercode          = $po_group->purchase_group;
                $buyeremail  = $po_group->buyerEmailID;
            } else {

                $buyername           = null;
                $buyercode          = null;
                $buyeremail  = null;
            }


            $cnt = Quick_source::where('createdby', session()->get('buyer_id'))->where('createddate', date('Y-m-d'))->where('status', '0')->count();
            $rfqNo = $rfqno;
            $cnt = DB::table('qacount')->where('createdby', session()->get('buyer_id'))->count();
            $check = Quick_source::where('createdby', session()->get('buyer_id'))
                ->where('status', '0')->where('createddate', date('Y-m-d'))->count();
            $pono = "";
            $mdrno = "";
            return view('buyer.quicksource', compact('rfqNo', 'partnolist', 'rfqlist', 'buyeremail', 'cnt', 'pono', 'i', 'recordlist', 'mdrno', 'check', 'today', 'buyercode', 'buyername'));
        }
    }
    public function showmaterials(Request $request)
    {
        $pono = "";
        $mdrno = "";
        $i = 1;
        $id = $_REQUEST['id'];
        $today = date('d-M-Y');
        $buyerid = session()->get('buyer_id');


        $po_group = DB::table('purchase_orders')
            ->where('buyerid', $buyerid)
            ->first();

        if ($po_group) {

            $buyername           = $po_group->buyerName;
            $buyercode          = $po_group->purchase_group;
            $buyeremail  = $po_group->buyerEmailID;
        } else {

            $buyername           = null;
            $buyercode          = null;
            $buyeremail  = null;
        }

        $rfqNo = Quick_source::where('createdby', session()->get('buyer_id'))->where('id', $id)->first()->rfqNo;
        $partno = Quick_source::where('createdby', session()->get('buyer_id'))->where('id', $id)->first()->customer_partno;

        $cnt = DB::table('qacount')->where('id', '1')->first()->cnt;
        $check = Quick_source::where('createdby', session()->get('buyer_id'))
            ->where('latest', '0')->where('createddate', date('Y-m-d'))->count();

        $recordlist = DB::table('quicksource')
            ->join('parts', 'quicksource.id', '=', 'parts.itemid')
            ->join('stocks', 'stocks.part_id', '=', 'parts.id')
            ->join('stock_distributor', 'stock_distributor.stock_id', '=', 'stocks.id')
            ->join('stock_prices', 'stock_prices.stock_id', '=', 'stocks.id')
            ->where('quicksource.createdby', session()->get('buyer_id'))
            ->where('quicksource.id', $id)
            ->get();
        // dd($recordlist);

        return view('buyer.showmaterials', compact('id', 'rfqNo', 'partno', 'buyeremail', 'cnt', 'pono', 'i', 'recordlist', 'mdrno', 'check', 'today', 'buyercode', 'buyername'));
    }


    public function downloadExcel(Request $request)
    {
        $partno = $_REQUEST['partnox'];
        $xx = $_REQUEST['selectedids'];

        $recordid = $_REQUEST['recordid'];

        // Ensure $selectedids is an array
        if (!is_array($_REQUEST['selectedids'])) {
            $selectedidsx = explode(',', $_REQUEST['selectedids']);
        }

        $count = count($selectedidsx);
        if ($selectedidsx == "") {
            $count = 0;
        }


        if ($count == 1 && $xx == "") {

            $recordlist = DB::table('quicksource')
                ->join('parts', 'quicksource.id', '=', 'parts.itemid')
                ->join('stocks', 'stocks.part_id', '=', 'parts.id')
                ->join('stock_distributor', 'stock_distributor.stock_id', '=', 'stocks.id')
                ->join('stock_prices', 'stock_prices.stock_id', '=', 'stocks.id')
                ->where('quicksource.createdby', session()->get('buyer_id'))
                ->where('quicksource.id', $recordid)
                ->where('stock_prices.unit_price', '!=', '0')
                ->orderBy('stock_prices.unit_price', 'asc')
                ->take(5)
                ->get();

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $columns = [
                'Slno',
                'Customer PartNo',
                'Manufacturer',
                'Moq',
                'Packaging',
                'Unit Break',
                'Unit Price',
                'Source Currency',
                'Quantity in Stock',
                'Part Number',
                'Buy Now Url',
                'Lead Time Weeks',
                'Datasheet Url',
                'Distributor Name',
                'Distributor Common Name',
                'Distributor Country'
            ];

            $sheet->fromArray($columns, NULL, 'A1');

            $rowIndex = 2;
            $i = 1;
            foreach ($recordlist as $row) {
                $sheet->fromArray([
                    $i++,
                    $row->customer_partno,
                    $row->manufacturer,
                    $row->moq,
                    $row->packaging,
                    $row->unit_break,
                    $row->unit_price,
                    $row->source_currency,
                    $row->quantity_in_stock,
                    $row->part_number,
                    $row->buy_now_url,
                    $row->lead_time_weeks,
                    $row->datasheet_url,
                    $row->distributor_name,
                    $row->distributor_common_name,
                    $row->distributor_country
                ], NULL, 'A' . $rowIndex);
                $rowIndex++;
            }

            $writer = new Xlsx($spreadsheet);
            $fileName = 'quicksource.xlsx';
            $datetime = date('Y-m-d H:i:s');
            // Set headers and output
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Part No :' . $partno   . '_' . $fileName . '"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;
        }
        if ($count < 5) {

            $xx = $_REQUEST['selectedids']; // e.g. "3217,3219,3220,3221,3222"
            $idx = explode(',', $xx);      // convert string to array
            $balance = 5 - $count;         // remaining rows to fetch

            //  Fetch selected records first
            $selectedRecords = DB::table('quicksource')
                ->join('parts', 'quicksource.id', '=', 'parts.itemid')
                ->join('stocks', 'stocks.part_id', '=', 'parts.id')
                ->join('stock_distributor', 'stock_distributor.stock_id', '=', 'stocks.id')
                ->join('stock_prices', 'stock_prices.stock_id', '=', 'stocks.id')
                ->where('quicksource.createdby', session()->get('buyer_id'))
                ->where('quicksource.id', $recordid)
                ->where('stock_prices.unit_price', '!=', '0')
                ->whereNotIn('stock_prices.id', $idx) // exclude selected IDs
                ->orderBy('stock_prices.unit_price', 'asc')
                ->take($balance)
                ->get();

            //  Fetch remaining records to fill up balance
            $remainingRecords = DB::table('quicksource')
                ->join('parts', 'quicksource.id', '=', 'parts.itemid')
                ->join('stocks', 'stocks.part_id', '=', 'parts.id')
                ->join('stock_distributor', 'stock_distributor.stock_id', '=', 'stocks.id')
                ->join('stock_prices', 'stock_prices.stock_id', '=', 'stocks.id')
                ->where('quicksource.createdby', session()->get('buyer_id'))
                ->where('quicksource.id', $recordid)
                ->whereIn('stock_prices.id', $idx)  // selected IDs
                ->orderBy('stock_prices.unit_price', 'asc')
                ->get();

            //  Merge both
            $recordlist = $selectedRecords->merge($remainingRecords);

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $columns = [
                'Slno',
                'Customer PartNo',
                'Manufacturer',
                'Moq',
                'Packaging',
                'Unit Break',
                'Unit Price',
                'Source Currency',
                'Quantity in Stock',
                'Part Number',
                'Buy Now Url',
                'Lead Time Weeks',
                'Datasheet Url',
                'Distributor Name',
                'Distributor Common Name',
                'Distributor Country'
            ];

            $sheet->fromArray($columns, NULL, 'A1');

            $rowIndex = 2;
            $i = 1;
            foreach ($recordlist as $row) {
                $sheet->fromArray([
                    $i++,
                    $row->customer_partno,
                    $row->manufacturer,
                    $row->moq,
                    $row->packaging,
                    $row->unit_break,
                    $row->unit_price,
                    $row->source_currency,
                    $row->quantity_in_stock,
                    $row->part_number,
                    $row->buy_now_url,
                    $row->lead_time_weeks,
                    $row->datasheet_url,
                    $row->distributor_name,
                    $row->distributor_common_name,
                    $row->distributor_country
                ], NULL, 'A' . $rowIndex);
                $rowIndex++;
            }

            $writer = new Xlsx($spreadsheet);
            $fileName = 'quicksource.xlsx';
            $datetime = date('Y-m-d H:i:s');
            // Set headers and output
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Part No :' . $partno   . '_' . $fileName . '"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;
        } elseif ($count == 5) {
            $xx = $_REQUEST['selectedids'];
            $idx = explode(',', $xx);
            $recordlist = DB::table('quicksource')
                ->join('parts', 'quicksource.id', '=', 'parts.itemid')
                ->join('stocks', 'stocks.part_id', '=', 'parts.id')
                ->join('stock_distributor', 'stock_distributor.stock_id', '=', 'stocks.id')
                ->join('stock_prices', 'stock_prices.stock_id', '=', 'stocks.id')
                ->where('quicksource.createdby', session()->get('buyer_id'))
                ->where('quicksource.id', $recordid)
                ->where(function ($query) use ($idx) {
                    foreach ($idx as $x) {
                        $query->orWhere('stock_prices.id', $x);
                    }
                })
                ->orderBy('stock_prices.unit_price', 'asc')
                ->take(5)
                ->get();

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $columns = [
                'Slno',
                'Customer PartNo',
                'Manufacturer',
                'Moq',
                'Packaging',
                'Unit Break',
                'Unit Price',
                'Source Currency',
                'Quantity in Stock',
                'Part Number',
                'Buy Now Url',
                'Lead Time Weeks',
                'Datasheet Url',
                'Distributor Name',
                'Distributor Common Name',
                'Distributor Country'
            ];

            $sheet->fromArray($columns, NULL, 'A1');

            $rowIndex = 2;
            $i = 1;
            foreach ($recordlist as $row) {
                $sheet->fromArray([
                    $i++,
                    $row->customer_partno,
                    $row->manufacturer,
                    $row->moq,
                    $row->packaging,
                    $row->unit_break,
                    $row->unit_price,
                    $row->source_currency,
                    $row->quantity_in_stock,
                    $row->part_number,
                    $row->buy_now_url,
                    $row->lead_time_weeks,
                    $row->datasheet_url,
                    $row->distributor_name,
                    $row->distributor_common_name,
                    $row->distributor_country
                ], NULL, 'A' . $rowIndex);
                $rowIndex++;
            }

            $writer = new Xlsx($spreadsheet);
            $fileName = 'quicksource.xlsx';
            $datetime = date('Y-m-d H:i:s');
            // Set headers and output
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Part No :' . $partno   . '_' . $fileName . '"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;
        }
    }
}
