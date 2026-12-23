<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'catalog'])->name('home');
// Proxy gambar QR (masking domain backend). Publik — pelanggan WA belum login.
Route::get('/qr/{token}', [StorefrontController::class, 'qrImage'])->name('qr.image');
Route::get('/catalog', [StorefrontController::class, 'catalog'])->name('catalog');
Route::get('/products/{slug}', [StorefrontController::class, 'product'])->name('products.show');
Route::get('/cart', [StorefrontController::class, 'cart'])->name('cart');
Route::post('/cart/items', [StorefrontController::class, 'addToCart'])->name('cart.items.store');
Route::put('/cart/items/{id}', [StorefrontController::class, 'updateCartItem'])->name('cart.items.update');
Route::delete('/cart/items/{id}', [StorefrontController::class, 'destroyCartItem'])->name('cart.items.destroy');
Route::get('/checkout', [StorefrontController::class, 'checkout'])->name('checkout');
Route::get('/checkout/data', [StorefrontController::class, 'checkoutData'])->name('checkout.data');
Route::post('/checkout', [StorefrontController::class, 'placeOrder'])->name('checkout.place-order');
Route::get('/login', [StorefrontController::class, 'login'])->name('login');
Route::post('/login', [StorefrontController::class, 'authenticate'])->name('login.store');
Route::get('/register', [StorefrontController::class, 'register'])->name('register');
Route::post('/register', [StorefrontController::class, 'storeRegistration'])->name('register.store');
Route::get('/lupa-password', [StorefrontController::class, 'forgotPassword'])->name('password.forgot');
Route::post('/lupa-password', [StorefrontController::class, 'sendForgotPasswordOtp'])->name('password.forgot.send');
Route::get('/reset-password', [StorefrontController::class, 'resetPassword'])->name('password.reset');
Route::post('/reset-password', [StorefrontController::class, 'updateResetPassword'])->name('password.reset.update');
Route::post('/logout', [StorefrontController::class, 'logout'])->name('logout');
Route::get('/profile', [StorefrontController::class, 'profile'])->name('profile');
Route::put('/profile', [StorefrontController::class, 'updateProfile'])->name('profile.update');
Route::get('/addresses', [StorefrontController::class, 'addresses'])->name('addresses');
Route::get('/addresses/destination-search', [StorefrontController::class, 'searchAddressDestinations'])->name('addresses.destination-search');
Route::get('/addresses/{id}/detail', [StorefrontController::class, 'addressDetail'])->name('addresses.detail');
Route::post('/addresses/save', [StorefrontController::class, 'saveAddress'])->name('addresses.save');
Route::post('/addresses', [StorefrontController::class, 'storeAddress'])->name('addresses.store');
Route::put('/addresses/{id}', [StorefrontController::class, 'updateAddress'])->name('addresses.update');
Route::post('/addresses/{id}/primary', [StorefrontController::class, 'makePrimaryAddress'])->name('addresses.primary');
Route::delete('/addresses/{id}', [StorefrontController::class, 'destroyAddress'])->name('addresses.destroy');
Route::get('/orders', [StorefrontController::class, 'orders'])->name('customer.orders');
Route::get('/orders/{code}', [StorefrontController::class, 'orderDetail'])->name('customer.orders.show');
Route::post('/orders/{code}/qris', [StorefrontController::class, 'orderQris'])->name('customer.orders.qris');
Route::get('/orders/{code}/qris/status', [StorefrontController::class, 'orderQrisStatus'])->name('customer.orders.qris-status');
Route::post('/orders/{code}/cancel', [StorefrontController::class, 'cancelOrder'])->name('customer.orders.cancel');
Route::post('/orders/{code}/complete', [StorefrontController::class, 'completeOrder'])->name('customer.orders.complete');

if (config('features.reseller')) {
    Route::get('/reseller', [StorefrontController::class, 'reseller'])->name('reseller.dashboard');
    Route::post('/reseller/register', [StorefrontController::class, 'registerAsReseller'])->name('reseller.register');
    Route::post('/reseller/withdrawals', [StorefrontController::class, 'requestResellerWithdrawal'])->name('reseller.withdrawals.store');
}

Route::prefix('admin')->group(function (): void {
    Route::get('/login', [AdminController::class, 'login'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'authenticate'])->name('admin.login.store');
});

