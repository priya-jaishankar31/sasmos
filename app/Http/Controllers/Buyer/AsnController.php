<?php

namespace App\Http\Controllers\Buyer;
//require 'vendor/autoload.php';
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;
use App\Models\Vendor;
use App\Models\RoleAdmin;
use App\Models\PermissionRole;
use App\Models\Vendor_asn_history;
use App\Models\Mdr_Attachments;
use App\Models\Roles;
use App\Models\PurchaseOrders;
use App\Models\PurchaseOrderItems;
use App\Models\PurchaseOrderItemsUpdate;
use App\Models\BuyerLocations;
use App\Models\MaterialDivisions;
use App\Models\MDR_Asn;
use App\Models\MDR_Asn_items;
use App\Models\MaterialGroups;
use App\Models\Materials;
use App\Http\Helpers\Common;
use Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\DataTables\AdminuserDataTable;
use Illuminate\Support\Carbon;
use DateTime;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VendorAsnExport;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\IOFactory;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use App\Models\Buyer;
use Illuminate\Support\Facades\Log;

class AsnController extends Controller
{
    protected $helper;

    public function __construct()
    {
        $this->helper = new Common;
    }

    public function mdrnotifytovendor(Request $request)
    {
        $pono =  $_REQUEST['pono'];

        //Mail Fn
        $buyerauthid = Auth::guard('buyer')->id();
        $buyeremail = Buyer::where('id', $buyerauthid)->first()->email;

        $po = MDR_Asn::where('mdr_po_no', $pono)
            ->where('buyerid', $buyerauthid)
            ->first();

        $poItems = MDR_Asn::where('mdr_po_no', $pono)
            ->where('buyerid', $buyerauthid)
            ->orderBy('id', 'asc')
            ->get();

        if ($po) {
            // fetch vendor email safely
            $supplierEmail = DB::table('vendor_users')
                ->where('vendor_id', $po->vendor_id)
                ->value('email');  // returns email or null

            if ($supplierEmail) {
                // Send mail to Vendor
                Mail::send(
                    'buyer.emails.mdrbuyernotifytovendor',
                    [
                        'username' => $po->suppName,
                        'poItems'  => $poItems,
                        'buyeremail'  => $buyeremail,
                    ],
                    function ($mail) use ($po, $supplierEmail) {
                        $mail->to($supplierEmail)
                            ->subject('Material Despatch Request (MDR) is Reviewed for Quantity and Dates');
                    }
                );
            }
        }
        //Mail End
        $Purchaseorders = new MDR_Asn();
        $Purchaseorders::where('mdr_po_no', $pono)->update(['notifytovendor' => '1', 'notifytobuyer' => '0']);

        return "ok";
    }
    public function mdrnotifyconfirmtovendor(Request $request)
    {
        $buyerauthid = Auth::guard('buyer')->id();
        try {
            $pono = $request->input('pono');
            $buyeremail = Buyer::where('id', $buyerauthid)->first()->email;
            $asn = DB::table('mdr_asn')->where('mdr_po_no', $pono)->first();
            if (!$asn) {
                return response()->json(['message' => 'PO not found'], 404);
            }

            if ($asn->status == 'Buyer to Confirm / Accept MDR') {
                MDR_Asn::where('mdr_po_no', $pono)
                    ->update(['status' => 'MDR Confirmed By Buyer As ASN']);
            }

            MDR_Asn::where('mdr_po_no', $pono)->update([
                'notifyconfirmtovendor' => '1',
                'notifytobuyer' => '1',
                'notifytovendor' => '1',
                'mdr_date'              => date('Y-m-d'),
                'asn_confirm_date'      => date('Y-m-d'),
                'shipment_date'         => date('Y-m-d')
            ]);

            MDR_Asn_items::where('mdr_po_no', $pono)->update([
                'confirm_date' => date('Y-m-d'),
                'buyer_accepted' => 'Confirmed',
                'asn_no'       => "ASN" . $pono
            ]);


            // Mail Fn
            $buyerauthid = Auth::guard('buyer')->id();
            $buyercode = DB::table('buyer_users')->where('id', Auth::guard('buyer')->id())->first()->buyer_id;
            $po = MDR_Asn::where('buyerid', $buyerauthid)->where('mdr_po_no', $pono)->first(); // adjust query to match your schema
            $poItems = MDR_Asn::where('mdr_po_no', $pono)->where('buyerid', $buyerauthid)->orderBy('id', 'asc')->get();
            if ($po) {
                $supplierEmail = DB::table('vendor_users')
                    ->where('vendor_id', $po->vendor_id)
                    ->first()->email;

                // Send mail to Vendor
                Mail::send('buyer.emails.mdrbuyerconfirmtovendor', [
                    'username' => $po->suppName,
                    'poItems'  => $poItems,
                    'buyeremail'  => $buyeremail,
                ], function ($mail) use ($po, $supplierEmail) {
                    $mail->to($supplierEmail)->subject('Material Despatch Request (MDR) is ACCEPTED as ASN (Advanced Shipment Notice)');
                });
            }
            // Mail End



            // $asnno = DB::table('mdr_asn_items')
            //     ->where('mdr_po_no', $pono)
            //     ->first()->asn_no ?? null;

            // if (!$asnno) {
            //     return response()->json(['message' => 'ASN Number missing'], 500);
            // }

            // // Prepare payload for SAP
            // $asnItems = [];
            // $plant = $asn->mdr_plant;
            // $xlist = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->orderBy('id', 'asc')->get();

            // foreach ($xlist as $item) {
            //     $asnItems[] = [
            //         'Ebeln'    => $pono,
            //         'Ebelp'    => $item->po_items,
            //         'Etenr'    => $item->sch_line_no,
            //         'Werks'    => $plant,
            //         'Matnr'    => $item->material,
            //         'ConfQty'  => $item->buyer_proposed_qty,
            //         'ConfDate' => $item->buyer_proposed_date
            //     ];
            // }

            // $asnPayload = [
            //     'd' => [
            //         'Asnno'     => $asnno,
            //         'UpdateDate'=> date('d.m.Y'),
            //         'ASNITEM'   => ['results' => $asnItems]
            //     ]
            // ];

            // // Send to SAP
            // $response = Http::withHeaders([
            //     'Content-Type' => 'application/json',
            //     'Accept'       => 'application/json'
            // ])->post(
            //     'http://10.15.11.128:8000/sap/opu/odata/sap/ZVPN_API_SRV/ASNHDRSet?sap-client=500',
            //     $asnPayload
            // );

            // if (!$response->successful()) {
            //     Log::error('SAP POST Failed: ' . $response->body());
            //     return response()->json(['message' => 'SAP Update Failed'], 500);
            // }

            return response()->json(['message' => 'MDR successfully confirmed to vendor'], 200);
        } catch (\Exception $e) {
            Log::error('MDR Confirm Error: ' . $e->getMessage());
            return response()->json(['message' => 'Unexpected error: ' . $e->getMessage()], 500);
        }
    }
    public function asn_order()
    {
        $buyerauthid = Auth::guard('buyer')->id();
        $buyerCode = DB::table('buyer_users')->where('id', $buyerauthid)->first()->buyer_id;
        $grouplist = DB::table('buyer_purchasegroup')->where('buyerid', $buyerauthid)->orderBy('id', 'asc')->get();

        // $buyerlocationlist = BuyerLocations::orderBy('id', 'asc')->get();

        $recordlist = DB::table('mdr_asn')
            ->where('mdr_asn.buyerid', $buyerauthid)
            ->groupBy('mdr_no')
            ->get();

        $mdrplant = DB::table('mdr_asn')
            ->where('mdr_asn.buyerid', $buyerauthid)
            ->groupBy('mdr_plant')
            ->orderBy('id', 'desc')
            ->get();

        $mdr_buyer_name = DB::table('mdr_asn')
            ->where('mdr_asn.buyerid', $buyerauthid)
            ->groupBy('mdr_buyer_name')
            ->orderBy('id', 'desc')
            ->get();

        $asnno = DB::table('mdr_asn')
            ->where('mdr_asn.buyerid', $buyerauthid)->where('asn_no', '!=', '')
            ->groupBy('asn_no')
            ->orderBy('id', 'desc')
            ->get();

        $vendorlist = DB::table('mdr_asn')
            ->join('vendor_users', 'vendor_users.vendor_id', '=', 'mdr_asn.vendor_id')
            ->where('mdr_asn.buyerid', $buyerauthid)
            ->groupBy('vendor_users.vendor_id')
            ->orderBy('vendor_users.id', 'desc')
            ->get();

        //dd($vendorlist);
        $i = 1;
        return view('buyer.asn_order', compact('i', 'vendorlist', 'recordlist', 'mdrplant', 'mdr_buyer_name', 'asnno'));
    }
    public function asn_order_filter()
    {
        $buyerauthid = Auth::guard('buyer')->id();
        $buyerCode = DB::table('buyer_users')->where('id', $buyerauthid)->first()->buyer_id;

        $mdrbuyernamek = "";
        $grouplist = DB::table('buyer_purchasegroup')->where('buyerid', $buyerauthid)->orderBy('id', 'asc')->get();


        $recordlistnew = DB::table('mdr_asn')
            ->where('buyerid', $buyerauthid)
            ->groupBy('mdr_po_no')
            ->orderBy('id', 'desc')
            ->get();

        $mdrplant = trim($_REQUEST['mdrplant']);
        $mdrbuyernamek = trim($_REQUEST['mdrbuyernamek']);
        $mdrno = trim($_REQUEST['mdrno']);
        $mdrstatus = trim($_REQUEST['mdrstatus']);
        $asnno = trim($_REQUEST['asnno']);
        $asnstatus = trim($_REQUEST['asnstatus']);

        $mdrdateRange = trim($_REQUEST['mdrdate']);
        $mdrfromdate = substr($mdrdateRange, 0, 10);
        $mdrtodate = substr($mdrdateRange, 14, 25);


        $shipmentdateRange = trim($_REQUEST['shipmentdate']);
        $shipmentdatefromdate = substr($shipmentdateRange, 0, 10);
        $shipmentdatetodate = substr($shipmentdateRange, 14, 25);


        $asnconfirmdateRange = trim($_REQUEST['asnconfirmdate']);
        $asnconfirmfromdate = substr($asnconfirmdateRange, 0, 10);
        $asnconfirmtodate = substr($asnconfirmdateRange, 14, 25);

        $query = DB::table('mdr_asn')
            ->where('buyerid', $buyerauthid);

        if (!empty($mdrplant)) {
            $query->where('mdr_asn.mdr_plant', $mdrplant);
        }
        if (!empty($mdrbuyername)) {
            $query->where('mdr_asn.mdr_buyer_name', $mdrbuyername);
        }
        if (!empty($mdrno)) {
            $query->where('mdr_asn.mdr_no', $mdrno);
        }
        if (!empty($mdrstatus)) {
            $query->where('mdr_asn.status', $mdrstatus);
        }
        if (!empty($asnno)) {
            $query->where('mdr_asn.asn_no', $asnno);
        }
        if (!empty($asnstatus)) {
            $query->where('mdr_asn.asn_status', $asnstatus);
        }

        if (!empty($mdrdateRange)) {
            $query->whereBetween('mdr_asn.mdr_date', [$mdrfromdate, $mdrtodate]);
        }
        if (!empty($shipmentdateRange)) {
            $query->whereBetween('mdr_asn.shipment_date', [$shipmentdatefromdate, $shipmentdatetodate]);
        }
        if (!empty($asnconfirmdateRange)) {
            $query->whereBetween('mdr_asn.asn_confirm_date', [$asnconfirmfromdate, $asnconfirmtodate]);
        }



        $recordlist = $query
            ->groupBy('mdr_po_no')
            ->orderBy('id', 'desc')
            ->get();

        $vendorlist = DB::table('mdr_asn')
            ->join('vendor_users', 'vendor_users.vendor_id', '=', 'mdr_asn.vendor_id')
            ->where('mdr_asn.buyerid', $buyerauthid)
            ->groupBy('vendor_users.vendor_id')
            ->orderBy('vendor_users.id', 'desc')
            ->get();


        //dd($recordlist);
        $i = 1;
        return view('buyer.asn_order_filter', compact(
            'i',
            'vendorlist',
            'recordlist',
            'recordlistnew',
            'mdrplant',
            'mdrbuyernamek',
            'mdrno',
            'mdrstatus',
            'asnno',
            'asnstatus',
            'mdrdateRange',
            'shipmentdateRange',
            'asnconfirmdateRange'
        ));
    }
    public function viewmdr_asn(Request $request)
    {
        $mdrno = trim($_REQUEST['mdrno']);
        $buyerid = session()->get('buyer_id');
        $buyerauthid = Auth::guard('buyer')->id();
        $buyer_id = DB::table('buyer_users')->where('id', Auth::guard('buyer')->id())->first()->buyer_id; //exit();
        $pono = trim($_REQUEST['pono']);
        $grouplist = DB::table('buyer_purchasegroup')->where('buyerid', $buyer_id)->orderBy('id', 'asc')->get();


        $poversion = DB::table('purchase_orders')->where('number', $pono)->first()->poVersion;

        $buyerCode = DB::table('purchase_orders')->where('number', $pono)->first()->buyerCode;
        $buyer_code = $buyerCode;
        $buyer_name = DB::table('purchase_orders')->where('number', $pono)->first()->buyerName;
        $buyername = $buyer_name;

        $plant = DB::table('mdr_asn')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->first()->mdr_plant;


        $plantaddress = DB::table('purchase_orders')->where('number', $pono)->where('buyerCode', $buyerCode)->first()->plantAddress;
        $suppliercode = DB::table('purchase_orders')->where('number', $pono)->first()->supplier;
        $suppliername = DB::table('purchase_orders')->where('number', $pono)->first()->suppName;

        $vendor_code = DB::table('mdr_asn')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->first()->vendor_id;
        $vendor_name = DB::table('mdr_asn')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->first()->suppName;
        $vendor_address = DB::table('mdr_asn')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->first()->suppAddress;


        $opencnt = Vendor_asn_history::where('pono', $pono)->where('mdr_no', $mdrno)->where('status', '0')->count();
        $closedcnt = Vendor_asn_history::where('pono', $pono)->where('mdr_no', $mdrno)->where('status', '1')->count();
        $pocheck = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->where('buyer_accepted', 'In Progress')->count();
        $po_acknowledge_date = DB::table('mdr_asn')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->first()->po_acknowledge_date;
        $po_notifytovendor = DB::table('mdr_asn')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->first()->notifytovendor;
        $po_notifytoconfirm = DB::table('mdr_asn')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->first()->notifyconfirmtovendor;
        $ackdate = DB::table('mdr_asn')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->first()->po_acknowledge_date;
        $buyerCode = DB::table('purchase_orders')->where('number', $pono)->first()->buyerCode; //exit();
        $i = 1;

        $recordlist = DB::table('mdr_asn_items')
            // ->join('mdr_asn', 'mdr_asn_items.mdr_po_no', '=', 'mdr_asn.mdr_po_no')
            // ->where('mdr_asn.buyerid', $buyerauthid)
            ->where('mdr_asn_items.mdr_no', $mdrno)
            ->groupBy('mdr_asn_items.sch_line_no')
            ->groupBy('mdr_asn_items.po_items')
            ->orderBy('mdr_asn_items.sch_line_no', 'desc')
            ->orderBy('mdr_asn_items.id', 'desc')
            ->orderBy('mdr_asn_items.po_items', 'asc')
            ->orderBy('mdr_asn_items.sch_line_no', 'asc')
            ->get();



        $cnt = Mdr_Attachments::where('pono', $pono)->where('mdrno', $mdrno)->count();
        if ($cnt > 0) {
            $invnos = DB::table('mdr_attach')->where('pono', $pono)->where('mdrno', $mdrno)->first()->invnos;
            $invdts = DB::table('mdr_attach')->where('pono', $pono)->where('mdrno', $mdrno)->first()->invdts;
            $awbno = DB::table('mdr_attach')->where('pono', $pono)->where('mdrno', $mdrno)->first()->awbno;
            $awbdt = DB::table('mdr_attach')->where('pono', $pono)->where('mdrno', $mdrno)->first()->awbdt;
            $freightname = DB::table('mdr_attach')->where('pono', $pono)->where('mdrno', $mdrno)->first()->freightname;
            $shipmentdt = DB::table('mdr_attach')->where('pono', $pono)->where('mdrno', $mdrno)->first()->shipmentdt;
            $awb = DB::table('mdr_attach')->where('pono', $pono)->where('mdrno', $mdrno)->first()->awb;
            $inv = DB::table('mdr_attach')->where('pono', $pono)->where('mdrno', $mdrno)->first()->invoice;
            $coc = DB::table('mdr_attach')->where('pono', $pono)->where('mdrno', $mdrno)->first()->coc;
            $packing = DB::table('mdr_attach')->where('pono', $pono)->where('mdrno', $mdrno)->first()->packing;
            $other = DB::table('mdr_attach')->where('pono', $pono)->where('mdrno', $mdrno)->first()->other;
        } else {
            $invnos = "";
            $invdts = "";
            $awbno = "";
            $awbdt = "";
            $freightname = "";
            $shipmentdt = "";
            $awb = "";
            $inv = "";
            $coc = "";
            $packing = "";
            $other = "";
        }
        return view('buyer.viewmdr_asn', compact('pocheck', 'buyer_code', 'buyername', 'vendor_code', 'vendor_name', 'vendor_address', 'plant', 'buyer_name', 'buyerCode', 'plantaddress', 'suppliercode', 'suppliername', 'poversion', 'mdrno', 'ackdate', 'po_notifytoconfirm', 'po_notifytovendor', 'po_acknowledge_date', 'recordlist', 'pono', 'i', 'opencnt', 'closedcnt', 'invnos', 'invdts', 'awbno', 'awbdt', 'freightname', 'shipmentdt', 'awb', 'inv', 'coc', 'packing', 'other'));
    }


