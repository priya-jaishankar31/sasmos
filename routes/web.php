<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Vendor\VendorController;
use App\Http\Controllers\Vendor\AsnController as VendorAsnController;
use App\Http\Controllers\Buyer\BuyerController;
use App\Http\Controllers\Buyer\AsnController as BuyerAsnController;
use App\Http\Controllers\Admin\AdminController;

// ======================= HOME / COMMON ROUTES =======================
Route::get('/', function () {
    return redirect()->route('vendor.login');
});

// ======================= VENDOR AUTH ROUTES =======================
Route::group(['prefix' => 'vendor', 'middleware' => 'no_auth:vendor'], function () {
    Route::get('login', [VendorController::class, 'login'])->name('vendor.login');
    Route::post('authenticate', [VendorController::class, 'authenticate'])->name('vendor.authenticate');
    Route::post('otpcheck', [VendorController::class, 'otpcheck'])->name('vendor.otpcheck');
    Route::post('purchaseorder', [VendorController::class, 'purchaseorder']);
    Route::post('asndata', [VendorController::class, 'asndata']);
    Route::post('materialreceiptstatus', [VendorController::class, 'materialreceiptstatus']);
});

// ======================= VENDOR ROUTES =======================
// only can view if vendor is logged in
Route::group(['prefix' => 'vendor', 'middleware' => ['auth:vendor']], function () {
    Route::get('/', function () {
        return Redirect::to('vendor/dashboard');
    });

    Route::get('logout', [VendorController::class, 'logout']);
    Route::get('checkotp', [VendorController::class, 'checkotp']);
    Route::get('dashboard', [VendorController::class, 'dashboard'])->name('vendor.dashboard');
    Route::get('purchase_orders', [VendorController::class, 'purchase_orders']);
    Route::post('purchase_orders', [VendorController::class, 'purchase_orders_filter']);
    Route::post('getmaterials', [VendorController::class, 'getmaterials']);
    Route::post('getmaterialslist', [VendorController::class, 'getmaterialslist']);
    Route::post('getmaterialdetails', [VendorController::class, 'getmaterialdetails']);
    Route::post('showmaterialdetails', [VendorController::class, 'showmaterialdetails']);
    Route::post('showmaterialdetailsupdate', [VendorController::class, 'showmaterialdetailsupdate']);
    Route::post('updatepo', [VendorController::class, 'updatepo']);
    Route::post('postupdate', [VendorController::class, 'postupdate']);
    Route::post('getpoupdatedata', [VendorController::class, 'getpoupdatedata']);
    Route::post('getpoupdatedata1', [VendorController::class, 'getpoupdatedata1']);
    Route::post('deletelineitem', [VendorController::class, 'deletelineitem']);
    Route::post('getitemdetails', [VendorController::class, 'getitemdetails']);
    Route::post('updatevpo', [VendorController::class, 'updatevpo']);
    Route::post('getpolineitem', [VendorController::class, 'getpolineitem']);
    Route::get('viewpo', [VendorController::class, 'viewpo']);
    Route::post('getnotifydata', [VendorController::class, 'getnotifydata']);
    Route::post('showmdrnotifydata', [VendorController::class, 'showmdrnotifydata']);

    Route::get('asn_order', [App\Http\Controllers\Vendor\AsnController::class, 'asn_order']);
    Route::post('asn_order', [App\Http\Controllers\Vendor\AsnController::class, 'asn_order_filter']);
    Route::get('viewmdr_asn',  [App\Http\Controllers\Vendor\AsnController::class, 'viewmdr_asn']);
    Route::post('poasndetails', [App\Http\Controllers\Vendor\AsnController::class, 'poasndetails']);
    Route::post('save-vendor-data', [App\Http\Controllers\Vendor\AsnController::class, 'saveVendorData']);
    Route::post('save-row-data', [App\Http\Controllers\Vendor\AsnController::class, 'saveSingleRow']);
    Route::post('getvendorasnhistorybyid', [App\Http\Controllers\Vendor\AsnController::class, 'getvendorasnhistorybyid']);
    Route::post('getvendorasnhistory', [App\Http\Controllers\Vendor\AsnController::class, 'getvendorasnhistory']);
    Route::post('poshowhistorybyid', [VendorController::class, 'poshowhistorybyid']);
    Route::post('poshowhistory', [VendorController::class, 'poshowhistory']);
    Route::get('getmaterialdata', [VendorController::class, 'getmaterialdata']);
    Route::post('notifytobuyer', [VendorController::class, 'notifytobuyer']);
    Route::post('mdracknowledgepo', [App\Http\Controllers\Vendor\AsnController::class, 'mdracknowledgepo']);
    Route::post('mdrnotifytobuyer', [VendorController::class, 'mdrnotifytobuyer']);
    Route::get('mdrasndownload', [App\Http\Controllers\Vendor\AsnController::class, 'mdrasndownload']);
    Route::post('postattach', [App\Http\Controllers\Vendor\AsnController::class, 'postattach']);
    Route::get('postatus', [VendorController::class, 'postatus']);
    Route::get('asnstatus', [VendorController::class, 'asnstatus']);
    Route::get('autocomplete', [VendorController::class, 'autocomplete']);
    Route::post('getpoversion', [VendorController::class, 'getpoversion']);
    Route::get('/download-po-doc/{pono}', [VendorController::class, 'downloadPoDoc']);

    // file upload/download
    Route::get('download-asn-data', [App\Http\Controllers\Vendor\AsnController::class, 'downloadASNData'])->name('download-asn-data');
    Route::post('upload-asn-data', [App\Http\Controllers\Vendor\AsnController::class, 'uploadASNData'])->name('upload-asn-data');
    Route::get('download-po-data', [VendorController::class, 'downloadPOData'])->name('download-po-data');
    Route::post('upload-po-data', [VendorController::class, 'uploadPOData'])->name('upload-po-data');
});


