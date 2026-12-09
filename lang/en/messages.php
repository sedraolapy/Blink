<?php

return [
    'validation_failed' => 'Validation failed.',
    'invalid_credentials' => 'Invalid email or password.',
    'too_many_attempts' => 'Too many login attempts. Please try again later.',
    'login_success' => 'Logged in successfully.',
    'logout_success' => 'Logged out successfully.',
    'customers_retrieved' => 'Customers retrieved successfully.',
    'customer_retrieved' => 'Customer retrieved successfully.',
    'customer_created' => 'Customer created successfully.',
    'customer_updated' => 'Customer updated successfully.',
    'auth_user_retrieved' => 'Authenticated user retrieved successfully.',
    'flex_billboards_retrieved' => 'Flex billboards retrieved successfully.',
    'flex_billboard_retrieved' => 'Flex billboard details retrieved successfully.',
    'advertising_periods_retrieved' => 'Advertising periods retrieved successfully.',
    'governorates_retrieved' => 'Governorates retrieved successfully.',
    'electronic' => [
        'index_success' => 'Electronic screens and networks retrieved successfully.',
        'screen_retrieved' => 'Electronic screen details retrieved successfully.',
        'network_retrieved' => 'Electronic screen network details retrieved successfully.',
    ],
    'outdoor' => [
        'index_success' => 'Outdoor assets retrieved successfully.',
        'show_success' => 'Outdoor asset details retrieved successfully.',
    ],
    'bookings_success' => 'Customer bookings retrieved successfully.',
    'map' => [
        'index_success' => 'Map data retrieved successfully.',
    ],
    'periods_retrieved' => 'Flex booking periods retrieved successfully.',
    'flex_booking' => [
        'periods_retrieved' => 'Flex booking periods retrieved successfully.',
        'available_assets_retrieved' => 'Available flex billboards retrieved successfully.',
        'saved' => 'Flex booking saved successfully.',
        'customer_mismatch' => 'The selected customer does not match the booking customer.',
        'already_exists' => 'A flex booking already exists for this booking.',
        'assets_not_available' => 'One or more selected flex billboards are no longer available for the selected period.',
        'updated' => 'Flex booking updated successfully.',
        'duplicate_assets' => 'The same flex billboard cannot be selected more than once within the same period.',
        'show' => 'Flex booking retrieved successfully.',
        'assets_must_match_across_periods' => 'Flex billboards must be the same across all selected periods.',
    ],

    'booking' => [
        'updated' => 'Booking updated successfully.',
        'show' => 'Booking retrieved successfully.',
        'orders_updated' => 'Order status updated successfully.',
    ],

    'electronic_booking_options' => [
        'assets_success' => 'Electronic screen options retrieved successfully.',
    ],

    'electronic_booking' => [
        'store_success' => 'Electronic screen booking saved successfully.',
        'update_success' => 'Electronic screen booking updated successfully.',
        'show' => 'Electronic booking details retrieved successfully.',

    ],

    'not_found' => 'The requested resource was not found.',
    'forbidden' => 'You do not have permission to perform this action.',

    'external_booking' => [
        'available_assets_retrieved' =>'Outdoor booking options retrieved successfully.',
        'saved' => 'Outdoor booking saved successfully.',
        'show' => 'Outdoor booking details retrieved successfully.',
        'updated' => 'Outdoor booking updated successfully.',
    ],

    'working_year_required' => 'The working year is required.',
    'working_year_not_available' => 'The selected working year is not available for booking.',
    'working_year_not_initialized' => 'The working year has not been initialized.',
    'working_year_read_only' => 'Past working years are read-only.',

    'quotation' => [
        'show' => 'Quotation retrieved successfully.',
        'issue' => 'Quotation issued successfully.',
    ],

    'contract' => [
        'already_exists' => 'A contract has already been uploaded for this booking.',
        'uploaded' => 'Contract uploaded successfully.',
        'show' => 'Contract retrieved successfully.',
        'not_uploaded' => 'No contract has been uploaded yet.',
        'updated' => 'Contract updated successfully.',
    ],

    'dashboard' => [
        'index_success' => 'Dashboard statistics retrieved successfully.',
        'top_requested_assets_success' => 'Top requested assets retrieved successfully.',
    ],

    'flex_orders' => [
        'candidates_retrieved' => 'Flex order candidates retrieved successfully.',
        'pdf_template_pending' => 'Flex order issuance is currently unavailable until the official PDF template is ready.',
    ],


    'electronic_orders' => [
        'customers_retrieved' => 'Electronic order customers retrieved successfully.',
        'periods_retrieved' => 'Electronic order periods retrieved successfully.',
        'candidates_retrieved' => 'Eligible screens and networks for electronic operation orders retrieved successfully.',
    ],


    'outdoor_orders' => [
        'customers_retrieved' => 'Outdoor order customers retrieved successfully.',
        'periods_retrieved' => 'Outdoor order periods retrieved successfully.',
        'candidates_retrieved' => 'Outdoor order candidates retrieved successfully.',
    ],


    'unauthenticated' => 'Unauthenticated.',
    'campaign_report_period_not_available' =>'Reports are currently unavailable outside the reporting period.',

    'campaign_start_report' => [
        'retrieved' => 'Campaign start report retrieved successfully.',
        'not_available' => 'Campaign start report is not currently available.',
    ],

    'campaign_route_report' => [
        'retrieved' => 'Campaign route report retrieved successfully.',
    ],

    'campaign_sales_report' => [
        'retrieved' => 'Campaign sales report retrieved successfully.',
    ],

    'notifications' => [
        'retrieved' => 'Notifications retrieved successfully.',
        'read_status_updated' => 'Notification read status updated successfully.',
        'deleted' => 'Notifications deleted successfully.',
    ],

    'institution_flex_report' => [
        'groups_retrieved' => 'Flex institution groups retrieved successfully.',
        'invalid_group_region' => 'The selected institution has no billboards in the chosen region.',
        'retrieved' => 'Flex institution report retrieved successfully.',
    ],

    'institution_electronic_report' => [
        'retrieved' => 'Institution electronic report retrieved successfully.',
    ],

    'institution_outdoor_report' => [
        'retrieved' => 'Institution outdoor report retrieved successfully.',
    ],

    'customer_contracts_export' => [
        'no_contracts_found' => 'No matching contracts found.',
        'permission_denied' => 'Permission denied.',
        'unexpected_error' => 'An unexpected error occurred while exporting contracts.',
    ],

];
