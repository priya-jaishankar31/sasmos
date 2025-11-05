<?php

namespace App\Http\Controllers\Vendor;
require 'vendor/autoload.php'; // Load PHPSpreadsheet
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;
use App\Models\Vendor;
use App\Models\RoleAdmin;
use App\Models\PermissionRole;
use App\Models\Mdr_Attachments;
use App\Models\Vendor_asn_history;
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
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VendorAsnExport;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\IOFactory;
use DateTime;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Shared\Date;







class Asn1Controller extends Controller
{
    protected $helper;
    
    public function __construct()
    {
        $this->helper = new Common;
    }


    public function asn_order()
    {
         $vendoridauthid=Auth::guard('vendor')->id();
         $vendorid = DB::table( 'vendor_users' )->where( 'id', $vendoridauthid )->first()->vendor_id;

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
            ->where('vendor_id', $vendorid)->where('asn_no', '!=','')
            ->groupBy('asn_no')
            ->orderBy('id', 'desc')
            ->get();
        //dd($recordlist);
        $i=1;
        return view('vendor.asn_order', compact('i','recordlist','mdrplant','mdr_buyer_name','asnno'));
    }
    public function asn_order_filter()
    {
        $vendoridauthid=Auth::guard('vendor')->id();
        $vendorid = DB::table( 'vendor_users' )->where( 'id', $vendoridauthid )->first()->vendor_id;
        $mdrbuyernamek="";


        $recordlistnew = DB::table('mdr_asn')
            ->where('vendor_id', $vendorid)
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

        $query =  DB::table('mdr_asn')
            ->where('vendor_id', $vendorid);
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


        //dd($recordlist);
        $i=1;
        return view('vendor.asn_order_filter', compact('i','recordlist','recordlistnew',
            'mdrplant','mdrbuyernamek','mdrno','mdrstatus','asnno','asnstatus','mdrdateRange','shipmentdateRange','asnconfirmdateRange'));
    }
    public function mdrasndownload(Request $request)
    {
        $pono = $request->query('pono');


        // Use the values to generate file
        // Example:
        return Excel::download(new VendorAsnExport($pono), 'asn.xlsx');
    }
    public function mdracknowledgepo( Request $request ) {
        $pono=  $_REQUEST[ 'pono' ];
        $Mdrasn= new MDR_Asn();
        $Mdrasn::where( 'mdr_po_no', $pono )->update( [ 'po_acknowledge_date' => date('Y-m-d')] );

        return "ok";
    }
    public function mdrnotifytobuyer( Request $request ) {
        $pono=  $_REQUEST[ 'pono' ];
        $Mdrasn= new MDR_Asn();
        $Mdrasn::where( 'mdr_po_no', $pono )->update( [ 'notifytobuyer' => '1'] );

        return "ok";
    }
    public function viewmdr_asn(Request $request )
    {
        $mdrno =trim( $_REQUEST['mdrno']);
        //$asnno =trim( $_REQUEST['asnno']);
        $pono =trim( $_REQUEST['pono']);
        $po_acknowledge_date = DB::table( 'mdr_asn' )->where( 'mdr_po_no', $pono )->where( 'mdr_no', $mdrno )->first()->po_acknowledge_date;
        $pocheck = DB::table( 'mdr_asn_items' )->where( 'mdr_po_no', $pono )->where( 'mdr_no', $mdrno )->where( 'buyer_accepted','In Progress')->count();
        $po_notifytobuyer = DB::table( 'mdr_asn' )->where( 'mdr_po_no', $pono )->where( 'mdr_no', $mdrno )->first()->notifytobuyer;
        $vendorid=session()->get( 'vendor_id' );$i=1;
        $recordlist = MDR_Asn_items::where( 'mdr_po_no', $pono )->where( 'mdr_no', $mdrno ) ->groupBy( 'material')->orderBy('id', 'asc')->get();
       // dd($recordlist);

        $cnt = Mdr_Attachments::where( 'pono', $pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->count();
                    if($cnt>0)
                    {
         $invnos = DB::table( 'mdr_attach' )->where( 'pono', $request->pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->first()->invnos;
                $invdts = DB::table( 'mdr_attach' )->where( 'pono', $request->pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->first()->invdts;
                $awbno = DB::table( 'mdr_attach' )->where( 'pono', $request->pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->first()->awbno;
                $awbdt = DB::table( 'mdr_attach' )->where( 'pono', $request->pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->first()->awbdt;
                $freightname =DB::table( 'mdr_attach' )->where( 'pono', $request->pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->first()->freightname;
                $shipmentdt = DB::table( 'mdr_attach' )->where( 'pono', $request->pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->first()->shipmentdt;
                $awb = DB::table( 'mdr_attach' )->where( 'pono', $request->pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->first()->awb;
                $inv = DB::table( 'mdr_attach' )->where( 'pono', $request->pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->first()->invoice;
                $coc = DB::table( 'mdr_attach' )->where( 'pono', $request->pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->first()->coc;
                $packing = DB::table( 'mdr_attach' )->where( 'pono', $request->pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->first()->packing;
                $other = DB::table( 'mdr_attach' )->where( 'pono', $request->pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->first()->other;
                    }else{$invnos ="";$invdts ="";$awbno ="";$awbdt ="";$freightname ="";$shipmentdt = "";$awb = "";$inv = ""; $coc = "";$packing = "";$other = "";}
        return view('vendor.viewmdr_asn', compact('pocheck','mdrno','po_notifytobuyer','po_acknowledge_date','pono','recordlist','i','invnos','invdts','awbno','awbdt','freightname','shipmentdt','awb','inv','coc','packing','other'));
    }

    public function saveSingleRow(Request $request)
    {
        $mdrItem = DB::table('mdr_asn_items')->where('id', $request->id)->first();

        if (!$mdrItem) {
            return response()->json(['message' => 'Item not found'], 404);
        }
        if ($request->qty =="0"  || $request->qty =="") {
            return response()->json([
                'message' => 'Item Qty Must Be Valid',
            ], 400);
        }
        if ($request->qty > $mdrItem->schd_qty ) {
            return response()->json([
                'message' => 'Item Qty Must Be Lessthan or Equal Schd Qty',
            ], 400);
        }
        if ( $request->date<=date('Y-m-d')) {
            return response()->json([
                'message' => 'Proposed Date Must Be Greaterthan Current Date',
            ], 400);
        }
        if ($request->message =="") {
            return response()->json([
                'message' => 'Please fill the message',
            ], 400);
        }
        $mdr_no = DB::table( 'mdr_asn_items' )->where( 'id',$request->id)->first()->mdr_no;
        $pono = DB::table( 'mdr_asn_items' )->where( 'id',$request->id)->first()->mdr_po_no;
        $asnno = DB::table( 'mdr_asn_items' )->where( 'id', $request->id )->first()->asn_no;
        $schd_qty = DB::table( 'mdr_asn_items' )->where( 'id', $request->id )->first()->schd_qty;
        $buyer_mdr_qty = DB::table( 'mdr_asn_items' )->where( 'id', $request->id )->first()->buyer_mdr_qty;
        if($request->message!=""){$x=$request->message;}else{ $x="";}
        $cnt = Vendor_asn_history::where( 'mdr_key_id',$request->id)->count();
        if($cnt==0){ $schdd_qty= $schd_qty;}else{ $schdd_qty='0';}


            $Vendor = new Vendor_asn_history();
            $Vendor->mdr_key_id =$request->id;
            $Vendor->mdr_no = $mdr_no;
            $Vendor->pono = $pono;
            $Vendor->asnno = $asnno;
            $Vendor->schd_qty = $schdd_qty;
            $Vendor->buyer_mdr_qty = $buyer_mdr_qty;
            $Vendor->vendor_proposed_qty = $request->qty;
            $Vendor->dates = $request->date;
            $Vendor->message = $x;
            $Vendor->user = "Supplier.png";
            $Vendor->save();

        DB::table('mdr_asn_items')->where('id', $request->id)->update([
            'vendor_proposed_qty' => $request->qty,
            'vendor_proposed_date' => $request->date
        ]);
        $cntx = MDR_Asn::where( 'mdr_po_no',$pono)->where( 'po_acknowledge_date','=','NULL')->count();
        if($cntx==0) {
            DB::table('mdr_asn')->where('mdr_po_no', $pono)->update([
                'po_acknowledge_date' =>  $request->date
            ]);
            DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->update([
                'po_acknowledge_date' =>  $request->date
            ]);
        }

        return response()->json(['message' => 'Saved'], 200);
    }
    public function saveVendorData(Request $request)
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

            if ($item['qty'] > $mdrItem->schd_qty ) {
                return response()->json([
                    'message' => 'Item Qty Must Be Lessthan or Equal Schd Qty',
                ], 400);
            }
            if ( $item['date']<=date('Y-m-d')) {
                return response()->json([
                    'message' => 'Proposed Date Must Be Greaterthan Current Date',
                ], 400);
            }

            if ( $item['message'] =="") {
                return response()->json([
                    'message' => 'Please fill the message',
                ], 400);
            }
            $mdr_no = DB::table( 'mdr_asn_items' )->where( 'id', $item['id'] )->first()->mdr_no;
            $pono = DB::table( 'mdr_asn_items' )->where( 'id', $item['id'] )->first()->mdr_po_no;//exit();
            $asnno = DB::table( 'mdr_asn_items' )->where( 'id', $item['id'] )->first()->asn_no;
            $buyer_mdr_qty = DB::table( 'mdr_asn_items' )->where( 'id',$item['id'] )->first()->buyer_mdr_qty;
            //auto acknowledge
            $cntx = MDR_Asn::where( 'mdr_po_no',$pono)->where( 'po_acknowledge_date','=','')->count();
            if($cntx==0) {
                DB::table('mdr_asn')->where('mdr_po_no', $pono)->update([
                    'po_acknowledge_date' => date('Y-m-d')
                ]);
            }

            $cnt = DB::table( 'vendor_asn_history' )->where( 'mdr_key_id', $item['id'] )->where( 'mdr_no',  $mdr_no)
                ->where( 'pono', $pono )->where( 'asnno',  $asnno)->where( 'vendor_proposed_qty', $item['qty'] )
                ->where( 'dates',  $item['date'] )->where( 'message', $item['message'])->count();
            if($cnt==0) {
                if( $item['message']!=""){$x=$item['message'];}else{ $x="";}
                $schd_qty = DB::table( 'mdr_asn_items' )->where( 'id', $item['id'] )->first()->schd_qty;
                $cnt = Vendor_asn_history::where( 'mdr_key_id',$item['id'] )->count();
                if($cnt==0){ $schdd_qty= $schd_qty;}else{ $schdd_qty='0';}

                $Vendor = new Vendor_asn_history();
                $Vendor->mdr_key_id = $item['id'];
                $Vendor->mdr_no = $mdr_no;
                $Vendor->pono = $pono;
                $Vendor->asnno = $asnno;
                $Vendor->schd_qty = $schdd_qty;
                $Vendor->buyer_mdr_qty = $buyer_mdr_qty;
                $Vendor->vendor_proposed_qty = $item['qty'];
                $Vendor->dates = $item['date'];
                $Vendor->message = $x;
                $Vendor->user = "Supplier.png";
                $Vendor->save();
            }
            // Proceed with update
            DB::table('mdr_asn_items')
                ->where('id', $item['id'])
                ->update([
                    'vendor_proposed_qty' => $item['qty'],
                    'vendor_proposed_date' => $item['date']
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
            'message' => 'Vendor data saved successfully'
        ]);
    }

    public function getvendorasnhistorybyid(Request $request)
    {
        $val= $_REQUEST['val'];$mdrno= $_REQUEST['mdrno'];

        $clist = DB::table('vendor_asn_history')->where('mdr_key_id', '=', $val)->where('mdr_no', '=', $mdrno)->orderBy('id', 'asc')->get();
        $mdr_no = DB::table( 'mdr_asn_items' )->where( 'id', $val )->where('mdr_no', '=', $mdrno)->first()->mdr_no;
        $pono = DB::table( 'mdr_asn_items' )->where( 'id', $val )->where('mdr_no', '=', $mdrno)->first()->mdr_po_no;//exit();
        $asnno = DB::table( 'mdr_asn_items' )->where( 'id', $val )->where('mdr_no', '=', $mdrno)->first()->asn_no;

        $i=1;
        $output = "";
        $output .= ' <table class="table"><tr colspan="5"><td ><strong><h4><font color="blue" >Vendor History (Mdr No :'.$mdr_no.'   Po No : '.$pono.'    Asn No : '.$asnno.')</font></h4></strong></td><td><img src="../assets/close.png" onclick="allasnhistoryclose();" width="30" height="30" /></td></tr></table>';
        $output .= '<table class="table">';
        $output .= ' <thead class="thead-dark"><tr><th scope="col">#</th><th scope="col">User</th><th scope="col">Mdr No</th><th scope="col">Po No</th><th scope="col">Asn No</th><th scope="col">Schd Qty</th><th scope="col">Buyer Mdr Qty</th><th scope="col">Vendor Proposed Qty</th><th scope="col">Proposed Date</th><th scope="col">Message</th><th scope="col">Status</th><th scope="col">CreatedAt</th></tr></thead>';
        $output .= ' <tbody>';
        foreach ($clist as $list) { $created_at = \Carbon\Carbon::parse(substr($list->created_at, 0, 10))->format('d-M-Y');
            $dates = \Carbon\Carbon::parse($list->dates)->format('d-M-Y');
            if($list->status=="1"){$status="Closed";}else{$status="Open";}
            $output .= '<tr><th>'.$i++.'</th><td><img src="../assets/'.$list->user.'" style="width: 50px;height: 50px;"/> </td><td>' . $list->mdr_no . '</td><td>' . $list->pono. '</td><td>' . $list->asnno. '</td><td>' . $list->schd_qty .'</td><td>' . $list->buyer_mdr_qty .'</td><td >' . $list->vendor_proposed_qty .'</td><td>' . $dates. '</td><td >' . $list->message .'</td><td >' . $status .'</td><td >' .$created_at .'</td></tr>';
        }

        $output .= ' <tbody></table>';
        return $output;
    }
    public function getvendorasnhistory(Request $request)
    {
        $val= $_REQUEST['val'];$mdrno= $_REQUEST['mdrno'];

        $clist = DB::table('vendor_asn_history')->where('pono', '=', $val)->where('mdr_no', '=', $mdrno)->orderBy('mdr_key_id', 'asc')->get();
        $mdr_no = DB::table( 'mdr_asn_items' )->where( 'mdr_po_no', $val )->where('mdr_no', '=', $mdrno)->first()->mdr_no;
        $pono = DB::table( 'mdr_asn_items' )->where( 'mdr_po_no', $val )->where('mdr_no', '=', $mdrno)->first()->mdr_po_no;//exit();
        $asnno = DB::table( 'mdr_asn_items' )->where( 'mdr_po_no', $val )->where('mdr_no', '=', $mdrno)->first()->asn_no;
        $i=1;
        $output = "";
        $output .= ' <table class="table"><tr colspan="5"><td ><strong><h4><font color="blue" >Vendor History (Mdr No :'.$mdr_no.'   Po No : '.$pono.'    Asn No : '.$asnno.')</font></h4></strong></td><td><img src="../assets/close.png" onclick="allasnhistoryclose();" width="30" height="30" /></td></tr></table>';
        $output .= '<table class="table">';
        $output .= ' <thead class="thead-dark"><tr><th scope="col">#</th><th scope="col">User</th><th scope="col">Mdr No</th><th scope="col">Po No</th><th scope="col">Asn No</th><th scope="col">Schd Qty</th><th scope="col">Buyer Mdr Qty</th><th scope="col">Vendor Proposed Qty</th><th scope="col">Proposed Date</th><th scope="col">Message</th><th scope="col">Status</th><th scope="col">CreatedAt</th></tr></thead>';
        $output .= ' <tbody>';
        foreach ($clist as $list) {$created_at = \Carbon\Carbon::parse(substr($list->created_at, 0, 10))->format('d-M-Y');
            $dates = \Carbon\Carbon::parse($list->dates)->format('d-M-Y');
            if($list->status=="1"){$status="Closed";}else{$status="Open";}
            $output .= '<tr><th>'.$i++.'</th><td><img src="../assets/'.$list->user.'" style="width: 50px;height: 50px;"/> </td><td>' . $list->mdr_no . '</td><td>' . $list->pono. '</td><td>' . $list->asnno. '</td><td>' . $list->schd_qty .'</td><td>' . $list->buyer_mdr_qty .'</td><td >' . $list->vendor_proposed_qty .'</td><td>' . $dates. '</td><td >' . $list->message .'</td><td >' . $status .'</td><td >' . $created_at .'</td></tr>';
        }

        $output .= ' <tbody></table>';
        return $output;
    }
    public function postattach(Request $request)
    {
       echo $mdrno=$request->mdrno;
          $vendoridauthid=Auth::guard('vendor')->id();
          $vendorid = DB::table( 'vendor_users' )->where( 'id', $vendoridauthid )->first()->vendor_id;
        $mdrno=$request->mdrno;
        $pocurrentstatus= DB::table( 'mdr_asn' )->where('mdr_po_no', '=', $request->pono )->where( 'mdr_no', $mdrno )->first()->status;
        if($pocurrentstatus=='MDR Confirmed By Buyer As ASN')
        {
            $Purchaseorders = new MDR_Asn();
            $Purchaseorders::where('mdr_po_no',$request->pono)->where( 'mdr_no', $mdrno )->update(['status' =>'ASN Details Update Pending with Vendor']);


        }

        $Purchaseorders1 = new MDR_Asn_items();
        $Purchaseorders1::where('mdr_po_no',$request->pono)->where( 'mdr_no', $mdrno )->update(['buyer_accepted' =>'Closed']);
           if($request->awb!="") {
                $awbname = $_FILES['awb']['name'];
                $target_path = "upload/";
                $target_path = $target_path . basename($_FILES['awb']['name']);
                move_uploaded_file($_FILES['awb']['tmp_name'], $target_path);
              }else{ $awbname = "";}

               if($request->inv!="") {
                $invname = $_FILES['inv']['name'];
                $target_path = "upload/";
                $target_path = $target_path . basename($_FILES['inv']['name']);
                move_uploaded_file($_FILES['inv']['tmp_name'], $target_path);
              }else{ $invname = "";}

               if($request->coc!="") {
                $cocname = $_FILES['coc']['name'];
                $target_path = "upload/";
                $target_path = $target_path . basename($_FILES['coc']['name']);
                move_uploaded_file($_FILES['coc']['tmp_name'], $target_path);
              }else{ $cocname = "";}

               if($request->packing!="") {
                $packingname = $_FILES['packing']['name'];
                $target_path = "upload/";
                $target_path = $target_path . basename($_FILES['packing']['name']);
                move_uploaded_file($_FILES['packing']['tmp_name'], $target_path);
              }else{ $packingname = "";}

               if($request->other!="") {
                $othername = $_FILES['other']['name'];
                $target_path = "upload/";
                $target_path = $target_path . basename($_FILES['other']['name']);
                move_uploaded_file($_FILES['other']['tmp_name'], $target_path);
              }else{ $othername = "";}

           $cnt = Mdr_Attachments::where( 'pono', $request->pono )->where( 'mdrno', $mdrno )->where( 'createdby', $vendorid )->count();
                    if($cnt>0)
                    {
                          Mdr_Attachments::where('pono', $request->pono)
                          ->where('createdby', $vendorid)
                          ->update([
        'invnos'      => $request->invnos,
        'invdts'      => $request->invdts,
        'awbno'       => $request->awbno,
        'awbdt'       => $request->awbdt,
        'freightname' => $request->freightname,
        'shipmentdt'  => $request->shipmentdt
       
    ]);
         if($request->awb!="") {
         Mdr_Attachments::where('pono', $request->pono)->where( 'mdrno', $mdrno )
                          ->where('createdby', $vendorid)
                          ->update([ 'awb'         => $awbname ]);
             }
              if($request->inv!="") {
         Mdr_Attachments::where('pono', $request->pono)->where( 'mdrno', $mdrno )
                          ->where('createdby', $vendorid)
                          ->update([ 'invoice'         => $invname ]);
             }
              if($request->coc!="") {
         Mdr_Attachments::where('pono', $request->pono)->where( 'mdrno', $mdrno )
                          ->where('createdby', $vendorid)
                          ->update([ 'coc'         => $cocname ]);
             }
              if($request->packing!="") {
         Mdr_Attachments::where('pono', $request->pono)->where( 'mdrno', $mdrno )
                          ->where('createdby', $vendorid)
                          ->update([ 'packing'         => $packingname ]);
             }
              if($request->other!="") {
         Mdr_Attachments::where('pono', $request->pono)->where( 'mdrno', $mdrno )
                          ->where('createdby', $vendorid)
                          ->update([ 'other'         => $othername ]);
             }



                    }else{
                $Post_details = new Mdr_Attachments();
                $Post_details->pono  = $request->pono;
                        $Post_details->mdrno  = $mdrno;
                $Post_details->invnos = $request->invnos;
                $Post_details->invdts  = $request->invdts;
                $Post_details->awbno = $request->awbno;
                $Post_details->awbdt  = $request->awbdt;
                $Post_details->freightname = $request->freightname;
                $Post_details->shipmentdt = $request->shipmentdt;
                $Post_details->created_date  =date('Y-m-d');
                $Post_details->createdby =$vendorid;
                $Post_details->awb =$awbname;
                $Post_details->invoice =$invname;
                $Post_details->coc =$cocname;
                $Post_details->packing =$packingname;
                $Post_details->other =$othername;
                $Post_details->save();
                    }

            
         
         return redirect('vendor/viewmdr_asn?pono='.$request->pono.'&mdrno='.$mdrno);
            
    }

//    public function poasndetails( Request $request ) {
//        $pono=  $_REQUEST[ 'pono' ];
//        $mdrno=  $_REQUEST[ 'mdrno' ];$materialcode=  $_REQUEST[ 'materialcode' ];
//        $clist = DB::table('mdr_asn_items')->where( 'mdr_po_no', $pono )->where( 'mdr_no', $mdrno )->where( 'material', $materialcode )->orderBy('id', 'asc')->get();
//        $i=1;   $j=1;
//        $output = "";$tomorrow = date('Y-m-d', strtotime('+1 day'));
//        $output .= ' <table id="example" class="table table-striped table-bordered vendor-view-tabel-inside" cellspacing="0" width="100%">
//        <thead>
//          <tr>
//
//
//
//            <th >MDR&nbsp;Number</th>
//
//            <th>Vendor&nbsp;Proposed&nbsp;Qty</th>
//            <th>Vendor&nbsp;Proposed&nbsp;Date</th>
//            <th >Purchase&nbsp;Doc.&nbsp;Item</th>
//            <th >Schd&nbsp;Line</th>
//            <th >Material && Material&nbsp;Desc</th>
//
//            <th >UOM</th>
//
//            <th >Weekly&nbsp;Consolidated&nbsp;Date</th>
//            <th>Schd&nbsp;Qty</th>
//            <th>Delivered&nbsp;Qty</th>
//            <th>Buyer&nbsp;MDR&nbsp;Qty</th>
//            <th>Vendor&nbsp;Asn&nbsp;Qty</th>
//            <th>Buyer&nbsp;Accepted</th>
//            <th>Total&nbsp;Schd&nbsp;Qty</th>
//
//            <th>Buyer&nbsp;Proposed&nbsp;Qty</th>
//            <th>Buyer&nbsp;Proposed&nbsp;Date</th>
//            <th>Confirm&nbsp;Date</th>
//
//          </tr>
//        </thead>
//        <tbody>';
//        foreach ($clist as $list) {
//            if( $list->weekly_consolidated_date=="" || $list->weekly_consolidated_date=="0000-00-00"){$weekly_consolidated_date ="";}else{
//            $weekly_consolidated_date = \Carbon\Carbon::parse($list->weekly_consolidated_date)->format('d-M-Y');}
//            if( $list->buyer_proposed_date=="" || $list->buyer_proposed_date=="0000-00-00"){ $buyer_proposed_date ="";}else{
//                $buyer_proposed_date = \Carbon\Carbon::parse($list->buyer_proposed_date)->format('d-M-Y');}
//            if( $list->confirm_date=="" || $list->confirm_date=="0000-00-00"){$confirm_date ="0000-00-00";}else{
//                $confirm_date = \Carbon\Carbon::parse($list->confirm_date)->format('d-M-Y');}
//
//            $historyid=$list->id;
//            $confirm_date = DB::table( 'mdr_asn_items' )->where( 'id', $historyid )->first()->confirm_date;
//            if($confirm_date=="0000-00-00") {
//                $output .= '<tr data-id="' . $list->id . '">';
//
//                $output .= '<td style="color:blue;"> ' . $list->mdr_no . '</td>';
//
//                $output .= '<td colspan="2"><input type="text" class="vendor-qty" value="' . $list->vendor_proposed_qty . '" style="width: 80px;" />&nbsp;';
//                $output .= '<input type="hidden" class="vendor-id" value="' . $list->id . '" />
//<input type="date" class="vendor-date" value="' . $list->vendor_proposed_date . '" min="' . $tomorrow . '" style="width: 140px;" />
//<br><br>
//<textarea required class="form-control vendor-message" rows="3" placeholder="Type your message..."></textarea>
//<br>
//<button type="button" class="btn btn-sm btn-success save-row">Save</button>
//&nbsp;
//<button type="button" value="' . $list->id . '" onclick="showhistory(this.value)" class="btn btn-primary">Show History</button>';
//                $output .= '<td>' . $list->purchase_doc_item . '</td>';
//                $output .= '<td> ' . $list->po_items  . '</td>';
//                $output .= '<td> ' . $list->material . '--'. $list->material_desc . '</td>';
//
//                $output .= '<td>' . $list->uom . '</td>';
//
//                $output .= '<td>' . $weekly_consolidated_date . '</td>';
//                $output .= '<td>' . $list->schd_qty . '</td>';
//                $output .= '<td>' . $list->delivered_qty . '</td>';
//                $output .= '<td>' . $list->buyer_mdr_qty . '</td>';
//                $output .= '<td>' . $list->vendor_proposed_qty . '</td>';
//                $output .= '<td>' . $list->buyer_accepted . '</td>';
//                $output .= '<td>' . $list->schd_qty . '</td>';
//
//
//
//
//                $output .= '<td>' . $list->buyer_proposed_qty . '</td>';
//                $output .= '<td>' . $buyer_proposed_date . '</td>';
//                $output .= '<td>' . $confirm_date . '</td></tr>';
//
//            }else{
//                $output .= '<tr data-id="' . $list->id . '">';
//
//                $output .= '<td style="color:blue;"> ' . $list->mdr_no . '</td>';
//
//                $output .= '<td><input type="text" readonly value="' . $list->vendor_proposed_qty . '" style="width: 80px;" /></td>';
//                $output .= '<td><input type="date" readonly value="' . $list->vendor_proposed_date . '"  style="width: 140px;" />  <button type="button" value="' . $list->id . '" onclick="showhistory(this.value)" class="btn btn-primary" >Show History</button></td>';
//                $output .= '<td>' . $list->purchase_doc_item . '</td>';
//                $output .= '<td> ' . $list->po_items  . '</td>';
//                $output .= '<td> ' . $list->material . '--'. $list->material_desc . '</td>';
//                $output .= '<td>' . $list->uom . '</td>';
//
//                $output .= '<td>' . $weekly_consolidated_date . '</td>';
//                $output .= '<td>' . $list->schd_qty . '</td>';
//                $output .= '<td>' . $list->delivered_qty . '</td>';
//                $output .= '<td>' . $list->buyer_mdr_qty . '</td>';
//                $output .= '<td>' . $list->vendor_proposed_qty . '</td>';
//                $output .= '<td>' . $list->buyer_accepted . '</td>';
//                $output .= '<td>' . $list->schd_qty . '</td>';
//
//                $output .= '<td>' . $list->buyer_proposed_qty . '</td>';
//                $output .= '<td>' . $buyer_proposed_date . '</td>';
//                $output .= '<td>' . $confirm_date . '</td></tr>';
//
//            }
//        }
//
//        $output .= '</tbody></table>';
//        return $output;
//    }
public function poasndetails(Request $request)
{
    $pono = $request->input('pono');
    $mdrno = $request->input('mdrno');
    $materialcode = $request->input('materialcode');

    // Fetch records once (no need to repeat queries later)
    $recordlist = DB::table('mdr_asn_items')
        ->where('mdr_po_no', $pono)
        ->where('mdr_no', $mdrno)
        ->where('material', $materialcode)
        ->orderBy('id', 'asc')
        ->get();

    $clist = $recordlist; // same result set, no need to query again

    $output = "";
    $tomorrow = date('Y-m-d', strtotime('+1 day'));

    // LEFT PANEL DETAILS
    $output .= ' <div class="row"> 
  <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">';

    foreach ($recordlist as $list) {
        // fetch ASN status only once
        $asn = DB::table('mdr_asn')
            ->where('mdr_po_no', $list->mdr_po_no)
            ->where('mdr_no', $list->mdr_no)
            ->first();

        $status = $asn ? $asn->status : "";

        // dates formatting
        $po_acknowledge_date = !empty($list->po_acknowledge_date)
            ? \Carbon\Carbon::parse($list->po_acknowledge_date)->format('d-M-Y')
            : "";

        $vendor_proposed_date = !empty($list->vendor_proposed_date)
            ? \Carbon\Carbon::parse($list->vendor_proposed_date)->format('d-M-Y')
            : "";

        $output .= ' <div style="max-height:200px; overflow-y:auto;">
    <table class="table">
      <tr><th>PO Number</th><td style="color:blue;">' . $list->mdr_po_no . '</td></tr>
      <tr><th>MDR Number</th><td style="color:blue;">' . $list->mdr_no . '</td></tr>
      <tr><th>Status</th><td>' . $status . '</td></tr>
      <tr><th>Material</th><td>' . $list->material . '</td></tr>
      <tr><th>Material Desc</th><td>' . $list->material_desc . '</td></tr>
      <tr><th>UOM</th><td>' . $list->uom . '</td></tr>
      <tr><th>Schd Qty</th><td>' . $list->schd_qty . '</td></tr>
      <tr><th>Delivered Qty</th><td>' . $list->delivered_qty . '</td></tr>
      <tr><th>Buyer MDR Qty</th><td>' . $list->buyer_mdr_qty . '</td></tr>
      <tr><th>Vendor Asn Qty</th><td>' . $list->vendor_asn_qty . '</td></tr>
      <tr><th>Vendor Proposed Qty</th><td>' . $list->vendor_proposed_qty . '</td></tr>
      <tr><th>Vendor Proposed Date</th><td>' . $vendor_proposed_date . '</td></tr>
      <tr><th>Buyer Proposed Qty</th><td>' . $list->buyer_proposed_qty . '</td></tr>
      <tr><th>Delivery Line Status</th><td style="color:blue;">' . $list->buyer_accepted . '</td></tr>
      <tr><th>PO Acknowledge Date</th><td>' . $po_acknowledge_date . '</td></tr>
      <tr><th>Purchase Doc. Item</th><td>' . $list->purchase_doc_item . '</td></tr>
    </table>
  </div>';
    }

    $output .= ' </div>'; // close left column

    // RIGHT PANEL TABLE
    $output .= ' <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12"><div style="max-height:200px; overflow-y:auto;">';
    $output .= '<table class="table">';
    $output .= '<tr><td>Vendor&nbsp;Proposed&nbsp;Qty:</td><td>sdf</td><td>sdf</td><td>sdf</td></tr>';
    $output .= '<tr><td>sdf</td><td>sdf</td><td>sdf</td><td>sdf</td></tr>';
    $output .= '<tr><td>sdf</td><td>sdf</td><td>sdf</td><td>sdf</td></tr>';
    $output .= '<tr><td>sdf</td><td>sdf</td><td>sdf</td><td>sdf</td></tr>';
    $output .= '<tr><td>sdf</td><td>sdf</td><td>sdf</td><td>sdf</td></tr>';
    $output .= '<tr><td>sdf</td><td>sdf</td><td>sdf</td><td>sdf</td></tr>';
    $output .= '<tr><td>sdf</td><td>sdf</td><td>sdf</td><td>sdf</td></tr>';
    $output .= '</table>';
    $output .= '</div></div>';

    return $output;
}

    public function downloadASNData(Request $request)
    {
        $pono = $request->get('pono');
        $mdrno = $request->get('mdrnos');

        $data = DB::table('mdr_asn_items')
            ->where('mdr_po_no', $pono)
            ->where('mdr_no', $mdrno)
            ->where('schd_qty','!=', '0')
            ->orderBy('id', 'asc')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Headers
        $headers = ['Id','PoNo','MdrNo','MaterialCode','MaterialDescription','SchdQty','VendorProposedQty','VendorProposedDate','BuyerProposedQty','BuyerProposedDate','PoItem','SchdLineNo','Status(Confirmed,In Progress)','SupplierCode','SupplierName','SupplierEmail','BuyerCode','BuyerName','BuyerEmail'];
        $sheet->fromArray($headers, NULL, 'A1');

        // Style header background (A1:H1)
        $sheet->getStyle('A1:S1')->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setARGB('FFFFFF00');



        // Data
        $rowIndex = 2;
        foreach ($data as $row) {
            $id= $row->id;
            $vendorcode = DB::table( 'mdr_asn' )->where( 'id', $id )->first()->vendor_id;
            $buyercode = DB::table( 'mdr_asn' )->where( 'id', $id )->first()->buyerCode;
            $vendorname = DB::table( 'vendor_users' )->where( 'vendor_id', $vendorcode )->first()->username;
            $vendoremail = DB::table( 'vendor_users' )->where( 'vendor_id', $vendorcode )->first()->email;
            $buyername = DB::table( 'buyer_users' )->where( 'buyer_id', $buyercode )->first()->username;
            $buyeremail = DB::table( 'buyer_users' )->where( 'buyer_id', $buyercode )->first()->email;
            if($row->vendor_proposed_date==""){$vendorDate="";}else{
            $date1 = new DateTime($row->vendor_proposed_date);
            $vendorDate = $date1->format('d-m-Y');}

            if($row->buyer_proposed_date==""){$buyerDate="";}else{
            $date2 = new DateTime($row->buyer_proposed_date);
            $buyerDate = $date2->format('d-m-Y');}

            if($buyerDate==""){$buyerDate="";}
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
            ], NULL, 'A'.$rowIndex);
            $rowIndex++;
        }

        // Apply blue fill to columns D to G for all rows
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('G2:H'.$lastRow)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFADD8E6');
        foreach (['G', 'H','M'] as $col) {
            $sheet->getColumnDimension($col)->setWidth(25);
        }

               $sheet->getStyle('M2:M'.$lastRow)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF98FB98');

        // Output
        date_default_timezone_set('Asia/Kolkata');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $datetime = date('Y-m-d H:i:s'); // YearMonthDay_HourMinute
        header('Content-Disposition: attachment; filename="'.$pono.'_vendor_asn_download_'.$datetime.'.xlsx"');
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

        foreach (array_slice($rows, 1) as $row) {
            // status column must be "In Progress"
            if ($row[12] == "In Progress") {
                if (empty(array_filter($row))) {
                    continue;
                }

                $id = $row[0];
                $schdqty = $row[5];
                $vqty = $row[6];

                // format date
                if ($row[7] == "") {
                    $vdate = null;
                } else {
                    if (is_numeric($row[7])) {
                        $phpDate = Date::excelToDateTimeObject($row[7]);
                        $formattedDate = $phpDate->format('Y-m-d');
                    } else {
                        $phpDate = DateTime::createFromFormat('d-m-Y', $row[7])
                            ?: DateTime::createFromFormat('m/d/Y', $row[7]);
                        $formattedDate = $phpDate ? $phpDate->format('Y-m-d') : null;
                    }
                    $vdate = $formattedDate;
                }

                if ($row[6] == "" || $row[7] == "") {
                    $this->helper->one_time_message('success', 'Uploaded Successfully');
                } else {
                    $today = date('Y-m-d');

                    if (strtotime($vdate) > strtotime($today) && $vqty <= $schdqty) {

                        // 🔹 Get OLD values for history logging
                        $asnItem = DB::table('mdr_asn_items')->where('id', $id)->first();
                        if (!$asnItem) {
                            continue; // no record found
                        }

                        $oldQty  = $asnItem->vendor_proposed_qty;
                        $oldDate = $asnItem->vendor_proposed_date;

                        // 🔹 Save history (with old values)
                        $Vendor = new Vendor_asn_history();
                        $Vendor->mdr_key_id = $id;
                        $Vendor->mdr_no = $asnItem->mdr_no;
                        $Vendor->pono = $asnItem->mdr_po_no;
                        $Vendor->asnno = "";
                        $Vendor->schd_qty = $asnItem->schd_qty;
                        $Vendor->buyer_mdr_qty = $asnItem->buyer_proposed_qty;
                        $Vendor->vendor_proposed_qty = $oldQty;
                        $Vendor->dates = $oldDate;
                        $Vendor->message = '';
                        $Vendor->user = "Supplier.png";
                        $Vendor->save();

                        // 🔹 Update latest Vendor history row with new values
                        $maxId = DB::table('vendor_asn_history')
                            ->where('mdr_key_id', $id)
                            ->where('user', 'Supplier.png')
                            ->where('status', '0')
                            ->max('id');

                        Vendor_asn_history::where('id', $maxId)->update([
                            'vendor_proposed_qty' => $vqty,
                            'dates' => $vdate
                        ]);
                        $vendor_proposed_qtynew = DB::table( 'vendor_asn_history' )->where( 'mdr_key_id', $id )->first()->vendor_proposed_qty;
                        $vendor_proposed_datenew = DB::table( 'vendor_asn_history' )->where( 'mdr_key_id', $id )->first()->dates;
                        MDR_Asn_items::where('id', $id)->update([
                            'vendor_proposed_qty' => $vendor_proposed_qtynew,'vendor_proposed_date' => $vendor_proposed_datenew
                        ]);

                        $this->helper->one_time_message('success', 'Uploaded Successfully');
                        $insertedCount++;
                    } else {
                        $this->helper->one_time_message('error', 'File Upload Failed, Qty or Date wrong');
                    }
                }
            }
        }

        return back()->with('success', "$insertedCount records inserted successfully.");
    }

}