// ======================= BUYER ROUTES =======================

// only can view if buyer is not logged in
Route::group(['prefix' => 'buyer', 'middleware' => 'no_auth:buyer'], function () {
    Route::get('login', [BuyerController::class, 'login'])->name('login');
});

Route::post('buyer/otpcheck', [BuyerController::class, 'otpcheck'])->name('otpcheck');
Route::post('buyer/authenticate', [BuyerController::class, 'authenticate']);

// only can view if buyer is logged in
Route::group(['prefix' => 'buyer', 'middleware' => ['auth:buyer']], function () {
    Route::get('/', function () {
        return Redirect::to('dashboard');
    });

    Route::get('logout', [BuyerController::class, 'logout']);
    Route::get('dashboard', [BuyerController::class, 'dashboard'])->name('buyer.dashboard');
    Route::get('checkotp', [BuyerController::class, 'checkotp']);
    Route::get('purchase_orders', [BuyerController::class, 'purchase_orders']);
    Route::post('purchase_orders', [BuyerController::class, 'purchase_orders_filter']);
    Route::post('getmaterials', [BuyerController::class, 'getmaterials']);
    Route::post('getmaterialdetails', [BuyerController::class, 'getmaterialdetails']);
    Route::post('showmaterialdetails', [BuyerController::class, 'showmaterialdetails']);
    Route::post('showmaterialdetailsupdate', [BuyerController::class, 'showmaterialdetailsupdate']);
    Route::post('updatepo', [BuyerController::class, 'updatepo']);
    Route::post('postupdate', [BuyerController::class, 'postupdate']);
    Route::post('getpoupdatedata', [BuyerController::class, 'getpoupdatedata']);
    Route::post('showmaterialdetails', [BuyerController::class, 'showmaterialdetails']);
    Route::post('getdata', [BuyerController::class, 'getdata']);
    Route::post('postupddata', [BuyerController::class, 'postupddata']);
    Route::get('viewpo', [BuyerController::class, 'viewpo']);
    Route::post('getpolineitem', [BuyerController::class, 'getpolineitem']);
    Route::post('asn_order', [App\Http\Controllers\Buyer\AsnController::class, 'asn_order_filter']);
    Route::post('getnotifydata', [BuyerController::class, 'getnotifydata']);
    Route::post('getpoupdatedata1', [BuyerController::class, 'getpoupdatedata1']);
    Route::get('asn_order', [App\Http\Controllers\Buyer\AsnController::class, 'asn_order']);
    Route::get('viewmdr_asn', [App\Http\Controllers\Buyer\AsnController::class, 'viewmdr_asn']);
    Route::post('poasndetails', [App\Http\Controllers\Buyer\AsnController::class, 'poasndetails']);
    Route::post('save-buyer-data', [App\Http\Controllers\Buyer\AsnController::class, 'saveBuyerData']);
    Route::post('save-buyer-data-confirm', [App\Http\Controllers\Buyer\AsnController::class, 'saveBuyerDataConfirm']);
    Route::post('save-row-data', [App\Http\Controllers\Buyer\AsnController::class, 'saveSingleRow']);
    Route::post('getbuyerasnhistorybyid', [App\Http\Controllers\Buyer\AsnController::class, 'getbuyerasnhistorybyid']);
    Route::post('getbuyerasnhistorybypo', [App\Http\Controllers\Buyer\AsnController::class, 'getbuyerasnhistorybypo']);
    Route::post('confirmbyid', [App\Http\Controllers\Buyer\AsnController::class, 'confirmbyid']);
    Route::post('pobuyershowhistorybyid', [BuyerController::class, 'pobuyershowhistorybyid']);
    Route::post('pobuyershowhistory', [BuyerController::class, 'pobuyershowhistory']);
    Route::post('pobuyerconfirmbyid', [BuyerController::class, 'pobuyerconfirmbyid']);
    Route::post('pobuyerconfirm', [BuyerController::class, 'pobuyerconfirm']);
    Route::post('notifytovendor', [BuyerController::class, 'notifytovendor']);
    Route::post('mdrnotifytovendor', [App\Http\Controllers\Buyer\AsnController::class, 'mdrnotifytovendor']);
    Route::post('mdrnotifyconfirmtovendor', [App\Http\Controllers\Buyer\AsnController::class, 'mdrnotifyconfirmtovendor']);
    Route::post('buyerpostattach', [App\Http\Controllers\Buyer\AsnController::class, 'buyerpostattach']);
    Route::post('confirmnotifytovendor', [BuyerController::class, 'confirmnotifytovendor']);
    Route::post('showmdrnotifydata', [BuyerController::class, 'showmdrnotifydata']);
    Route::get('postatus', [BuyerController::class, 'postatus']);
    Route::get('asnstatus', [BuyerController::class, 'asnstatus']);
    Route::get('quicksource', [BuyerController::class, 'quicksource']);
    Route::get('showmaterials', [BuyerController::class, 'showmaterials']);
    Route::post('getpoversion', [BuyerController::class, 'getpoversion']);
    Route::post('rfqsearch', [BuyerController::class, 'rfqsearch']);
    Route::post('qacount', [BuyerController::class, 'qacount']);
    Route::get('/download-quicksource', [App\Http\Controllers\Buyer\BuyerController::class, 'downloadExcel'])->name('download-quicksource');


    // file upload/download routes
    Route::get('buyer_download-asn-data', [App\Http\Controllers\Buyer\AsnController::class, 'downloadASNData'])->name('buyer_download-asn-data');
    Route::post('buyer_upload-asn-data', [App\Http\Controllers\Buyer\AsnController::class, 'uploadASNData'])->name('buyer_upload-asn-data');
    Route::get('buyer_download-po-data', [BuyerController::class, 'downloadPOData'])->name('buyer_download-po-data');
    Route::post('buyer_upload-po-data', [BuyerController::class, 'uploadPOData'])->name('buyer_upload-po-data');
    Route::get('buyer_download_quick_resource', [BuyerController::class, 'buyer_download_quick_resource'])->name('buyer_download_quick_resource');
    Route::get('buyer_upload_quick_resource', [BuyerController::class, 'buyer_upload_quick_resource'])->name('buyer_upload_quick_resource');
    Route::post('buyer_upload_quick_resource', [BuyerController::class, 'buyer_upload_quick_resource'])->name('buyer_upload_quick_resource');
    Route::post('buyer_remove_qs', [BuyerController::class, 'buyer_remove_qs'])->name('buyer_remove_qs');
    Route::get('insert-parts', [BuyerController::class, 'insertParts']);
});


