<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\RoomingChartController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PublicBookingController;
use App\Http\Controllers\PublicPaymentController;
use App\Http\Controllers\GuestBillController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ServiceRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('book-room');
});

// Keep-alive ping for uptime monitors — no rate limiting, no DB
Route::get('/ping', function () {
    return response('pong', 200)->header('Content-Type', 'text/plain');
});

// Public booking routes (no authentication required)
Route::get('book-room', [PublicBookingController::class, 'showBookingForm'])->name('public.booking.form');
Route::post('book-room', [PublicBookingController::class, 'store'])->name('public.booking.store');
Route::post('check-availability', [PublicBookingController::class, 'checkAvailability'])->name('public.booking.check-availability');
Route::post('event-inquiry', [PublicBookingController::class, 'eventInquiry'])->name('public.event.inquiry');
Route::get('check-event-availability', [PublicBookingController::class, 'checkEventAvailability'])->name('public.event.check-availability');

// Public payment page (no auth required)
Route::get('pay/{bill}', [PublicPaymentController::class, 'show'])->name('public.payment.show');
Route::get('pay/{bill}/status', [PublicPaymentController::class, 'status'])->name('public.payment.status');
Route::post('pay/{bill}', [PublicPaymentController::class, 'upload'])->name('public.payment.upload');

Route::get('login', [AuthController::class, 'showLogin'])->name('login');

Route::post('login', [AuthController::class, 'login']);
Route::get('guest-login', [AuthController::class, 'showGuestLogin'])->name('guest.login');
Route::post('guest-login', [AuthController::class, 'guestLogin'])->name('guest.login.submit');
Route::post('logout', function (Illuminate\Http\Request $request) {
    if (auth()->guard('web')->check()) {
        auth()->guard('web')->logout();
        $redirectRoute = '/login';
    } elseif (auth()->guard('guest')->check()) {
        auth()->guard('guest')->logout();
        $redirectRoute = '/guest-login';
    } else {
        $redirectRoute = '/login';
    }

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect($redirectRoute)->with('success', 'You have been logged out successfully.');
})->name('logout');

// Guest Email Verification Routes (accessible without full authentication)
Route::middleware(['auth:guest'])->group(function () {
    Route::get('email/verify', [\App\Http\Controllers\Guest\EmailVerificationController::class, 'notice'])->name('guest.verification.notice');
    Route::post('email/resend', [\App\Http\Controllers\Guest\EmailVerificationController::class, 'resend'])->name('guest.verification.resend');
});
Route::get('email/verify/{token}', [\App\Http\Controllers\Guest\EmailVerificationController::class, 'verify'])->name('guest.verify-email');