    public function poasndetails(Request $request)
    {
        $pono =  $_REQUEST['pono'];
        $mdrno =  $_REQUEST['mdrno'];
        $materialcode =  $_REQUEST['materialcode'];
        $clist = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->where('material', $materialcode)->orderBy('id', 'asc')->get();
        $i = 1;
        $k = 1;
        $output = "";
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        foreach ($clist as $list) {
            $id = $list->id;

            $vendor_history = DB::table('vendor_asn_history')
                ->where('user', 'Buyer.png')
                ->where('mdr_key_id', $id)
                ->orderBy('id', 'desc')   // highest id
                ->first();

            $buyer_message = $vendor_history ? $vendor_history->message : null;
            $output .= ' <div class="row"><div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">';

            $output .= ' <div  class="expand-table" style="max-height:300px; overflow-y:auto;">
         <table class="custom-table" style="width:100%; margin:auto; border-collapse: collapse;">
        <thead style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2; ">
          <tr>

            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">SlNo</th>

            <th colspan="2"   style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2; ">Buyer&nbsp;Proposed&nbsp;Qty & Date</th>
                <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;" style="width: 200px;">Message</th>
    <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">Action</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;" >PO&nbsp;Ack&nbsp;Date</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">PO&nbsp;Item</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">Schd&nbsp;Line</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;" >Material</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">Material&nbsp;Desc</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;" >UOM</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;" >Delivery&nbsp;Date</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;" >Weekly&nbsp;Consolidated&nbsp;Date</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">Schd&nbsp;Qty</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">Delivered&nbsp;Qty</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">Buyer&nbsp;MDR&nbsp;Qty</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">Vendor&nbsp;Asn&nbsp;Qty</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">Buyer&nbsp;Accepted</th>

            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">Vendor&nbsp;Proposed&nbsp;Qty</th>
            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">Vendor&nbsp;Proposed&nbsp;Date</th>

            <th style="position: sticky; top: 0; background: #87CEEB; color:#000; z-index: 2;">Confirm&nbsp;Date</th>

          </tr>
        </thead>';

            $output .= '<tbody>';

            if ($list->weekly_consolidated_date == "" || $list->weekly_consolidated_date == "0000-00-00") {
                $weekly_consolidated_date = "";
            } else {
                $weekly_consolidated_date = \Carbon\Carbon::parse($list->weekly_consolidated_date)->format('d-M-Y');
            }
            if ($list->vendor_proposed_date == "" || $list->vendor_proposed_date == "0000-00-00") {
                $vendor_proposed_date = "";
            } else {
                $vendor_proposed_date = \Carbon\Carbon::parse($list->vendor_proposed_date)->format('d-M-Y');
            }
            if ($list->confirm_date == "" || $list->confirm_date == "0000-00-00") {
                $confirm_date = "0000-00-00";
            } else {
                $confirm_date = \Carbon\Carbon::parse($list->confirm_date)->format('d-M-Y');
            }
            if ($list->po_acknowledge_date == "" || $list->po_acknowledge_date == "0000-00-00") {
                $po_acknowledge_date = "0000-00-00";
            } else {
                $po_acknowledge_date = \Carbon\Carbon::parse($list->po_acknowledge_date)->format('d-M-Y');
            }

            $historyid = $list->id;
            $confirm_date = DB::table('mdr_asn_items')->where('id', $historyid)->first()->confirm_date;
            if ($confirm_date == "0000-00-00") {
                $output .= '<tr data-id="' . $list->id . ' ">';


                if ($list->vendor_proposed_qty > 0) {
                    $output .= '<td  style="width: 20px;">' . $k++ . '</td>';
                    $output .= '<td colspan="2">';
                    $output .= '<input type="text"   class="form-control buyer-qty" value="' . $list->buyer_proposed_qty . '" style="width: 70px;" />&nbsp;<br>';
                    $output .= '
    <input type="hidden" class="buyer-id" value="' . $list->id . '" />

    <input type="date" class="form-control buyer-date" value="' . $list->buyer_proposed_date . '" min="' . $tomorrow . '" style="width: 140px;" />

    &nbsp;<br><br></td>';

                    $output .= '<td><textarea  class="form-control vendor-message" style="width: 200px;" rows="3"  placeholder="Type your message..." >' . $buyer_message . '</textarea>
    &nbsp;&nbsp;<br></td>';

                    $output .= '<td><button type="button" class="btn btn-sm btn-success save-row">Save</button>
    <button type="button" value="' . $list->id . '" onclick="showhistory(this.value)" class="btn btn-primary">Show History</button>
    <button class="btn btn-info" value="' . $list->id . '" onclick="confirmthis(this.value)">Confirm</button></td>';
                } else {
                    $output .= '<tr data-id="' . $list->id . ' ">';
                    $output .= '<td  style="width: 20px;">' . $k++ . '</td>';
                    $output .= '<td colspan="2">';
                    if ($list->vendor_proposed_qty > 0) {
                        $output .= '<input type="text" class="form-control" readonly   value="' . $list->buyer_proposed_qty . '" style="width: 70px;" />';
                        $output .= '<input type="date" class="form-control" readonly value="' . $list->buyer_proposed_date . '"  style="width: 140px;" />';
                    }
                    $output .= '</td>';


                    $output .= '<td style="width: 200px;"><textarea class="form-control"
          style="width: 200px; height: 60px; border: none; outline: none; resize: none; background: #fff;color: #fff; padding: 6px;"
></textarea></td>';
                    $output .= '<td>  <button style="background-color: white;" type="button"  class="btn btn-primary" >Show History</button></td>';
                }

                $output .= '<td> ' . $po_acknowledge_date . '</td>';
                $output .= '<td>' . $list->purchase_doc_item . '</td>';
                $output .= '<td> ' . $list->po_items  . '</td>';
                $output .= '<td> ' . $list->material . '</td>';
                $output .= '<td>' . $list->material_desc . '</td>';
                $output .= '<td>' . $list->uom . '</td>';
                $output .= '<td>' . $list->delivery_date . '</td>';
                $output .= '<td>' . $weekly_consolidated_date . '</td>';
                $output .= '<td>' . $list->schd_qty . '</td>';
                $output .= '<td>' . $list->delivered_qty . '</td>';
                $output .= '<td>' . $list->buyer_mdr_qty . '</td>';
                $output .= '<td>' . $list->vendor_proposed_qty . '</td>';
                $output .= '<td>' . $list->buyer_accepted . '</td>';

                $output .= '<td>' . $list->vendor_proposed_qty . '</td>';
                $output .= '<td>' . $vendor_proposed_date . '</td>';


                $output .= '<td>' . $confirm_date . '</td>';
                $output .= '</tr>';
            } else {
                $output .= '<tr data-id="' . $list->id . ' ">';
                $output .= '<td  style="width: 20px;">' . $k++ . '</td>';
                $output .= '<td colspan="2">';
                if ($list->vendor_proposed_qty > 0) {
                    $output .= '<input type="text" class="form-control" readonly   value="' . $list->buyer_proposed_qty . '" style="width: 70px;" />';
                    $output .= '<input type="date" class="form-control" readonly value="' . $list->buyer_proposed_date . '"  style="width: 140px;" />';
                }
                $output .= '</td>';
                $output .= '<td><textarea required class="form-control vendor-message" style="width: 200px;" rows="3" placeholder="Type your message...">' . $buyer_message . '</textarea>
    &nbsp;&nbsp;<br></td>';
                $output .= '<td>  <button type="button" value="' . $list->id . '" onclick="showhistory(this.value)" class="btn btn-primary" >Show History</button></td>';
                $output .= '<td> ' . $list->po_acknowledge_date . '</td>';
                $output .= '<td>' . $list->purchase_doc_item . '</td>';
                $output .= '<td> ' . $list->po_items  . '</td>';
                $output .= '<td> ' . $list->material . '</td>';
                $output .= '<td>' . $list->material_desc . '</td>';
                $output .= '<td>' . $list->uom . '</td>';
                $output .= '<td>' . $list->delivery_date . '</td>';
                $output .= '<td>' . $weekly_consolidated_date . '</td>';
                $output .= '<td>' . $list->schd_qty . '</td>';
                $output .= '<td>' . $list->delivered_qty . '</td>';
                $output .= '<td>' . $list->buyer_mdr_qty . '</td>';
                $output .= '<td>' . $list->vendor_proposed_qty . '</td>';
                $output .= '<td>' . $list->buyer_accepted . '</td>';

                $output .= '<td>' . $list->vendor_proposed_qty . '</td>';
                $output .= '<td>' . $vendor_proposed_date;

                $output .= '<td>' . $confirm_date . '</td>';
                $output .= '</tr>';
            }
        }

        $output .= '</tbody></table></div></div></div>';
        return $output;
    }
    public function saveSingleRow(Request $request)
    {
        $mdrItem = DB::table('mdr_asn_items')->where('id', $request->id)->first();

        if (!$mdrItem) {
            return response()->json(['message' => 'Item not found'], 404);
        }
        if ($request->qty == "0" || $request->qty == "") {
            return response()->json([
                'message' => 'Item Qty Must Be Valid',
            ], 400);
        }

        if ($request->qty > $mdrItem->schd_qty) {
            return response()->json([
                'message' => 'Item Qty Must Be Lessthan or Equal Schd Qty',
            ], 400);
        }
        if ($request->date <= date('Y-m-d')) {
            return response()->json([
                'message' => 'Proposed Date Must Be Greaterthan Current Date',
            ], 400);
        }
        if ($request->message == "") {
            return response()->json([
                'message' => 'Please fill the message',
            ], 400);
        }
        $mdr_no = DB::table('mdr_asn_items')->where('id', $request->id)->first()->mdr_no;
        $pono = DB::table('mdr_asn_items')->where('id', $request->id)->first()->mdr_po_no;
        $asnno = DB::table('mdr_asn_items')->where('id', $request->id)->first()->asn_no;
        $vendor_proposed_qty = DB::table('mdr_asn_items')->where('id', $request->id)->first()->vendor_proposed_qty;
        if ($request->message != "") {
            $x = $request->message;
        } else {
            $x = "";
        }
        $Vendor = new Vendor_asn_history();
        $Vendor->mdr_key_id = $request->id;
        $Vendor->mdr_no = $mdr_no;
        $Vendor->pono = $pono;
        $Vendor->asnno = $asnno;
        $Vendor->buyer_mdr_qty =  $request->qty;
        $Vendor->vendor_proposed_qty = '0';
        $Vendor->dates = $request->date;
        $Vendor->message = $x;
        $Vendor->user = "Buyer.png";
        $Vendor->save();

        DB::table('mdr_asn_items')->where('id', $request->id)->update([
            'buyer_proposed_qty' => $request->qty,
            'buyer_proposed_date' => $request->date
        ]);

        //$poackdt = DB::table( 'mdr_asn' )->where( 'mdr_po_no',$pono)->first()->status;

        return response()->json(['message' => 'Saved'], 200);
    }

