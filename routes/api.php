<?php

use App\Http\Controllers\API\AdvertisingPeriod\AdvertisingPeriodController;
use App\Http\Controllers\API\Auth\LoginController;
use App\Http\Controllers\API\Booking\BookingController;
use App\Http\Controllers\Api\Booking\ElectronicBooking\BookingOptions\ElectronicBookingOptionsController;
use App\Http\Controllers\API\Booking\ElectronicBooking\ElectronicBookingController;
use App\Http\Controllers\API\Booking\ExternalBooking\ExternalBookingController;
use App\Http\Controllers\Api\Booking\FlexBooking\BookingOptions\FlexBookingOptionsController;
use App\Http\Controllers\Api\Booking\FlexBooking\FlexBookingController;
use App\Http\Controllers\API\Contract\ContractController;
use App\Http\Controllers\API\Customer\CustomerController;
use App\Http\Controllers\API\Dashboard\DashboardController;
use App\Http\Controllers\API\Electronic\ElectronicController;
use App\Http\Controllers\API\FlexBillboard\FlexController;
use App\Http\Controllers\Api\Governorate\GovernorateController;
use App\Http\Controllers\Api\Map\MapController;
use App\Http\Controllers\API\Notification\NotificationController;
use App\Http\Controllers\API\Orders\Electronic\ElectronicOrderController;
use App\Http\Controllers\API\Orders\Flex\FlexOrderController;
use App\Http\Controllers\API\Orders\Outdoor\OutdoorOrderController;
use App\Http\Controllers\API\Outdoor\OutdoorController;
use App\Http\Controllers\API\Quotation\QuotationController;
use App\Http\Controllers\API\Reports\CampaignRouteReportController;
use App\Http\Controllers\API\Reports\CampaignSalesReportController;
use App\Http\Controllers\API\Reports\CampaignStartReportController;
use App\Http\Controllers\API\Reports\InstitutionElectronicReportController;
use App\Http\Controllers\API\Reports\InstitutionFlexReportController;
use App\Http\Controllers\API\Reports\InstitutionOutdoorReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('localization')->group(function () {
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [LoginController::class, 'me']);
        Route::post('/logout', [LoginController::class, 'logout']);

        // Customers
        Route::apiResource('customers', CustomerController::class)->only(['store', 'update']);

        Route::get('/governorates', [GovernorateController::class, 'index']);
        Route::get('/map', [MapController::class, 'index']);

        // Notifications
        Route::get('/notifications', [NotificationController::class,'index']);
        Route::patch('/notifications/read-status', [NotificationController::class,'updateReadStatus']);
        Route::delete('/notifications', [NotificationController::class,'destroy']);

        Route::middleware('working.year')->group(function () {
            // Customers
            Route::apiResource('customers', CustomerController::class)->only(['index', 'show']);
            Route::get('/customers/{id}/bookings',[CustomerController::class, 'bookings']);
            Route::get('/customers/{customer_id}/contracts/export',[CustomerController::class, 'exportContracts']);

            // Advertising periods
            Route::get('/periods',[AdvertisingPeriodController::class, 'index']);

            // Flex assets
            Route::get('/flex', [FlexController::class, 'index']);
            Route::get('/flex/{id}', [FlexController::class, 'show']);

            // Electronic assets
            Route::get('/electronic',[ElectronicController::class, 'index']);
            Route::get('/electronic/screens/{id}',[ElectronicController::class, 'showScreen']);
            Route::get('/electronic/networks/{id}',[ElectronicController::class, 'showNetwork']);

            // Outdoor assets
            Route::prefix('outdoor')->group(function () {
                Route::get('/murals',[OutdoorController::class, 'murals']);
                Route::get('/rooftops',[OutdoorController::class, 'rooftops']);
                Route::get('/tunnels',[OutdoorController::class, 'tunnels']);
                Route::get('/bridges',[OutdoorController::class, 'bridges']);
                Route::get('/unipoles',[OutdoorController::class, 'unipoles']);
                Route::get('/{id}',[OutdoorController::class, 'show']);
            });

            // Bookings
            Route::get('/bookings/{bookingId}',[BookingController::class, 'show']);

            // Flex bookings
            Route::get('/booking-options/flex/periods',[FlexBookingOptionsController::class, 'periods']);
            Route::post('/assets-available/flex/options-booking',[FlexBookingOptionsController::class, 'availableAssets']);
            Route::get('/bookings/{bookingId}/flex',[FlexBookingController::class, 'show']);

            // Electronic bookings
            Route::get('/booking-options/electronic/assets',[ElectronicBookingOptionsController::class, 'assets']);
            Route::get('/bookings/{booking_id}/electronic',[ElectronicBookingController::class, 'show']);

            // Outdoor bookings
            Route::post('/booking-options/outdoor/available-assets',[ExternalBookingController::class, 'availableAssets']);
            Route::get('/bookings/{booking_id}/outdoor/{type}',[ExternalBookingController::class, 'show']);

            // Quotation
            Route::get('/bookings/{bookingId}/quotation',[QuotationController::class, 'show']);

            // Contract
            Route::get('/bookings/{bookingId}/contract',[ContractController::class, 'show']);

            // Dashboard
            Route::get('/dashboard', [DashboardController::class, 'index']);
            Route::get('/dashboard/top-requested-assets',[DashboardController::class, 'topRequestedAssets']);

            // Flex orders
            Route::get('/orders/flex/candidates',[FlexOrderController::class, 'candidates']);

            // Electronic orders
            Route::get('/orders/electronic/customers',[ElectronicOrderController::class, 'customers']);
            Route::get('/orders/electronic/customers/{customer_id}/periods',[ElectronicOrderController::class, 'periods']);
            Route::get('/orders/electronic/candidates',[ElectronicOrderController::class, 'candidates']);

            // Outdoor orders
            Route::get('/orders/outdoor/customers',[OutdoorOrderController::class, 'customers']);
            Route::get('/orders/outdoor/customers/{customer_id}/periods',[OutdoorOrderController::class, 'periods']);
            Route::get('/orders/outdoor/candidates',[OutdoorOrderController::class, 'candidates']);

            // Institution Flex Reports
            Route::get('/reports/institution/flex/groups',[InstitutionFlexReportController::class, 'groups']);
            Route::get('/reports/institution/flex',[InstitutionFlexReportController::class, 'index']);
            Route::get('/reports/institution/flex/export',[InstitutionFlexReportController::class, 'export']);

            // Institution Electronic Report
            Route::get('/reports/institution/electronic',[InstitutionElectronicReportController::class, 'index']);
            Route::get('/reports/institution/electronic/export',[InstitutionElectronicReportController::class, 'export']);

            // Institution Outdoor Report
            Route::get('/reports/institution/outdoor',[InstitutionOutdoorReportController::class, 'index']);
            Route::get('/reports/institution/outdoor/export',[InstitutionOutdoorReportController::class, 'export']);

            Route::prefix('reports')->middleware('campaign.report.period')->group(function ()
            {
                // Campaign Start Report
                Route::get('/campaign-start',[CampaignStartReportController::class, 'index']);
                Route::get('/campaign-start/export',[CampaignStartReportController::class, 'export']);

                // Campaign Route Report
                Route::get('/campaign-route',[CampaignRouteReportController::class, 'index']);
                Route::get('/campaign-route/export',[CampaignRouteReportController::class, 'export']);

                // Campaign Sales Report
                Route::get('/campaign-sales',[CampaignSalesReportController::class, 'index']);
                Route::get('/campaign-sales/export',[CampaignSalesReportController::class, 'export']);
            });

            Route::middleware('working.year.writable')->group(function () {
                // Bookings
                Route::patch('/bookings/{booking}',[BookingController::class, 'updateAdvertiserType']);
                Route::patch('/bookings/{bookingId}/orders',[BookingController::class, 'updateOrders']);

                // Flex bookings
                Route::post('/bookings/flex',[FlexBookingController::class, 'store']);
                Route::put('/bookings/{bookingId}/flex',[FlexBookingController::class, 'update']);

                // Electronic bookings
                Route::post('/bookings/electronic',[ElectronicBookingController::class, 'store']);
                Route::put('/bookings/{booking_id}/electronic',[ElectronicBookingController::class, 'update']);

                // Outdoor bookings
                Route::post('/bookings/outdoor',[ExternalBookingController::class, 'store']);
                Route::put('/bookings/{booking_id}/outdoor/{type}',[ExternalBookingController::class, 'update']);

                // Qoutation
                Route::post('/bookings/{bookingId}/quotation/issue',[QuotationController::class, 'issue']);

                // Contract
                Route::post('/bookings/{bookingId}/contract',[ContractController::class, 'store']);
                Route::put('/bookings/{bookingId}/contract',[ContractController::class, 'update']);

                // Flex orders
                Route::post('/orders/flex/issue', [FlexOrderController::class, 'issue']);

                // Electronic orders
                Route::post('/orders/electronic/issue',[ElectronicOrderController::class, 'issue']);

                // Outdoor orders
                Route::post('/orders/outdoor/issue',[OutdoorOrderController::class, 'issue']);

            });
        });
    });
});