Route::middleware(['multiauth'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Notifications API — available to all authenticated users
    Route::get('notifications/feed', [\App\Http\Controllers\NotificationController::class, 'feed'])->name('notifications.feed');
    Route::post('notifications/mark-read', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.mark-read');
    
    Route::middleware(['role:system_admin,admin,front_desk'])->group(function () {
        // Bookings - all staff can view/create; edit/update restricted to system_admin,admin below
        Route::resource('bookings', BookingController::class)->except(['edit', 'update']);

        // Quick Actions for Bookings
        Route::post('bookings/{booking}/confirm', [BookingController::class, 'confirmBooking'])->name('bookings.confirm');
        Route::post('bookings/{booking}/cancel', [BookingController::class, 'cancelBooking'])->name('bookings.cancel');

        // Guest search — staff only (returns PII)
        Route::get('search-guests', [PublicBookingController::class, 'searchGuests'])->name('public.booking.search-guests');

        // Bills - payment/verification actions for all staff
        Route::get('bills/service-requests/{booking}', [BillController::class, 'getServiceRequests'])->name('bills.service-requests');
        Route::get('bills/{bill}/receipt', [BillController::class, 'receipt'])->name('bills.receipt');
        Route::post('bills/{bill}/payment', [BillController::class, 'updatePayment'])->name('bills.payment');
        Route::post('bills/{bill}/verify-payment-proof', [BillController::class, 'verifyPaymentProof'])->name('bills.verify-payment-proof');
        Route::post('bills/{bill}/upload-payment-proof', [BillController::class, 'uploadPaymentProof'])->name('bills.upload-payment-proof');
        Route::post('bills/{bill}/payments', [BillController::class, 'addPayment'])->name('bills.payments.add');
        Route::post('bills/{bill}/payments/{paymentIndex}/verify', [BillController::class, 'verifyPayment'])->name('bills.payments.verify');
        // Bills read — all staff
        Route::get('bills', [BillController::class, 'index'])->name('bills.index');
        Route::get('bills/{bill}', [BillController::class, 'show'])->name('bills.show');

        // Guests — front desk can view/create/edit but not delete
        Route::resource('guests', GuestController::class)->except(['destroy']);
        Route::get('guests/{guest}/folio', [GuestController::class, 'folio'])->name('guests.folio');
        Route::get('guest-users', [GuestController::class, 'guestUsers'])->name('guests.users');
        Route::put('guest-users/{user}/credentials', [GuestController::class, 'updateCredentials'])->name('guests.update-credentials');

        // Rooming Chart — action routes for front_desk/system_admin only
        Route::post('rooming-chart/{booking}/check-in', [RoomingChartController::class, 'checkIn'])->name('rooming-chart.check-in');
        Route::post('rooming-chart/{booking}/check-out', [RoomingChartController::class, 'checkOut'])->name('rooming-chart.check-out');
        Route::post('rooming-chart/{booking}/update-status', [RoomingChartController::class, 'updateStatus'])->name('rooming-chart.update-status');
        Route::post('rooming-chart/{booking}/confirm', [RoomingChartController::class, 'confirmBooking'])->name('rooming-chart.confirm');
        Route::post('rooming-chart/{booking}/cancel', [RoomingChartController::class, 'cancelBooking'])->name('rooming-chart.cancel');
        Route::post('rooming-chart/{booking}/extend', [RoomingChartController::class, 'extendStay'])->name('rooming-chart.extend');
        Route::post('rooming-chart/{booking}/assign-room', [RoomingChartController::class, 'assignRoom'])->name('rooming-chart.assign-room');

        // Service Requests — index/show/status for front_desk, delete for system_admin below
        Route::get('admin/service-requests', [ServiceRequestController::class, 'index'])->name('service-requests.index');
        Route::get('admin/service-requests/create', [ServiceRequestController::class, 'create'])->name('service-requests.create');
        Route::post('admin/service-requests', [ServiceRequestController::class, 'store'])->name('service-requests.store');
        Route::get('admin/service-requests/{serviceRequest}', [ServiceRequestController::class, 'show'])->name('service-requests.show');
        Route::put('admin/service-requests/{serviceRequest}/status', [ServiceRequestController::class, 'updateStatus'])->name('service-requests.update-status');
    });

    Route::middleware(['role:system_admin,admin,front_desk'])->group(function () {
        // Reports — visible to admin and system_admin only (not front_desk)
        Route::middleware(['role:system_admin,admin'])->group(function () {
            Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
            Route::get('reports/bookings', [ReportController::class, 'bookings'])->name('reports.bookings');
            Route::get('reports/revenue', [ReportController::class, 'revenue'])->name('reports.revenue');
            Route::get('reports/occupancy', [ReportController::class, 'occupancy'])->name('reports.occupancy');
            Route::get('reports/rooms', [ReportController::class, 'rooms'])->name('reports.rooms');
        });

        // Rooming Chart — view-only for admin, full access for front_desk/system_admin
        Route::get('rooming-chart', [RoomingChartController::class, 'index'])->name('rooming-chart.index');
        Route::get('rooming-chart/{booking}/details', [RoomingChartController::class, 'bookingDetails'])->name('rooming-chart.booking-details');
    });

    Route::middleware(['role:system_admin,admin'])->group(function () {
        // Booking edit/update — system_admin and admin only (not front_desk)
        Route::get('bookings/{booking}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
        Route::put('bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');
        Route::patch('bookings/{booking}', [BookingController::class, 'update']);

        // Guest delete — admin only
        Route::delete('guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');
        Route::delete('guest-users/{user}', [GuestController::class, 'deleteUser'])->name('guests.delete-user');

        // Payment entry delete — admin only
        Route::delete('bills/{bill}/payments/{paymentIndex}', [BillController::class, 'deletePayment'])->name('bills.payments.delete');

        // Bills full CRUD — system_admin only
        Route::resource('bills', BillController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);

        // Service Requests delete — system_admin only
        Route::delete('admin/service-requests/{serviceRequest}', [ServiceRequestController::class, 'destroy'])->name('service-requests.destroy');

        // Services & Amenities Catalog (consolidated management)
        Route::resource('services', \App\Http\Controllers\ServiceController::class)->except(['show']);
        Route::post('services/{service}/toggle-status', [\App\Http\Controllers\ServiceController::class, 'toggleStatus'])->name('services.toggle-status');

        // Rooms Management
        Route::resource('rooms', RoomController::class);
        Route::get('rooms-blocking', [RoomController::class, 'blockingIndex'])->name('rooms.blocking.index');
        Route::get('rooms/{room}/block-form', [RoomController::class, 'blockingCreate'])->name('rooms.blocking.create');
        Route::get('blocked-rooms', [RoomController::class, 'blockedRooms'])->name('rooms.blocked');
        Route::post('rooms/{room}/block', [RoomController::class, 'block'])->name('rooms.block');
        Route::post('rooms/{room}/unblock', [RoomController::class, 'unblock'])->name('rooms.unblock');

        // Amenity & Service catalog management (within Room Management)
        Route::post('rooms-catalog/amenities', [RoomController::class, 'storeAmenity'])->name('rooms.amenities.store');
        Route::put('rooms-catalog/amenities/{amenity}', [RoomController::class, 'updateAmenity'])->name('rooms.amenities.update');
        Route::delete('rooms-catalog/amenities/{amenity}', [RoomController::class, 'destroyAmenity'])->name('rooms.amenities.destroy');
        Route::post('rooms-catalog/services', [RoomController::class, 'storeService'])->name('rooms.services.store');
        Route::put('rooms-catalog/services/{service}', [RoomController::class, 'updateService'])->name('rooms.services.update');
        Route::delete('rooms-catalog/services/{service}', [RoomController::class, 'destroyService'])->name('rooms.services.destroy');

        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('activity-logs/{activityLog}', [ActivityLogController::class, 'show'])->name('activity-logs.show');

        Route::prefix('admin/payment-settings')->name('admin.payment-settings.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PaymentSettingController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\PaymentSettingController::class, 'store'])->name('store');
            Route::put('/{paymentSetting}', [\App\Http\Controllers\Admin\PaymentSettingController::class, 'update'])->name('update');
            Route::delete('/{paymentSetting}', [\App\Http\Controllers\Admin\PaymentSettingController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('monitoring')->name('monitoring.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SystemMonitoringController::class, 'index'])->name('index');
            Route::get('/health-check', [\App\Http\Controllers\Admin\SystemMonitoringController::class, 'healthCheck'])->name('health-check');
            Route::get('/alerts', [\App\Http\Controllers\Admin\SystemMonitoringController::class, 'alerts'])->name('alerts');
            Route::post('/alerts/{alert}/acknowledge', [\App\Http\Controllers\Admin\SystemMonitoringController::class, 'acknowledgeAlert'])->name('alerts.acknowledge');
            Route::post('/alerts/{alert}/resolve', [\App\Http\Controllers\Admin\SystemMonitoringController::class, 'resolveAlert'])->name('alerts.resolve');
            Route::get('/email-logs', [\App\Http\Controllers\Admin\SystemMonitoringController::class, 'emailLogs'])->name('email-logs');
            Route::post('/email/test', [\App\Http\Controllers\Admin\SystemMonitoringController::class, 'testEmail'])->name('email.test');
            Route::get('/email/test', [\App\Http\Controllers\Admin\SystemMonitoringController::class, 'testEmailPage'])->name('email.test.page');
            Route::get('/database/optimize', [\App\Http\Controllers\Admin\SystemMonitoringController::class, 'databaseOptimizePage'])->name('database.optimize.page');
            Route::post('/database/optimize', [\App\Http\Controllers\Admin\SystemMonitoringController::class, 'optimizeDatabase'])->name('database.optimize');
        });

        Route::prefix('admin/users')->name('admin.users.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\UserController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('destroy');
            Route::post('/{user}/reset-password', [\App\Http\Controllers\Admin\UserController::class, 'resetPassword'])->name('reset-password');
        });
    });

    Route::middleware(['role:guest'])->group(function () {
        // Guest Bookings - Redirect index to dashboard, keep other routes
        Route::get('my-bookings', function() {
            return redirect()->route('dashboard');
        })->name('guest.bookings.index');
        Route::get('my-bookings/create', [\App\Http\Controllers\Guest\BookingController::class, 'create'])->name('guest.bookings.create');
        Route::post('my-bookings', [\App\Http\Controllers\Guest\BookingController::class, 'store'])->name('guest.bookings.store');
        Route::get('my-bookings/{booking}', [\App\Http\Controllers\Guest\BookingController::class, 'show'])->name('guest.bookings.show');
        Route::get('my-bookings/{booking}/edit', [\App\Http\Controllers\Guest\BookingController::class, 'edit'])->name('guest.bookings.edit');
        Route::put('my-bookings/{booking}', [\App\Http\Controllers\Guest\BookingController::class, 'update'])->name('guest.bookings.update');
        Route::post('my-bookings/{booking}/cancel', [\App\Http\Controllers\Guest\BookingController::class, 'cancel'])->name('guest.bookings.cancel');
        Route::post('my-bookings/check-availability', [\App\Http\Controllers\Guest\BookingController::class, 'checkAvailability'])->name('guest.bookings.check-availability');
        
        // Guest Bills
        Route::get('my-bills', [GuestBillController::class, 'myBills'])->name('guest.bills.index');
        Route::get('my-bills/{bill}', [GuestBillController::class, 'showBill'])->name('guest.bills.show');
        Route::get('my-bills/{bill}/receipt', [GuestBillController::class, 'receipt'])->name('guest.bills.receipt');
        Route::post('my-bills/{bill}/payment', [GuestBillController::class, 'makePayment'])->name('guest.bills.payment');
        Route::post('my-bills/{bill}/upload-payment-proof', [GuestBillController::class, 'uploadPaymentProof'])->name('guest.bills.upload-payment-proof');
        
        // Guest Service Requests
        Route::get('service-requests', [GuestBillController::class, 'serviceRequests'])->name('guest.service-requests.index');
        Route::get('service-requests/create', [GuestBillController::class, 'createServiceRequest'])->name('guest.service-requests.create');
        Route::post('service-requests', [GuestBillController::class, 'storeServiceRequest'])->name('guest.service-requests.store');
        
        // Guest Profile Management
        Route::get('profile', [\App\Http\Controllers\Guest\ProfileController::class, 'index'])->name('guest.profile.index');
        Route::get('profile/edit', [\App\Http\Controllers\Guest\ProfileController::class, 'edit'])->name('guest.profile.edit');
        Route::put('profile', [\App\Http\Controllers\Guest\ProfileController::class, 'update'])->name('guest.profile.update');
        Route::put('profile/password', [\App\Http\Controllers\Guest\ProfileController::class, 'updatePassword'])->name('guest.profile.password');
        
        // Checkout
        Route::get('checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::get('checkout/{booking}', [CheckoutController::class, 'show'])->name('checkout.show');
        Route::post('checkout/{booking}/process', [CheckoutController::class, 'process'])->name('checkout.process');
        Route::get('checkout/{booking}/receipt', [CheckoutController::class, 'receipt'])->name('checkout.receipt');
    });

}); // end multiauth group
