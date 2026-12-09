<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\{
    DashboardController,
    SubHeadOfAccController,
    COAController,
    SaleInvoiceController,
    QuotationController,
    PurchaseInvoiceController,
    PurchaseReturnController,
    ProductController,
    UserController,
    RoleController,
    AttributeController,
    PurityController,
    ProductCategoryController,
    VoucherController,
    InventoryReportController,
    PurchaseReportController,
    SalesReportController,
    AccountsReportController,
    SaleReturnController,
    PermissionController,
    ProductSubcategoryController,
    ConsignmentController,
    ProductionMockupController,
};

Auth::routes();

Route::middleware(['auth'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::put('/users/{id}/change-password', [UserController::class, 'changePassword'])->name('users.changePassword');
    Route::put('/users/{id}/toggle-active',   [UserController::class, 'toggleActive'])->name('users.toggleActive');

    // ── Product Helpers ───────────────────────────────────────────────────────
    Route::get('/products/details',                [ProductController::class,         'details'])->name('products.receiving');
    Route::get('/product/{product}/variations',    [ProductController::class,         'getVariations'])->name('product.variations');
    Route::get('/get-subcategories/{category_id}', [ProductCategoryController::class, 'getSubcategories'])->name('products.getSubcategories');

    // ── Purchase Helpers ──────────────────────────────────────────────────────
    Route::get('/product/{product}/invoices',          [PurchaseInvoiceController::class, 'getProductInvoices']);
    Route::get('/purchase-invoices/download-template', [PurchaseInvoiceController::class, 'downloadTemplate'])->name('purchase.download_template');
    Route::get('/purchase-invoices/{id}/barcodes',      [PurchaseInvoiceController::class, 'printBarcodes'])->name('purchase_invoices.barcodes');
    Route::post('/purchase-invoices/{id}/mark-printed', [PurchaseInvoiceController::class, 'markPrinted'])->name('purchase_invoices.mark_printed');
    // FEATURE (quick Selling Price save): updates ONE purchase_invoice_items
    // row's selling_price only — no master info, no other items/parts, no
    // totals/accounting recalculation. See PurchaseInvoiceController::
    // updateSellingPrice() for why this exists as its own endpoint instead
    // of going through the full purchase_invoices.update route. Reuses the
    // existing purchase_invoices.edit permission — setting an item's price
    // is part of editing the invoice, not a separate capability.
    Route::put('/purchase-invoice-items/{id}/selling-price', [PurchaseInvoiceController::class, 'updateSellingPrice'])->middleware('check.permission:purchase_invoices.edit')->name('purchase_invoice_items.update_selling_price');
    Route::get('/purchase-return/{invoiceId}/items',   [PurchaseReturnController::class,  'getInvoiceItems'])->name('purchase_return.invoice_items');
    Route::post('/purchase-invoice-items/{id}/image', [PurchaseInvoiceController::class, 'uploadItemImage'])->middleware('check.permission:purchase_invoices.edit')->name('purchase_invoice_items.upload_image');
    // FEATURE (bulk import — pictures embedded in the Excel sheet itself):
    // the uploaded .xlsx is re-sent here (in parallel with the normal
    // client-side row parsing) so the server can pull out any pictures that
    // are embedded/floating in the sheet (not just a text "Image File"
    // column) and hand them back matched to each row's Item Name. See
    // PurchaseInvoiceController::extractExcelImages() for details.
    Route::post('/purchase-invoices/extract-excel-images', [PurchaseInvoiceController::class, 'extractExcelImages'])->name('purchase_invoices.extract_excel_images');

    // FEATURE (bulk Selling Price update): a standalone screen listing every
    // unsold purchased item (across ALL invoices) so Selling Price can be
    // set/updated for many items at once — see SellingPriceController's own
    // doc-comment. Reuses the existing 'purchase_invoices.edit' permission
    // (same gate the per-item quick-save route above already uses) rather
    // than introducing a brand new permission module for this.
    Route::get('/selling-price',              [App\Http\Controllers\SellingPriceController::class, 'index'])      ->middleware('check.permission:purchase_invoices.edit')->name('selling_price.index');
    Route::post('/selling-price/bulk-update', [App\Http\Controllers\SellingPriceController::class, 'bulkUpdate']) ->middleware('check.permission:purchase_invoices.edit')->name('selling_price.bulk_update');
    // FEATURE (export selected items): CSV of just the checked rows — see
    // SellingPriceController::export() for the exact columns.
    Route::post('/selling-price/export',      [App\Http\Controllers\SellingPriceController::class, 'export'])     ->middleware('check.permission:purchase_invoices.edit')->name('selling_price.export');
    // FEATURE (bulk Selling Price import, AED + USD): CSV upload counterpart
    // to export() above — see SellingPriceController::import().
    Route::post('/selling-price/import',      [App\Http\Controllers\SellingPriceController::class, 'import'])     ->middleware('check.permission:purchase_invoices.edit')->name('selling_price.import');

    // ── Sale Helpers ──────────────────────────────────────────────────────────
    Route::get('/sale-invoices/scan-barcode',      [SaleInvoiceController::class, 'scanBarcode'])->name('sale.scan_barcode');
    Route::get('/sale-invoices/{id}/print-simple', [SaleInvoiceController::class, 'printSimple'])->middleware('check.permission:sale_invoices.print')->name('sale_invoices.print_simple');
    Route::get('/sale-invoices/{id}/export-excel', [SaleInvoiceController::class, 'exportExcel'])->middleware('check.permission:sale_invoices.print')->name('sale_invoices.export_excel');
    Route::get('/sale-invoices/scan-barcode',      [SaleInvoiceController::class, 'scanBarcode'])->name('sale.scan_barcode');
    Route::get('/sale-invoices/search-by-name',    [SaleInvoiceController::class, 'searchByName'])->name('sale.search_by_name');
    Route::get('sale-invoices/download-template', [App\Http\Controllers\SaleInvoiceController::class, 'downloadTemplate'])->name('sale.download_template');

    // ── Sale Invoice POS (barcode-driven counter-sale screen) ──────────────────
    // POS is its own permission module ('pos.*' — seeded in DatabaseSeeder.php
    // alongside every other module, so it shows up as its own grantable block
    // on the Roles/Permissions screen: RoleController groups permissions by
    // the text before the dot, so no extra UI work is needed). Access to the
    // POS screen itself is gated by 'pos.index'. Checkout still submits to
    // the existing sale_invoices.store route below (via the modules loop),
    // which keeps its own 'sale_invoices.create' gate unchanged — so a user
    // needs pos.index (to open POS) AND sale_invoices.create (to actually
    // save the invoice it creates), exactly like the full Sale Invoice
    // create screen already requires sale_invoices.create to save. No
    // duplicate invoice-creation route/logic is introduced.
    Route::get('/sale-invoices/pos',      [SaleInvoiceController::class, 'pos'])    ->middleware('check.permission:pos.index')->name('sale_invoices.pos');
    Route::get('/sale-invoices/pos/scan', [SaleInvoiceController::class, 'posScan'])->middleware('check.permission:pos.index')->name('sale_invoices.pos_scan');

    // ── Quotation helpers (print variants) ────────────────────────────────────
    // A quotation is a record-only document: no ledger, no inventory. Barcode
    // scan / name search inside the quotation screens reuse the existing
    // read-only sale.scan_barcode / sale.search_by_name endpoints above.
    Route::get('/quotations/{id}/print-simple', [QuotationController::class, 'printSimple'])->middleware('check.permission:quotations.print')->name('quotations.print_simple');
    Route::get('/quotations/{id}/export-excel', [QuotationController::class, 'exportExcel'])->middleware('check.permission:quotations.print')->name('quotations.export_excel');

    // ── Sale Return Helper (AJAX — must be before the modules loop) ───────────
    Route::get('/sale-return/{invoiceId}/items', [SaleReturnController::class, 'getInvoiceItems'])->name('sale_return.invoice_items');

    // ── Purities ──────────────────────────────────────────────────────────────
    Route::post  ('purities',      [PurityController::class, 'store'])  ->middleware('check.permission:attributes.create')->name('purities.store');
    Route::put   ('purities/{id}', [PurityController::class, 'update']) ->middleware('check.permission:attributes.edit')  ->name('purities.update');
    Route::delete('purities/{id}', [PurityController::class, 'destroy'])->middleware('check.permission:attributes.delete')->name('purities.destroy');

    // ── Vouchers ──────────────────────────────────────────────────────────────
    Route::redirect('/vouchers', '/vouchers/purchase')->name('vouchers.default');

    Route::prefix('vouchers/{type}')->group(function () {
        Route::get('/',           [VoucherController::class, 'index'])  ->middleware('check.permission:vouchers.index') ->name('vouchers.index');
        Route::get('/create',     [VoucherController::class, 'create']) ->middleware('check.permission:vouchers.create')->name('vouchers.create');
        Route::post('/',          [VoucherController::class, 'store'])  ->middleware('check.permission:vouchers.create')->name('vouchers.store');
        Route::get('/{id}',       [VoucherController::class, 'show'])   ->middleware('check.permission:vouchers.index') ->name('vouchers.show');
        Route::get('/{id}/edit',  [VoucherController::class, 'edit'])   ->middleware('check.permission:vouchers.edit')  ->name('vouchers.edit');
        Route::put('/{id}',       [VoucherController::class, 'update']) ->middleware('check.permission:vouchers.edit')  ->name('vouchers.update');
        Route::delete('/{id}',    [VoucherController::class, 'destroy'])->middleware('check.permission:vouchers.delete')->name('vouchers.destroy');
        Route::get('/{id}/print', [VoucherController::class, 'print'])  ->middleware('check.permission:vouchers.print') ->name('vouchers.print');
    });

    // ── Production (PHASE 1 — wireframe/mockup only, see
    //    ProductionMockupController's doc-comment. No permission gate, no
    //    database table yet — delete/replace this block once Phase 2 starts) ──
    Route::get('/production',          [ProductionMockupController::class, 'index'])  ->name('production.index');
    Route::get('/production/create',  [ProductionMockupController::class, 'create']) ->name('production.create');
    Route::get('/production/receive', [ProductionMockupController::class, 'receive'])->name('production.receive');
    Route::get('/production/{id}',    [ProductionMockupController::class, 'show'])   ->name('production.show');

    // ── All other modules ─────────────────────────────────────────────────────
    // sale_return is included here — do NOT also register it with Route::resource() above
    $modules = [
        'roles'                 => ['controller' => RoleController::class,               'permission' => 'user_roles'],
        'permissions'           => ['controller' => PermissionController::class,         'permission' => 'role_permissions'],
        'users'                 => ['controller' => UserController::class,               'permission' => 'users'],
        'coa'                   => ['controller' => COAController::class,                'permission' => 'coa'],
        'shoa'                  => ['controller' => SubHeadOfAccController::class,       'permission' => 'shoa'],
        'products'              => ['controller' => ProductController::class,            'permission' => 'products'],
        'product_categories'    => ['controller' => ProductCategoryController::class,    'permission' => 'product_categories'],
        'product_subcategories' => ['controller' => ProductSubcategoryController::class, 'permission' => 'product_subcategories'],
        'attributes'            => ['controller' => AttributeController::class,          'permission' => 'attributes'],
        'purchase_invoices'     => ['controller' => PurchaseInvoiceController::class,    'permission' => 'purchase_invoices'],
        'purchase_return'       => ['controller' => PurchaseReturnController::class,     'permission' => 'purchase_return'],
        'sale_invoices'         => ['controller' => SaleInvoiceController::class,        'permission' => 'sale_invoices'],
        'sale_return'           => ['controller' => SaleReturnController::class,         'permission' => 'sale_return'],
        'quotations'            => ['controller' => QuotationController::class,          'permission' => 'quotations'],
    ];

    foreach ($modules as $uri => $config) {
        $controller = $config['controller'];
        $permission = $config['permission'];
        $param      = $uri === 'roles' ? '{role}' : '{id}';

        Route::get("$uri",              [$controller, 'index'])  ->middleware("check.permission:$permission.index")  ->name("$uri.index");
        Route::get("$uri/create",       [$controller, 'create']) ->middleware("check.permission:$permission.create") ->name("$uri.create");
        Route::post("$uri",             [$controller, 'store'])  ->middleware("check.permission:$permission.create") ->name("$uri.store");
        Route::get("$uri/$param",       [$controller, 'show'])   ->middleware("check.permission:$permission.index")  ->name("$uri.show");
        Route::get("$uri/$param/edit",  [$controller, 'edit'])   ->middleware("check.permission:$permission.edit")   ->name("$uri.edit");
        Route::put("$uri/$param",       [$controller, 'update']) ->middleware("check.permission:$permission.edit")   ->name("$uri.update");
        Route::delete("$uri/$param",    [$controller, 'destroy'])->middleware("check.permission:$permission.delete") ->name("$uri.destroy");
        Route::get("$uri/$param/print", [$controller, 'print'])  ->middleware("check.permission:$permission.print")  ->name("$uri.print");
    }

    // ── Reports ───────────────────────────────────────────────────────────────
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('inventory', [InventoryReportController::class, 'inventoryReports'])->name('inventory');
        Route::get('purchase',  [PurchaseReportController::class,  'purchaseReports']) ->name('purchase');
        Route::get('sale',      [SalesReportController::class,     'saleReports'])     ->name('sale');
        Route::get('sale-profit/gold-rate',  [\App\Http\Controllers\SaleProfitReportController::class, 'goldRate'])
        ->middleware('can:reports.sales')->name('profit_gold_rate');
         Route::get('sale-profit/item-price', [\App\Http\Controllers\SaleProfitReportController::class, 'itemPrice'])
        ->middleware('can:reports.sales')->name('profit_item_price');
        Route::get('accounts',  [AccountsReportController::class,  'accounts'])        ->name('accounts');
        Route::get('sale/{id}/print-profit', [SalesReportController::class, 'printProfit'])->name('print-profit');
    });
    
    // ── Consignments ──────────────────────────────────────────────────────────
    // AJAX / static endpoints — must come before parameterised routes
    Route::get ('consignments/scan-barcode',      [ConsignmentController::class, 'scanBarcode'])        ->name('consignments.scan_barcode');
    Route::get ('consignments/scan-barcode-form', [ConsignmentController::class, 'scanBarcodeForForm']) ->name('consignments.scan_barcode_form');
    Route::get ('consignments/download-template', [ConsignmentController::class, 'downloadTemplate'])   ->name('consignments.download_template');
    Route::get ('consignments/{id}/items-for-sale', [App\Http\Controllers\ConsignmentController::class, 'itemsForSale'])->name('consignments.items_for_sale');
    
    // Static resource routes
    Route::get ('consignments',        [ConsignmentController::class, 'index']) ->name('consignments.index');
    Route::get ('consignments/create', [ConsignmentController::class, 'create'])->name('consignments.create');
    Route::post('consignments',        [ConsignmentController::class, 'store']) ->name('consignments.store');

    // Parameterised routes
    Route::get   ('consignments/{id}',                                        [ConsignmentController::class, 'show'])        ->name('consignments.show');
    Route::get   ('consignments/{id}/edit',                                   [ConsignmentController::class, 'edit'])        ->name('consignments.edit');
    Route::put   ('consignments/{id}',                                        [ConsignmentController::class, 'update'])      ->name('consignments.update');
    Route::delete('consignments/{id}',                                        [ConsignmentController::class, 'destroy'])     ->name('consignments.destroy');
    Route::get   ('consignments/{id}/print',                                  [ConsignmentController::class, 'print'])       ->name('consignments.print');
    Route::get   ('consignments/{id}/export-excel',                           [ConsignmentController::class, 'exportExcel']) ->name('consignments.export_excel');
    Route::get   ('consignments/{id}/barcodes',                               [ConsignmentController::class, 'printBarcodes'])->name('consignments.print_barcodes');
    Route::post  ('consignments/{consignmentId}/return-item/{itemId}',        [ConsignmentController::class, 'returnItem'])  ->name('consignments.return-item');
    Route::post ('consignments/{consignmentId}/return-all',    [ConsignmentController::class, 'returnAll']) ->name('consignments.return-all');
});