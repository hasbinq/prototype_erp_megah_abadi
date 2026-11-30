<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CO\CostCenterController;
use App\Http\Controllers\CO\CostReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentFlowController;
use App\Http\Controllers\FI\FiDocumentController;
use App\Http\Controllers\FI\OpenItemController;
use App\Http\Controllers\FI\VendorInvoiceController;
use App\Http\Controllers\MM\GoodsReceiptController;
use App\Http\Controllers\MM\InvoiceVerificationController;
use App\Http\Controllers\MM\MasterDataController;
use App\Http\Controllers\MM\PurchaseOrderController;
use App\Http\Controllers\MM\StockController;
use App\Http\Controllers\PP\BomController;
use App\Http\Controllers\PP\ConfirmationController;
use App\Http\Controllers\PP\MrpController;
use App\Http\Controllers\PP\ProductionOrderController;
use App\Http\Controllers\SD\BillingController;
use App\Http\Controllers\SD\DeliveryController;
use App\Http\Controllers\SD\SalesOrderController;
use App\Http\Controllers\TcodeController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Kolom T-code & Favorites
    Route::get('/tcode', [TcodeController::class, 'go'])->name('tcode.go');
    Route::post('/favorites', [TcodeController::class, 'toggleFavorite'])->name('favorites.toggle');

    // Document flow (semua modul)
    Route::get('/docflow', [DocumentFlowController::class, 'index'])->name('docflow.index')->middleware('tcode:DOCFLOW');
    Route::get('/docflow/{type}/{id}', [DocumentFlowController::class, 'show'])->name('docflow.show')->middleware('tcode:DOCFLOW');

    // ================= MM
    Route::prefix('mm')->name('mm.')->group(function () {
        Route::get('/materials', [MasterDataController::class, 'materials'])->name('materials.index')->middleware('tcode:MM03');
        Route::get('/materials/{material:code}', [MasterDataController::class, 'material'])->name('materials.show')->middleware('tcode:MM03');
        Route::get('/vendors', [MasterDataController::class, 'vendors'])->name('vendors.index')->middleware('tcode:XK03');

        Route::get('/pr', [PurchaseOrderController::class, 'requisitions'])->name('pr.index')->middleware('tcode:ME53N');
        Route::get('/po/create', [PurchaseOrderController::class, 'create'])->name('po.create')->middleware('tcode:ME21N');
        Route::post('/po', [PurchaseOrderController::class, 'store'])->name('po.store')->middleware('tcode:ME21N');
        Route::get('/po', [PurchaseOrderController::class, 'index'])->name('po.index')->middleware('tcode:ME23N');
        Route::get('/po/{po}', [PurchaseOrderController::class, 'show'])->name('po.show')->middleware('tcode:ME23N');

        Route::get('/migo', [GoodsReceiptController::class, 'create'])->name('migo')->middleware('tcode:MIGO');
        Route::post('/migo/{po}', [GoodsReceiptController::class, 'store'])->name('migo.store')->middleware('tcode:MIGO');
        Route::get('/matdoc', [GoodsReceiptController::class, 'index'])->name('matdoc.index')->middleware('tcode:MB51');
        Route::get('/matdoc/{doc}', [GoodsReceiptController::class, 'show'])->name('matdoc.show')->middleware('tcode:MB51');
        Route::get('/stock', [StockController::class, 'index'])->name('stock')->middleware('tcode:MMBE');
        Route::get('/lot/{lot:lot_number}/label', [StockController::class, 'label'])->name('lot.label')->middleware('tcode:MMBE');

        Route::get('/miro', [InvoiceVerificationController::class, 'create'])->name('miro')->middleware('tcode:MIRO');
        Route::post('/miro/{po}', [InvoiceVerificationController::class, 'store'])->name('miro.store')->middleware('tcode:MIRO');
        Route::get('/invoice/{invoice}', [InvoiceVerificationController::class, 'show'])->name('invoice.show')->middleware('tcode:FBL1N');
    });

    // ================= SD
    Route::prefix('sd')->name('sd.')->group(function () {
        Route::get('/customers', [SalesOrderController::class, 'customers'])->name('customers.index')->middleware('tcode:XD03');
        Route::get('/so/create', [SalesOrderController::class, 'create'])->name('so.create')->middleware('tcode:VA01');
        Route::post('/so', [SalesOrderController::class, 'store'])->name('so.store')->middleware('tcode:VA01');
        Route::get('/so', [SalesOrderController::class, 'index'])->name('so.index')->middleware('tcode:VA03');
        Route::get('/so/{so}', [SalesOrderController::class, 'show'])->name('so.show')->middleware('tcode:VA03');

        Route::get('/delivery/create', [DeliveryController::class, 'create'])->name('delivery.create')->middleware('tcode:VL01N');
        Route::post('/delivery/{so}', [DeliveryController::class, 'store'])->name('delivery.store')->middleware('tcode:VL01N');
        Route::get('/delivery', [DeliveryController::class, 'index'])->name('delivery.index')->middleware('tcode:VL02N');
        Route::get('/delivery/{delivery}', [DeliveryController::class, 'show'])->name('delivery.show')->middleware('tcode:VA03');
        Route::post('/delivery/{delivery}/pgi', [DeliveryController::class, 'pgi'])->name('delivery.pgi')->middleware('tcode:VL02N');

        Route::get('/billing/create', [BillingController::class, 'create'])->name('billing.create')->middleware('tcode:VF01');
        Route::post('/billing/{delivery}', [BillingController::class, 'store'])->name('billing.store')->middleware('tcode:VF01');
        Route::get('/billing', [BillingController::class, 'index'])->name('billing.index')->middleware('tcode:VF03');
        Route::get('/billing/{billing}', [BillingController::class, 'show'])->name('billing.show')->middleware('tcode:VF03');
    });

    // ================= PP
    Route::prefix('pp')->name('pp.')->group(function () {
        Route::get('/bom', [BomController::class, 'index'])->name('bom.index')->middleware('tcode:CS03');
        Route::get('/md04', [MrpController::class, 'md04'])->name('md04')->middleware('tcode:MD04');
        Route::post('/md04/{material}/mrp', [MrpController::class, 'run'])->name('mrp.run')->middleware('tcode:MD04');

        Route::get('/orders/create', [ProductionOrderController::class, 'create'])->name('prodorder.create')->middleware('tcode:CO01');
        Route::post('/orders', [ProductionOrderController::class, 'store'])->name('prodorder.store')->middleware('tcode:CO01');
        Route::get('/orders', [ProductionOrderController::class, 'index'])->name('prodorder.index')->middleware('tcode:CO03');
        Route::get('/orders/{order}', [ProductionOrderController::class, 'show'])->name('prodorder.show')->middleware('tcode:CO03');
        Route::post('/orders/{order}/release', [ProductionOrderController::class, 'release'])->name('prodorder.release')->middleware('tcode:CO01');

        Route::get('/co15', [ConfirmationController::class, 'create'])->name('co15')->middleware('tcode:CO15');
        Route::post('/co15/{order}', [ConfirmationController::class, 'store'])->name('co15.store')->middleware('tcode:CO15');
    });

    // ================= FI
    Route::prefix('fi')->name('fi.')->group(function () {
        Route::get('/coa', [FiDocumentController::class, 'accounts'])->name('coa')->middleware('tcode:FS00');
        Route::get('/documents', [FiDocumentController::class, 'index'])->name('documents.index')->middleware('tcode:FB03');
        Route::get('/documents/{doc}', [FiDocumentController::class, 'show'])->name('documents.show')->middleware('tcode:FB03');
        Route::get('/f01', [FiDocumentController::class, 'statements'])->name('f01')->middleware('tcode:F.01');

        Route::get('/fb60', [VendorInvoiceController::class, 'create'])->name('fb60')->middleware('tcode:FB60');
        Route::post('/fb60', [VendorInvoiceController::class, 'store'])->name('fb60.store')->middleware('tcode:FB60');

        Route::get('/fbl1n', [OpenItemController::class, 'vendors'])->name('fbl1n')->middleware('tcode:FBL1N');
        Route::get('/fbl5n', [OpenItemController::class, 'customers'])->name('fbl5n')->middleware('tcode:FBL5N');
        Route::get('/f53', [OpenItemController::class, 'payVendorForm'])->name('f53')->middleware('tcode:F-53');
        Route::post('/f53', [OpenItemController::class, 'payVendor'])->name('f53.store')->middleware('tcode:F-53');
        Route::get('/f28', [OpenItemController::class, 'receiveForm'])->name('f28')->middleware('tcode:F-28');
        Route::post('/f28', [OpenItemController::class, 'receive'])->name('f28.store')->middleware('tcode:F-28');
    });

    // ================= CO
    Route::prefix('co')->name('co.')->group(function () {
        Route::get('/cost-centers', [CostCenterController::class, 'index'])->name('cc.index')->middleware('tcode:KS03');
        Route::get('/cost-centers/create', [CostCenterController::class, 'create'])->name('cc.create')->middleware('tcode:KS01');
        Route::post('/cost-centers', [CostCenterController::class, 'store'])->name('cc.store')->middleware('tcode:KS01');
        Route::get('/kp06', [CostCenterController::class, 'plan'])->name('kp06')->middleware('tcode:KP06');
        Route::post('/kp06', [CostCenterController::class, 'savePlan'])->name('kp06.store')->middleware('tcode:KP06');

        Route::get('/ksb1', [CostReportController::class, 'lineItems'])->name('ksb1')->middleware('tcode:KSB1');
        Route::get('/report', [CostReportController::class, 'actualPlan'])->name('report')->middleware('tcode:S_ALR_87013611');
        Route::get('/orders', [CostReportController::class, 'orders'])->name('orders')->middleware('tcode:KKBC_ORD');
        Route::get('/profit-centers', [CostReportController::class, 'profitCenters'])->name('pc')->middleware('tcode:KE5Z');
        Route::get('/documents/{doc}', [CostReportController::class, 'document'])->name('documents.show')->middleware('tcode:KSB1');
    });

    // ================= Admin
    Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings')->middleware('tcode:SPRO');
    Route::post('/admin/settings', [AdminController::class, 'saveSettings'])->name('admin.settings.save')->middleware('tcode:SPRO');
    Route::post('/admin/reset', [AdminController::class, 'reset'])->name('admin.reset')->middleware('tcode:SPRO');
});