    public function saveBuyerData(Request $request)
    {
        $vendorData = $request->input('vendorData');
        $errors = [];

        foreach ($vendorData as $item) {

            $vendorqty = DB::table('mdr_asn_items')->where('id', $item['id'])->first()->vendor_proposed_qty;
            if ($vendorqty == "" || $vendorqty == 0) {
                return response()->json([
                    'message' => 'Vendor Not yet Qty,Date Entered',
                ], 400);
            }
            $mdrItem = DB::table('mdr_asn_items')->where('id', $item['id'])->first();

            if (!$mdrItem) {
                $errors[] = "Item ID {$item['id']} not found.";
                continue;
            }

            // Validate numeric
            if (!is_numeric($item['qty']) || !is_numeric($mdrItem->buyer_mdr_qty)) {
                $errors[] = "Invalid quantity for ID {$item['id']}.";
                continue;
            }

            // Debug log
            // Log::info("Vendor Qty: {$item['qty']}, Buyer MDR Qty: {$mdrItem->buyer_mdr_qty}");

            if ($item['qty'] > $mdrItem->schd_qty) {
                return response()->json([
                    'message' => 'Item Qty Must Be Lessthan or Equal Schd Qty',
                ], 400);
            }

            if ($item['date'] <= date('Y-m-d')) {
                return response()->json([
                    'message' => 'Proposed Date Must Be Greaterthan Current Date',
                ], 400);
            }

            if ($item['message'] == "") {
                return response()->json([
                    'message' => 'Please fill the message',
                ], 400);
            }

            $mdr_no = DB::table('mdr_asn_items')->where('id', $item['id'])->first()->mdr_no;
            $pono = DB::table('mdr_asn_items')->where('id', $item['id'])->first()->mdr_po_no; //exit();
            $asnno = DB::table('mdr_asn_items')->where('id', $item['id'])->first()->asn_no;
            $buyer_mdr_qty = DB::table('mdr_asn_items')->where('id', $item['id'])->first()->buyer_mdr_qty;
            $cnt = DB::table('vendor_asn_history')->where('mdr_key_id', $item['id'])->where('mdr_no',  $mdr_no)
                ->where('pono', $pono)->where('asnno',  $asnno)->where('vendor_proposed_qty', $item['qty'])
                ->where('dates',  $item['date'])->where('message', $item['message'])->count();
            if ($cnt == 0) {
                if ($item['message'] != "") {
                    $x = $item['message'];
                } else {
                    $x = "";
                }
                $schd_qty = DB::table('mdr_asn_items')->where('id', $item['id'])->first()->schd_qty;
                $cnt = Vendor_asn_history::where('mdr_key_id', $item['id'])->count();
                if ($cnt == 0) {
                    $schdd_qty = $schd_qty;
                } else {
                    $schdd_qty = '0';
                }

                $Vendor = new Vendor_asn_history();
                $Vendor->mdr_key_id = $item['id'];
                $Vendor->mdr_no = $mdr_no;
                $Vendor->pono = $pono;
                $Vendor->asnno = $asnno;
                $Vendor->schd_qty = $schdd_qty;
                $Vendor->buyer_mdr_qty = $item['qty'];
                $Vendor->vendor_proposed_qty = '0';
                $Vendor->dates = $item['date'];
                $Vendor->message = $x;
                $Vendor->user = "Buyer.png";
                $Vendor->save();
            }

            // Proceed with update
            DB::table('mdr_asn_items')
                ->where('id', $item['id'])
                ->update([
                    'buyer_proposed_qty' => $item['qty'],
                    'buyer_proposed_date' => $item['date']
                ]);
            $cntt = DB::table('vendor_asn_history')
                ->where('mdr_key_id', $item['id'])
                ->where('mdr_no', $mdr_no)
                ->where('pono', $pono)
                ->where('user', 'Buyer.png')
                ->count();
            if ($cntt == 0) {
            } else {
                $x = $item['message'];
                $maxId = DB::table('vendor_asn_history')
                    ->where('mdr_key_id', $item['id'])
                    ->where('mdr_no', $mdr_no)
                    ->where('pono', $pono)
                    ->where('user', 'Buyer.png')->max('id');

                DB::table('vendor_asn_history')
                    ->where('mdr_key_id', $item['id'])
                    ->where('mdr_no', $mdr_no)
                    ->where('pono', $pono)
                    ->where('user', 'Buyer.png')
                    ->where('id',  $maxId)
                    ->update([
                        'buyer_mdr_qty' => $item['qty'],
                        'dates'               => $item['date'],
                        'message'             => $x
                    ]);
            }
        }

        if (!empty($errors)) {
            return response()->json([
                'status' => 'error',
                'message' => $errors
            ], 422);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Buyer data saved successfully'
        ]);
    }
    public function saveBuyerDataConfirm(Request $request)
    {
        $vendorData = $request->input('vendorData');
        $errors = [];

        foreach ($vendorData as $item) {
            $mdrItem = DB::table('mdr_asn_items')->where('id', $item['id'])->first();

            if (!$mdrItem) {
                $errors[] = "Item ID {$item['id']} not found.";
                continue;
            }

            // Validate numeric
            if (!is_numeric($item['qty']) || !is_numeric($mdrItem->buyer_mdr_qty)) {
                $errors[] = "Invalid quantity for ID {$item['id']}.";
                continue;
            }

            // Debug log
            // Log::info("Vendor Qty: {$item['qty']}, Buyer MDR Qty: {$mdrItem->buyer_mdr_qty}");

            if ($item['qty'] > $mdrItem->schd_qty) {
                return response()->json([
                    'message' => 'Item Qty Must Be Lessthan or Equal Schd Qty',
                ], 400);
            }
            if ($item['date'] <= date('Y-m-d')) {
                return response()->json([
                    'message' => 'Proposed Date Must Be Greaterthan Current Date',
                ], 400);
            }

            if ($item['message'] == "") {
                return response()->json([
                    'message' => 'Please fill the message',
                ], 400);
            }

            $mdr_no = DB::table('mdr_asn_items')->where('id', $item['id'])->first()->mdr_no;
            $pono = DB::table('mdr_asn_items')->where('id', $item['id'])->first()->mdr_po_no; //exit();
            $asnnos = DB::table('mdr_asn_items')->where('id', $item['id'])->first()->token;
            $asnno = 'ASN' . $asnnos;
            $buyer_mdr_qty = DB::table('mdr_asn_items')->where('id', $item['id'])->first()->buyer_mdr_qty;
            $cnt = DB::table('vendor_asn_history')->where('mdr_key_id', $item['id'])->where('mdr_no',  $mdr_no)
                ->where('pono', $pono)->where('asnno',  $asnno)->where('vendor_proposed_qty', $item['qty'])
                ->where('dates',  $item['date'])->where('message', $item['message'])->count();
            if ($cnt == 0) {
                if ($item['message'] != "") {
                    $x = $item['message'];
                } else {
                    $x = "";
                }
                $schd_qty = DB::table('mdr_asn_items')->where('id', $item['id'])->first()->schd_qty;
                $cnt = Vendor_asn_history::where('mdr_key_id', $item['id'])->count();
                if ($cnt == 0) {
                    $schdd_qty = $schd_qty;
                } else {
                    $schdd_qty = '0';
                }

                $Vendor = new Vendor_asn_history();
                $Vendor->mdr_key_id = $item['id'];
                $Vendor->mdr_no = $mdr_no;
                $Vendor->pono = $pono;
                $Vendor->asnno = $asnno;
                $Vendor->schd_qty = $schdd_qty;
                $Vendor->buyer_mdr_qty = $item['qty'];
                $Vendor->vendor_proposed_qty = '0';
                $Vendor->dates = $item['date'];
                $Vendor->message = $x;
                $Vendor->status = '0';
                $Vendor->user = "Buyer.png";
                $Vendor->save();


                $vmaxId = DB::table('vendor_asn_history')->where('mdr_key_id', $item['id'])->where('vendor_proposed_qty', '!=', '0')->max('id');
                $vqty = DB::table('vendor_asn_history')->where('id', $vmaxId)->first()->vendor_proposed_qty;

                $bmaxId = DB::table('vendor_asn_history')->where('mdr_key_id', $item['id'])->where('buyer_mdr_qty', '!=', '0')->max('id');
                $bqty = DB::table('vendor_asn_history')->where('id', $bmaxId)->first()->buyer_mdr_qty;
                $cdate = DB::table('vendor_asn_history')->where('id', $bmaxId)->first()->dates;

                $Vendor = new Vendor_asn_history();
                $Vendor->mdr_key_id = $item['id'];
                $Vendor->mdr_no = $mdr_no;
                $Vendor->pono = $pono;
                $Vendor->asnno = $asnno;
                $Vendor->schd_qty = $schd_qty;
                $Vendor->buyer_mdr_qty =  $bqty;
                $Vendor->vendor_proposed_qty = $vqty;
                $Vendor->dates = $cdate;
                $Vendor->message = 'Confirmed';
                $Vendor->user = 'Buyer.png';
                $Vendor->status = '1';
                $Vendor->save();

                DB::table('vendor_asn_history')->where('mdr_key_id', $item['id'])->update([
                    'asnno' => $asnno
                ]);
                DB::table('mdr_asn')->where('mdr_po_no', $pono)->update([
                    'notifytovendor' => '1',
                    'notifytobuyer' => '0'
                ]);
                DB::table('mdr_asn_items')->where('id', $item['id'])->update([
                    'asn_no' => $asnno
                ]);
                $tok = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->where('mdr_no', $mdr_no)->first()->token;
                $tokens = 'ASN' . $tok;
                DB::table('mdr_asn')->where('mdr_po_no', $pono)->where('mdr_no', $mdr_no)->update([
                    'asn_no' => $tokens
                ]);

                DB::table('mdr_asn_items')->where('id', $item['id'])->update([
                    'confirm_date' => date('Y-m-d'),
                    'buyer_accepted' => 'Confirmed'
                ]);
            }

            // Proceed with update
            DB::table('mdr_asn_items')
                ->where('id', $item['id'])
                ->update([
                    'buyer_proposed_qty' => $item['qty'],
                    'buyer_proposed_date' => $item['date']
                ]);
        }

        if (!empty($errors)) {
            return response()->json([
                'status' => 'error',
                'message' => $errors
            ], 422);
        }



        return response()->json([
            'status' => 'success',
            'message' => 'Buyer data saved successfully'
        ]);
    }

    public function getbuyerasnhistorybyid(Request $request)
    {
        $val = $_REQUEST['val'];
        $mdrno = $_REQUEST['mdrno'];

        $clist = DB::table('vendor_asn_history')->where('mdr_key_id', '=', $val)->where('mdr_no', '=', $mdrno)->orderBy('id', 'asc')->get();
        $mdr_no = DB::table('mdr_asn_items')->where('id', $val)->where('mdr_no', '=', $mdrno)->first()->mdr_no;
        $pono = DB::table('mdr_asn_items')->where('id', $val)->where('mdr_no', '=', $mdrno)->first()->mdr_po_no; //exit();
        $asnno = DB::table('mdr_asn_items')->where('id', $val)->where('mdr_no', '=', $mdrno)->first()->asn_no;

        $i = 1;
        $output = "";
        $output .= ' <table class="table"><tr colspan="5"><td ><strong><h4><font color="blue" >Buyer History (Mdr No :' . $mdr_no . '   Po No : ' . $pono . '    Asn No : ' . $asnno . ')</font></h4></strong></td><td><img src="../images/close.png" onclick="allasnhistoryclose();" width="30" height="30" /></td></tr></table>';
        $output .= '<table class="table">';
        $output .= ' <thead class="thead-dark"><tr><th scope="col">#</th><th scope="col">User</th><th scope="col">Mdr No</th><th scope="col">Po No</th><th scope="col">Asn No</th><th scope="col">Schd Qty</th><th scope="col">Buyer Mdr Qty</th><th scope="col">Vendor Proposed Qty</th><th scope="col">Proposed Date</th><th scope="col">Message</th><th scope="col">Status</th><th scope="col">CreatedAt</th></tr></thead>';
        $output .= ' <tbody>';
        foreach ($clist as $list) {
            if ($list->status == "1") {
                $status = "Closed";
            } else {
                $status = "Open";
            }
            $output .= '<tr><th>' . $i++ . '</th><td><img src="../images/' . $list->user . '" style="width: 50px;height: 50px;"/> </td><td>' . $list->mdr_no . '</td><td>' . $list->pono . '</td><td>' . $list->asnno . '</td><td>' . $list->schd_qty . '</td><td>' . $list->buyer_mdr_qty . '</td><td >' . $list->vendor_proposed_qty . '</td><td>' . $list->dates . '</td><td >' . $list->message . '</td><td >' . $status . '</td><td >' . $list->created_at . '</td></tr>';
        }

        $output .= ' <tbody></table>';
        return $output;
    }
    public function getbuyerasnhistorybypo(Request $request)
    {
        $val = $_REQUEST['val'];
        $mdrno = $_REQUEST['mdrno'];

        $clist = DB::table('vendor_asn_history')->where('pono', '=', $val)->where('mdr_no', '=', $mdrno)->orderBy('mdr_key_id', 'asc')->get();
        $mdr_no = DB::table('mdr_asn_items')->where('mdr_po_no', $val)->where('mdr_no', '=', $mdrno)->first()->mdr_no;
        $pono = DB::table('mdr_asn_items')->where('mdr_po_no', $val)->where('mdr_no', '=', $mdrno)->first()->mdr_po_no; //exit();
        $asnno = DB::table('mdr_asn_items')->where('mdr_po_no', $val)->where('mdr_no', '=', $mdrno)->first()->asn_no;

        $i = 1;
        $output = "";
        $output .= ' <table class="table"><tr colspan="5"><td ><strong><h4><font color="blue" >Buyer History (Mdr No :' . $mdr_no . '   Po No : ' . $pono . '    Asn No : ' . $asnno . ')</font></h4></strong></td><td><img src="../images/close.png" onclick="allasnhistoryclose();" width="30" height="30" /></td></tr></table>';
        $output .= '<table class="table">';
        $output .= ' <thead class="thead-dark"><tr><th scope="col">#</th><th scope="col">User</th><th scope="col">PO Item No</th><th scope="col">Schd Qty</th><th scope="col">Buyer Mdr Qty</th><th scope="col">Vendor Proposed Qty</th><th scope="col">Proposed Date</th><th scope="col">Message</th><th scope="col">Status</th><th scope="col">CreatedAt</th></tr></thead>';
        $output .= ' <tbody>';
        foreach ($clist as $list) {
            if ($list->status == "1") {
                $status = "Closed";
            } else {
                $status = "Open";
            }
            $output .= '<tr><th>' . $i++ . '</th><td><img src="../images/' . $list->user . '" style="width: 50px;height: 50px;"/> </td><td>' . $list->mdr_key_id . '</td><td>' . $list->schd_qty . '</td><td>' . $list->buyer_mdr_qty . '</td><td >' . $list->vendor_proposed_qty . '</td><td>' . $list->dates . '</td><td >' . $list->message . '</td><td >' . $status . '</td><td >' . $list->created_at . '</td></tr>';
        }

        $output .= ' <tbody></table>';
        return $output;
    }

    public function confirmbyid(Request $request)
    {
        $val = $_REQUEST['val'];



        DB::table('mdr_asn_items')->where('id', $val)->update([
            'confirm_date' => date('Y-m-d'),
            'buyer_accepted' => 'Confirmed'
        ]);
        $schd_qty = DB::table('mdr_asn_items')->where('id', $val)->first()->schd_qty;
        $mdr_no = DB::table('mdr_asn_items')->where('id', $val)->first()->mdr_no;
        $pono = DB::table('mdr_asn_items')->where('id', $val)->first()->mdr_po_no;
        $token = DB::table('mdr_asn_items')->where('id', $val)->first()->token;
        $asnno = 'ASN' . $token;

        $vmaxId = DB::table('vendor_asn_history')->where('mdr_key_id', $val)->where('vendor_proposed_qty', '!=', '0')->max('id');
        $vqty = DB::table('vendor_asn_history')->where('id', $vmaxId)->first()->vendor_proposed_qty;

        $cnt = Vendor_asn_history::where('pono', $pono)->where('mdr_key_id', $val)->where('user', 'Buyer.png')->count();
        if ($cnt > 0) {
            $bmaxId = DB::table('vendor_asn_history')->where('mdr_key_id', $val)->where('buyer_mdr_qty', '!=', '0')->max('id');
            $bqty = DB::table('vendor_asn_history')->where('id', $bmaxId)->first()->buyer_mdr_qty;
            $cdate = DB::table('vendor_asn_history')->where('id', $bmaxId)->first()->dates;
        }
        if ($cnt == 0) {
            $vmaxIdd = DB::table('vendor_asn_history')->where('pono', $pono)->where('mdr_key_id', $val)->where('user', 'Supplier.png')->max('id');
            $bqty = DB::table('vendor_asn_history')->where('id', $vmaxId)->first()->vendor_proposed_qty;
            $bdt = DB::table('vendor_asn_history')->where('id', $vmaxId)->first()->dates;
            $Vendor = new Vendor_asn_history();
            $Vendor->mdr_key_id = $val;
            $Vendor->mdr_no = $mdr_no;
            $Vendor->pono = $pono;
            $Vendor->asnno = $asnno;
            $Vendor->schd_qty = $schd_qty;
            $Vendor->buyer_mdr_qty =  $bqty;
            $Vendor->vendor_proposed_qty = 0;
            $Vendor->dates = $bdt;
            $Vendor->message = 'Ok';
            $Vendor->user = 'Buyer.png';
            $Vendor->status = '0';
            $Vendor->save();
        }


        DB::table('vendor_asn_history')->where('mdr_key_id', $val)->update([
            'asnno' => $asnno
        ]);

        $tok = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->where('mdr_no', $mdr_no)->first()->token;
        $tokens = 'ASN' . $tok;
        DB::table('mdr_asn')->where('mdr_po_no', $pono)->where('mdr_no', $mdr_no)->update([
            'asn_no' => $tokens
        ]);


        $bmaxId = DB::table('vendor_asn_history')->where('mdr_key_id', $val)->where('buyer_mdr_qty', '!=', '0')->max('id');
        $bqty = DB::table('vendor_asn_history')->where('id', $bmaxId)->first()->buyer_mdr_qty;
        $cdate = DB::table('vendor_asn_history')->where('id', $bmaxId)->first()->dates;

        $Vendor1 = new Vendor_asn_history();
        $Vendor1->mdr_key_id = $val;
        $Vendor1->mdr_no = $mdr_no;
        $Vendor1->pono = $pono;
        $Vendor1->asnno = $asnno;
        $Vendor1->schd_qty = $schd_qty;
        $Vendor1->buyer_mdr_qty = $bqty;
        $Vendor1->vendor_proposed_qty = $vqty;
        $Vendor1->dates = $cdate;
        $Vendor1->message = 'Confirmed';
        $Vendor1->user = 'Buyer.png';
        $Vendor1->status = '1';

        try {
            $Vendor1->save();
        } catch (\Throwable $e) {
            dd("Error: " . $e->getMessage());
        }
        DB::table('mdr_asn_items')->where('id', $val)->update([
            'asn_no' => $asnno,
            'buyer_proposed_qty' => $bqty,
            'buyer_proposed_date' => $cdate,
            'confirm_date' => date('Y-m-d')
        ]);

        return response()->json(['message' => 'Saved'], 200);
    }


    public function buyerpostattach(Request $request)
    {
        $mdrno = $request->mdrno;
        $vendorid = DB::table('mdr_asn')->where('mdr_po_no', $request->pono)->where('mdr_no', $mdrno)->first()->vendor_id;

        $pocurrentstatus = DB::table('mdr_asn')->where('mdr_po_no', '=', $request->pono)->where('mdr_no', $mdrno)->first()->status;
        if ($pocurrentstatus == 'MDR Confirmed By Buyer As ASN') {
            $Purchaseorders = new MDR_Asn();
            $Purchaseorders::where('mdr_po_no', $request->pono)->where('mdr_no', $mdrno)->update(['status' => 'ASN Details Update Pending with Vendor']);
        }

        $Purchaseorders1 = new MDR_Asn_items();
        $Purchaseorders1::where('mdr_po_no', $request->pono)->where('mdr_no', $mdrno)->update(['buyer_accepted' => 'Closed']);

        if ($request->awb != "") {
            $awbnameold = $_FILES['awb']['name'];
            $target_path = "upload/";
            $awbname = $mdrno . '_awb_' . date("YmdHis") . $awbnameold;     // result: xxawb.pdf
            $target_path = $target_path . basename($awbname);
            move_uploaded_file($_FILES['awb']['tmp_name'], $target_path);
        } else {
            $awbname = "";
        }

        if ($request->inv != "") {
            $invnameold = $_FILES['inv']['name'];
            $target_path = "upload/";
            $invname = $mdrno . '_inv_' . date("YmdHis") . $invnameold;
            $target_path = $target_path . basename($invname);
            move_uploaded_file($_FILES['inv']['tmp_name'], $target_path);
        } else {
            $invname = "";
        }

        if ($request->coc != "") {
            $cocnameold = $_FILES['coc']['name'];
            $target_path = "upload/";
            $cocname = $mdrno . '_coc_' . date("YmdHis")  . $cocnameold;
            $target_path = $target_path . basename($cocname);
            move_uploaded_file($_FILES['coc']['tmp_name'], $target_path);
        } else {
            $cocname = "";
        }

        if ($request->packing != "") {
            $packingnameold = $_FILES['packing']['name'];
            $target_path = "upload/";
            $packingname = $mdrno . '_packing_' . date("YmdHis") . $packingnameold;
            $target_path = $target_path . basename($packingname);
            move_uploaded_file($_FILES['packing']['tmp_name'], $target_path);
        } else {
            $packingname = "";
        }

        if ($request->other != "") {
            $othernameold = $_FILES['other']['name'];
            $target_path = "upload/";
            $othername = $mdrno . '_other_' . date("YmdHis") . $othernameold;
            $target_path = $target_path . basename($othername);
            move_uploaded_file($_FILES['other']['tmp_name'], $target_path);
        } else {
            $othername = "";
        }

        $cnt = Mdr_Attachments::where('pono', $request->pono)->where('mdrno', $mdrno)->count();
        if ($cnt > 0) {
            Mdr_Attachments::where('pono', $request->pono)->where('mdrno', $mdrno)

                ->update([
                    'invnos'      => $request->invnos,
                    'invdts'      => $request->invdts,
                    'awbno'       => $request->awbno,
                    'awbdt'       => $request->awbdt,
                    'freightname' => $request->freightname,
                    'shipmentdt'  => $request->shipmentdt

                ]);
            if ($request->awb != "") {
                Mdr_Attachments::where('pono', $request->pono)->where('mdrno', $mdrno)

                    ->update(['awb'         => $awbname]);
            }
            if ($request->inv != "") {
                Mdr_Attachments::where('pono', $request->pono)->where('mdrno', $mdrno)

                    ->update(['invoice'         => $invname]);
            }
            if ($request->coc != "") {
                Mdr_Attachments::where('pono', $request->pono)->where('mdrno', $mdrno)

                    ->update(['coc'         => $cocname]);
            }
            if ($request->packing != "") {
                Mdr_Attachments::where('pono', $request->pono)->where('mdrno', $mdrno)

                    ->update(['packing'         => $packingname]);
            }
            if ($request->other != "") {
                Mdr_Attachments::where('pono', $request->pono)->where('mdrno', $mdrno)

                    ->update(['other'         => $othername]);
            }
        } else {
            $Post_details = new Mdr_Attachments();
            $Post_details->pono  = $request->pono;
            $Post_details->mdrno  = $mdrno;
            $Post_details->invnos = $request->invnos;
            $Post_details->invdts  = $request->invdts;
            $Post_details->awbno = $request->awbno;
            $Post_details->awbdt  = $request->awbdt;
            $Post_details->freightname = $request->freightname;
            $Post_details->shipmentdt = $request->shipmentdt;
            $Post_details->created_date  = date('Y-m-d');
            $Post_details->createdby = $vendorid;
            $Post_details->awb = $awbname;
            $Post_details->invoice = $invname;
            $Post_details->coc = $cocname;
            $Post_details->packing = $packingname;
            $Post_details->other = $othername;
            $Post_details->save();
        }



        return redirect('buyer/viewmdr_asn?pono=' . $request->pono . '&mdrno=' . $mdrno);
    }
    public function downloadASNData(Request $request)
    {
        $pono = $request->get('pono');
        $mdrno = $request->get('mdrnos');

        $data = DB::table('mdr_asn_items')
            ->where('mdr_po_no', $pono)
            ->where('mdr_no', $mdrno)
            //  ->where('buyer_accepted','=', 'In Progress')
            ->orderBy('id', 'asc')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Headers
        $headers = ['Id', 'PoNo', 'MdrNo', 'MaterialCode', 'MaterialDescription', 'SchdQty', 'VendorProposedQty', 'VendorProposedDate', 'BuyerProposedQty', 'BuyerProposedDate', 'PoItem', 'SchdLineNo', 'Status(Confirmed,In Progress)', 'SupplierCode', 'SupplierName', 'SupplierEmail', 'BuyerCode', 'BuyerName', 'BuyerEmail'];
        $sheet->fromArray($headers, NULL, 'A1');

        // Style header background (A1:H1)
        $sheet->getStyle('A1:S1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFFFFF00');

        // Data
        $rowIndex = 2;
        foreach ($data as $row) {
            $id = $row->id;
            $vendorcode = DB::table('mdr_asn')->where('id', $id)->first()->vendor_id;
            $buyercode = DB::table('mdr_asn')->where('id', $id)->first()->buyerCode;
            $vendorname = DB::table('vendor_users')->where('vendor_id', $vendorcode)->first()->username;
            $vendoremail = DB::table('vendor_users')->where('vendor_id', $vendorcode)->first()->email;
            $buyerid = DB::table('buyer_purchasegroup')->where('groupName', $buyercode)->first()->buyerid;
            $buyername = DB::table('buyer_users')->where('id', $buyerid)->first()->username;
            $buyeremail = DB::table('buyer_users')->where('id', $buyerid)->first()->email;


            if ($row->vendor_proposed_date == "") {
                $vendorDate = "";
            } else {
                $date1 = new DateTime($row->vendor_proposed_date);
                $vendorDate = $date1->format('d-m-Y');
            }
            if ($row->buyer_proposed_date == "") {
                $buyerDate = "";
            } else {
                $date2 = new DateTime($row->buyer_proposed_date);
                $buyerDate = $date2->format('d-m-Y');
            }



            if ($buyerDate == "30-11--0001") {
                $buyerDate = "";
            }
            $sheet->fromArray([
                $row->id,
                $row->mdr_po_no,
                $row->mdr_no,

                $row->material,
                $row->material_desc,
                $row->schd_qty,
                $row->vendor_proposed_qty,
                $vendorDate,
                $row->buyer_proposed_qty,
                $buyerDate,
                $row->po_items,
                $row->sch_line_no,
                $row->buyer_accepted,
                $vendorcode,
                $vendorname,
                $vendoremail,
                $buyercode,
                $buyername,
                $buyeremail
            ], NULL, 'A' . $rowIndex);
            $rowIndex++;
        }

        // Apply blue fill to columns D to G for all rows
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('I2:J' . $lastRow)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFADD8E6');
        foreach (['I', 'J', 'M'] as $col) {
            $sheet->getColumnDimension($col)->setWidth(25);
        }

        $sheet->getStyle('M2:M' . $lastRow)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF98FB98');

        // Output
        date_default_timezone_set('Asia/Kolkata');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $datetime = date('Y-m-d H:i:s'); // YearMonthDay_HourMinute
        header('Content-Disposition: attachment; filename="' . $pono . '_buyer_asn_download_' . $datetime . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
    public function uploadASNData(Request $request)
    {
        $file = $request->file('excel_file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        $insertedCount = 0;
        $today = date('Y-m-d');

        foreach (array_slice($rows, 1) as $row) {
            if (empty(array_filter($row))) {
                continue; // skip empty rows
            }

            $id = $row[0];
            $schdqty = $row[5];
            $status  = trim($row[12]);

            // ---- Buyer values ----
            $bqty = ($row[8] == "" || $row[8] == "0")
                ? ($status == "In Progress" ? 0 : $row[6]) // if Confirmed, fall back to vendor qty
                : $row[8];

            // ---- Buyer date ----
            $bdate = $this->parseExcelDate(
                $row[9] == "" ? $row[7] : $row[9]
            );

            // ---- Validation ----
            if (!$bdate || strtotime($bdate) <= strtotime($today) || $bqty > $schdqty) {
                $this->helper->one_time_message('error', "File Upload Failed, Qty or Date wrong (Row ID: $id)");
                continue;
            }

            // ---- In Progress flow ----
            if ($status == "In Progress") {
                $success = MDR_Asn_items::where('id', $id)->update([
                    'buyer_proposed_qty' => $bqty,
                    'buyer_proposed_date' => $bdate
                ]);

                if ($success) {
                    $check = DB::table('vendor_asn_history')
                        ->where('mdr_key_id', $id)
                        ->where('user', 'Buyer.png')
                        ->count();

                    if ($check > 0) {
                        // update last Buyer record (status 0)
                        $maxId = DB::table('vendor_asn_history')
                            ->where('mdr_key_id', $id)
                            ->where('user', 'Buyer.png')
                            ->where('status', '0')
                            ->max('id');

                        Vendor_asn_history::where('id', $maxId)->update([
                            'buyer_mdr_qty' => $bqty,
                            'dates' => $bdate
                        ]);
                    } else {
                        // create new Buyer history record
                        $this->createBuyerHistory($row, $id, $bqty, $bdate, 0, 'updated by buyer');
                    }

                    $insertedCount++;
                    $this->helper->one_time_message('success', "Uploaded Successfully (In Progress, Row ID: $id)");
                }
            }

            // ---- Confirmed flow ----
            else {
                $success = MDR_Asn_items::where('id', $id)->update([
                    'buyer_proposed_qty' => $bqty,
                    'buyer_proposed_date' => $bdate,
                    'confirm_date' => $bdate,
                    'buyer_accepted' => 'Confirmed'
                ]);

                if ($success) {
                    $check = DB::table('vendor_asn_history')
                        ->where('mdr_key_id', $id)
                        ->where('user', 'Buyer.png')
                        ->count();

                    if ($check > 0) {
                        $maxId = DB::table('vendor_asn_history')
                            ->where('mdr_key_id', $id)
                            ->where('user', 'Buyer.png')
                            ->where('status', '0')
                            ->max('id');

                        Vendor_asn_history::where('id', $maxId)->update([
                            'buyer_mdr_qty' => $bqty,
                            'dates' => $bdate
                        ]);
                    } else {
                        // create Buyer initial record
                        $this->createBuyerHistory($row, $id, $bqty, $bdate, 0, 'updated by buyer');

                        // fetch last Supplier qty/date
                        $lastVendor = DB::table('vendor_asn_history')
                            ->where('mdr_key_id', $id)
                            ->orderBy('id', 'desc')
                            ->first();

                        $vqtyy = $lastVendor ? $lastVendor->vendor_proposed_qty : 0;
                        $vdt   = $lastVendor ? $lastVendor->dates : null;

                        // create Buyer confirmed record
                        $Vendor1 = new Vendor_asn_history();
                        $Vendor1->mdr_key_id = $id;
                        $Vendor1->mdr_no = $row[2];
                        $Vendor1->pono = $row[1];
                        $Vendor1->asnno = '';
                        $Vendor1->schd_qty = $row[5];
                        $Vendor1->buyer_mdr_qty = $bqty;
                        $Vendor1->vendor_proposed_qty = $vqtyy;
                        $Vendor1->dates = $vdt;
                        $Vendor1->message = 'Confirmed';
                        $Vendor1->user = 'Buyer.png';
                        $Vendor1->status = '1';
                        $Vendor1->save();
                    }

                    $insertedCount++;
                    $this->helper->one_time_message('success', "Uploaded Successfully (Confirmed, Row ID: $id)");
                }
            }
        }

        echo  $vendor_proposed_qtynew = DB::table('mdr_asn_items')->where('id', $id)->first()->vendor_proposed_qty;
        echo  $vendor_proposed_datenew = DB::table('mdr_asn_items')->where('id', $id)->first()->vendor_proposed_date;
        echo  $buyer_proposed_qtynew = DB::table('mdr_asn_items')->where('id', $id)->first()->buyer_proposed_qty;
        echo  $buyer_proposed_datenew = DB::table('mdr_asn_items')->where('id', $id)->first()->buyer_proposed_date;
        echo $buyer_status = DB::table('mdr_asn_items')->where('id', $id)->first()->buyer_accepted;
        if ($buyer_status == "Confirmed" && $vendor_proposed_qtynew == $buyer_proposed_qtynew && $vendor_proposed_datenew == $buyer_proposed_datenew) {
            MDR_Asn_items::where('id', $id)->update([
                'confirm_date' => $buyer_proposed_datenew
            ]);
            $Vendor1 = new Vendor_asn_history();
            $Vendor1->mdr_key_id = $id;
            $Vendor1->mdr_no = $row[2];
            $Vendor1->pono = $row[1];
            $Vendor1->asnno = '';
            $Vendor1->schd_qty = $row[5];
            $Vendor1->buyer_mdr_qty = $buyer_proposed_qtynew;
            $Vendor1->vendor_proposed_qty = $vendor_proposed_qtynew;
            $Vendor1->dates = $buyer_proposed_datenew;
            $Vendor1->message = 'Confirmed';
            $Vendor1->user = 'Buyer.png';
            $Vendor1->status = '1';
            $Vendor1->save();
        }


        return back()->with('success', "$insertedCount records inserted successfully.");
    }

    /**
     * Parse Excel or string date into Y-m-d
     */
    private function parseExcelDate($value)
    {
        if (!$value) return null;

        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format('Y-m-d');
        }

        $phpDate = DateTime::createFromFormat('d-m-Y', $value)
            ?: DateTime::createFromFormat('m/d/Y', $value);

        return $phpDate ? $phpDate->format('Y-m-d') : null;
    }

    /**
     * Insert Buyer history row
     */
    private function createBuyerHistory($row, $id, $bqty, $bdate, $status = 0, $message = '')
    {
        $Vendor = new Vendor_asn_history();
        $Vendor->mdr_key_id = $id;
        $Vendor->mdr_no = $row[2];
        $Vendor->pono = $row[1];
        $Vendor->asnno = '';
        $Vendor->schd_qty = $row[5];
        $Vendor->buyer_mdr_qty = $bqty;
        $Vendor->vendor_proposed_qty = 0;
        $Vendor->status = $status;
        $Vendor->dates = $bdate;
        $Vendor->message = $message;
        $Vendor->user = "Buyer.png";
        $Vendor->save();
    }
}