// ======================= ADMIN ROUTES =======================

// only can view if admin is not logged in
Route::group(['prefix' => 'admin', 'middleware' => 'no_auth:admin'], function () {
    Route::get('login', [AdminController::class, 'login'])->name('admin.login');
});

Route::post('admin/authenticate', [AdminController::class, 'authenticate']);
Route::post('admin/otpcheck', [AdminController::class, 'otpcheck']);

Route::group(['prefix' => 'admin', 'middleware' => ['auth:admin']], function () {
    Route::get('/', function () {
        return Redirect::to('dashboard');
    });

    Route::get('dashboard', [AdminController::class, 'dashboard']);
    Route::get('checkotp', [AdminController::class, 'checkotp']);

    // Announcements
    Route::get('announcement', [AdminController::class, 'announcement']);
    Route::get('announcementedit', [AdminController::class, 'announcementedit']);
    Route::post('editannouncement', [AdminController::class, 'editannouncement']);
    Route::post('postannouncement', [AdminController::class, 'postannouncement']);
    Route::post('removeannounce', [AdminController::class, 'removeannounce']);

    // qa setting
    Route::get('qa', [AdminController::class, 'qa']);
    Route::get('qaedit', [AdminController::class, 'qaedit']);
    Route::post('editqa', [AdminController::class, 'editqa']);


    // Vendor users
    Route::get('vendorusers', [AdminController::class, 'vendorusers']);
    Route::post('postvendorusers', [AdminController::class, 'postvendorusers']);
    Route::post('removevendorusers', [AdminController::class, 'removevendorusers']);
    Route::get('editvendorusers', [AdminController::class, 'editvendorusers']);
    Route::post('vendorusersedit', [AdminController::class, 'vendorusersedit']);

    // Buyer users
    Route::get('buyerusers', [AdminController::class, 'buyerusers']);
    Route::post('postbuyerusers', [AdminController::class, 'postbuyerusers']);
    Route::post('removebuyerusers', [AdminController::class, 'removebuyerusers']);
    Route::get('editbuyerusers', [AdminController::class, 'editbuyerusers']);
    Route::post('buyerusersedit', [AdminController::class, 'buyerusersedit']);

    // Status & views
    Route::get('postatus', [AdminController::class, 'postatus']);
    Route::get('asnstatus', [AdminController::class, 'asnstatus']);
    Route::get('viewpo', [AdminController::class, 'viewpo']);
    Route::post('showmaterialdetails', [AdminController::class, 'showmaterialdetails']);
    Route::get('viewmdr_asn', [AdminController::class, 'viewmdr_asn']);
    Route::post('poasndetails', [AdminController::class, 'poasndetails']);

    Route::get('logout', [AdminController::class, 'logout']);
});