Route::prefix('admin')->middleware('admin.session')->group(function (): void {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/accounting', [AdminController::class, 'accounting'])->name('admin.accounting');
    Route::get('/accounting/export', [AdminController::class, 'accountingExport'])->name('admin.accounting.export');
    Route::get('/reports/trend', [AdminController::class, 'reportTrend'])->name('admin.reports.trend');
    Route::get('/ai-assistant', [AdminController::class, 'aiAssistant'])->name('admin.ai-assistant');
    Route::post('/ai-assistant/ask', [AdminController::class, 'aiAssistantAsk'])->name('admin.ai-assistant.ask');
    Route::get('/reports/products', [AdminController::class, 'reportProducts'])->name('admin.reports.products');
    Route::get('/reports/products/export', [AdminController::class, 'reportProductsExport'])->name('admin.reports.products.export');
    Route::get('/reports/shipping', [AdminController::class, 'reportShipping'])->name('admin.reports.shipping');
    Route::get('/reports/stock', [AdminController::class, 'reportStock'])->name('admin.reports.stock');
    Route::get('/reports/customers', [AdminController::class, 'reportCustomers'])->name('admin.reports.customers');
    Route::get('/reports/customers/export', [AdminController::class, 'reportCustomersExport'])->name('admin.reports.customers.export');
    if (config('features.reseller')) {
        Route::get('/reports/resellers', [AdminController::class, 'reportResellers'])->name('admin.reports.resellers');
    }
    Route::get('/reports/whatsapp', [AdminController::class, 'reportWhatsapp'])->name('admin.reports.whatsapp');
    Route::get('/rajaongkir-balance', [AdminController::class, 'rajaOngkirBalance'])->name('admin.rajaongkir-balance');
    Route::post('/rajaongkir-balance/topups', [AdminController::class, 'storeRajaOngkirTopup'])->name('admin.rajaongkir-balance.store-topup');
    Route::post('/rajaongkir-balance/topups/{id}/delete', [AdminController::class, 'destroyRajaOngkirTopup'])->name('admin.rajaongkir-balance.destroy-topup');
    Route::post('/rajaongkir-balance/sync-qris', [AdminController::class, 'syncRajaOngkirQris'])->name('admin.rajaongkir-balance.sync-qris');
    Route::get('/push-subscriptions/public-key', [AdminController::class, 'pushPublicKey'])->name('admin.push-subscriptions.public-key');
    Route::post('/push-subscriptions', [AdminController::class, 'storePushSubscription'])->name('admin.push-subscriptions.store');
    Route::delete('/push-subscriptions', [AdminController::class, 'destroyPushSubscription'])->name('admin.push-subscriptions.destroy');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('/accounts', [AdminController::class, 'accounts'])->name('admin.accounts.index');
    Route::get('/accounts/create', [AdminController::class, 'createAccount'])->name('admin.accounts.create');
    Route::post('/accounts', [AdminController::class, 'storeAccount'])->name('admin.accounts.store');
    Route::get('/accounts/{id}', [AdminController::class, 'showAccount'])->name('admin.accounts.show');
    Route::get('/accounts/{id}/edit', [AdminController::class, 'editAccount'])->name('admin.accounts.edit');
    Route::put('/accounts/{id}', [AdminController::class, 'updateAccount'])->name('admin.accounts.update');
    Route::delete('/accounts/{id}', [AdminController::class, 'destroyAccount'])->name('admin.accounts.destroy');
    Route::get('/customers', [AdminController::class, 'customers'])->name('admin.customers.index');
    Route::post('/customers/bulk-delete', [AdminController::class, 'bulkDestroyCustomers'])->name('admin.customers.bulk-delete');
    Route::post('/customers/bulk-block', [AdminController::class, 'bulkBlockCustomers'])->name('admin.customers.bulk-block');
    Route::get('/customers/create', [AdminController::class, 'createCustomer'])->name('admin.customers.create');
    Route::post('/customers', [AdminController::class, 'storeCustomer'])->name('admin.customers.store');
    Route::get('/customers/{code}', [AdminController::class, 'showCustomer'])->name('admin.customers.show');
    Route::get('/customers/{code}/edit', [AdminController::class, 'editCustomer'])->name('admin.customers.edit');
    Route::put('/customers/{code}', [AdminController::class, 'updateCustomer'])->name('admin.customers.update');
    Route::delete('/customers/{code}', [AdminController::class, 'destroyCustomer'])->name('admin.customers.destroy');
    Route::post('/customers/{code}/block', [AdminController::class, 'blockCustomer'])->name('admin.customers.block');
    Route::post('/customers/{code}/unblock', [AdminController::class, 'unblockCustomer'])->name('admin.customers.unblock');
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products.index');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/products/{sku}', [AdminController::class, 'showProduct'])->name('admin.products.show');
    Route::get('/products/{sku}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/products/{sku}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{sku}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders.index');
    Route::post('/orders/schedule-pickup-bulk', [AdminController::class, 'schedulePickupBulk'])->name('admin.orders.schedule-pickup-bulk');
    Route::post('/orders/mark-shipped-bulk', [AdminController::class, 'markShippedBulk'])->name('admin.orders.mark-shipped-bulk');
    Route::post('/orders/print-labels-bulk', [AdminController::class, 'printLabelsBulk'])->name('admin.orders.print-labels-bulk');
    Route::get('/orders/export', [AdminController::class, 'exportOrders'])->name('admin.orders.export');
    Route::get('/orders/{code}', [AdminController::class, 'showOrder'])->name('admin.orders.show');
    Route::post('/orders/{code}/validate-payment', [AdminController::class, 'validatePayment'])->name('admin.orders.validate-payment');
    Route::post('/orders/{code}/retry-booking', [AdminController::class, 'retryBooking'])->name('admin.orders.retry-booking');
    Route::post('/orders/{code}/recipient', [AdminController::class, 'updateRecipient'])->name('admin.orders.update-recipient');
    Route::post('/orders/{code}/cancel', [AdminController::class, 'cancelOrder'])->name('admin.orders.cancel');
    Route::post('/orders/{code}/reject-cancellation', [AdminController::class, 'rejectOrderCancellation'])->name('admin.orders.reject-cancellation');
    Route::post('/orders/{code}/process-shipment', [AdminController::class, 'processShipment'])->name('admin.orders.process-shipment');
    Route::post('/orders/{code}/schedule-pickup', [AdminController::class, 'schedulePickup'])->name('admin.orders.schedule-pickup');
    Route::get('/orders/{code}/label', [AdminController::class, 'orderLabel'])->name('admin.orders.label');
    Route::get('/orders/{code}/label-diy', [AdminController::class, 'orderLabelDiy'])->name('admin.orders.label-diy');
    Route::post('/orders/{code}/complete', [AdminController::class, 'completeOrder'])->name('admin.orders.complete');
    Route::post('/orders/{code}/sync-tracking', [AdminController::class, 'syncOrderTracking'])->name('admin.orders.sync-tracking');
    Route::post('/orders/{code}/restore', [AdminController::class, 'restoreOrder'])->name('admin.orders.restore');
    Route::get('/qris', [AdminController::class, 'qris'])->name('admin.qris.index');
    Route::post('/qris/upload', [AdminController::class, 'qrisUpload'])->name('admin.qris.upload');
    Route::post('/qris/{id}/activate', [AdminController::class, 'qrisActivate'])->name('admin.qris.activate');
    Route::delete('/qris/{id}', [AdminController::class, 'qrisDelete'])->name('admin.qris.delete');
    Route::get('/shipments', [AdminController::class, 'shipments'])->name('admin.shipments.index');
    Route::get('/shipments/settings', [AdminController::class, 'shipmentSettings'])->name('admin.shipments.settings');
    Route::get('/shipments/settings/destination-search', [AdminController::class, 'searchShipmentDestinations'])->name('admin.shipments.settings.destination-search');
    Route::put('/shipments/settings', [AdminController::class, 'updateShipmentSettings'])->name('admin.shipments.settings.update');
    Route::get('/shipments/{code}', [AdminController::class, 'showShipment'])->name('admin.shipments.show');
    Route::get('/payments/settings', [AdminController::class, 'paymentSettings'])->name('admin.payments.settings');
    Route::post('/payments/accounts', [AdminController::class, 'storePaymentAccount'])->name('admin.payments.accounts.store');
    Route::put('/payments/accounts/{id}', [AdminController::class, 'updatePaymentAccount'])->name('admin.payments.accounts.update');
    Route::delete('/payments/accounts/{id}', [AdminController::class, 'deletePaymentAccount'])->name('admin.payments.accounts.destroy');
    Route::put('/payments/store-settings', [AdminController::class, 'updateStoreSettings'])->name('admin.payments.store-settings.update');
    Route::post('/store-status/toggle', [AdminController::class, 'toggleStoreStatus'])->name('admin.store-status.toggle');

    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories.index');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('admin.categories.destroy');

    if (config('features.reseller')) {
        Route::get('/resellers', [AdminController::class, 'resellers'])->name('admin.resellers.index');
        Route::get('/resellers/{id}', [AdminController::class, 'showReseller'])->name('admin.resellers.show');
        Route::post('/resellers/{id}/approve', [AdminController::class, 'approveReseller'])->name('admin.resellers.approve');
        Route::post('/resellers/{id}/reject', [AdminController::class, 'rejectReseller'])->name('admin.resellers.reject');
        Route::post('/resellers/{id}/suspend', [AdminController::class, 'suspendReseller'])->name('admin.resellers.suspend');
        Route::post('/resellers/{id}/reactivate', [AdminController::class, 'reactivateReseller'])->name('admin.resellers.reactivate');
        Route::put('/resellers/{id}/commission', [AdminController::class, 'updateResellerCommission'])->name('admin.resellers.commission.update');
        Route::get('/reseller-withdrawals', [AdminController::class, 'resellerWithdrawals'])->name('admin.reseller-withdrawals.index');
        Route::post('/reseller-withdrawals/{id}/approve', [AdminController::class, 'approveResellerWithdrawal'])->name('admin.reseller-withdrawals.approve');
        Route::post('/reseller-withdrawals/{id}/reject', [AdminController::class, 'rejectResellerWithdrawal'])->name('admin.reseller-withdrawals.reject');
    }
});
