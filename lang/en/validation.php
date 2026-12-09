<?php

return [
    'required' => 'The :attribute field is required.',
    'email' => 'The :attribute must be a valid email address.',
    'string' => 'The :attribute must be a string.',
    'unique' => 'The :attribute has already been taken.',
    'array' => 'The :attribute must be an array.',
    'integer' => 'The :attribute must be an integer.',
    'distinct' => 'The :attribute field has a duplicate value.',
    'image' => 'The :attribute must be an image.',
    'mimes' => 'The :attribute must be a file of type: :values.',
    'date_format' => 'The :attribute does not match the format :format.',
    'in' => 'The selected :attribute is invalid.',
    'exists' => 'The selected :attribute is invalid.',
    'after_or_equal' => 'The :attribute must be after or equal to the start date.',
    'prohibited' => 'The :attribute field is prohibited.',
    'min' => [
        'numeric' => 'The :attribute must be at least :min.',
    ],

    'attributes' => [
        'email' => 'email',
        'password' => 'password',
        'customer_name' => 'customer name',
        'customer_name_ar' => 'customer name in Arabic',
        'customer_name_en' => 'customer name in English',
        'phone' => 'phone number',
        'search' => 'search',
        'status' => 'status',
        'governorate_id' => 'governorate',
        'period_id' => 'advertising period',
        'page' => 'page',
        'contract_status' => 'contract status',
        'subscription_type' => 'subscription type',
        'from_date' => 'from date',
        'to_date' => 'to date',
        'type' => 'asset type',
        'booking_id' => 'booking ID',
        'period_ids' => 'periods',
        'customer_id' => 'customer',
        'advertiser_type' => 'advertiser type',
        'designs' => 'designs',
        'design_name' => 'design name',
        'periods' => 'periods',
        'items' => 'billboards',
        'flex_id' => 'flex billboard',
        'is_gift' => 'gift',
        'has_dykes' => 'dykes',
        'start_date' => 'start date',
        'end_date' => 'end date',
        'screens' => 'screens',
        'screen' => 'screen',
        'networks' => 'networks',
        'network' => 'network',
        'slides' => 'slides',
        'slide_number' => 'slide number',
        'final_amount' => 'final amount after discount',
        'working_year' => 'working year',
        'contract_number' => 'contract number',
        'contract_images' => 'contract image',
        'contract_images.*' => 'contract image',
        'attachment_images' => 'attachment images',
        'attachment_images.*' => 'attachment image',
        'contract_image' => 'contract image',
        'attachment_image' => 'attachment image',
        'deleted_contract_image_ids' => 'deleted contract image IDs',
        'deleted_contract_image_id' => 'deleted contract image ID',
        'deleted_attachment_image_ids' => 'deleted attachment image IDs',
        'deleted_attachment_image_id' => 'deleted attachment image ID',
        'flex_order_type' => 'Flex order type',
        'selected_flex_ids' => 'selected Flex billboards',
        'selected_flex_id' => 'selected Flex billboard',
        'excluded_flex_ids' => 'excluded Flex billboards',
        'excluded_flex_id' => 'excluded Flex billboard',
        'issue_date' => 'issue date',
        'recipient' => 'recipient',
        'execution_deadline' => 'execution deadline',
        'notes' => 'notes',
        'outdoor_type' => 'outdoor asset type',
        'outdoor_period_id' => 'outdoor booking period',
        'selected_asset_ids' => 'selected outdoor assets',
        'selected_asset_id' => 'selected outdoor asset',
        'excluded_asset_ids' => 'excluded outdoor assets',
        'excluded_asset_id' => 'excluded outdoor asset',
        'outdoor_order_type' => 'outdoor order type',
        'governorate_ids' => 'governorates',
        'governorate_ids.*' => 'governorate',
        'notification_filter' => 'notification filter',
        'notification_per_page' => 'notifications per page',
        'notification_ids' => 'notification IDs',
        'notification_id' => 'notification ID',
        'notification_all' => 'all notifications option',
        'is_read' => 'read status',
        'region' => 'geographical region',
        'group_id' => 'institution group',
        'from' => 'start date',
        'to' => 'end date',
        'booked_label' => 'booked boards label',
        'remaining_label' => 'remaining boards label',
        'month' => 'report month',
        'order' => 'order type',
        'checked' => 'order status',
    ],

    'custom' => [
        'period_id' => [
            'required' => 'The :attribute field is required.',
            'integer' => 'The :attribute must be an integer.',
            'exists' => 'The selected :attribute does not exist.',
        ],
        'network_id' => [
            'same_area' => 'All screens within the network must belong to the same area.',
        ],

        'booking_id' => [
            'integer' => 'The :attribute must be an integer.',
            'exists' => 'The selected :attribute does not exist.',
        ],

        'type' => [
            'required' => 'The :attribute field is required.',
            'enum' => 'The selected :attribute is invalid.',
        ],

        'governorate_id' => [
            'required' => 'The :attribute field is required.',
            'integer' => 'The :attribute must be an integer.',
            'exists' => 'The selected :attribute does not exist.',
        ],

        'periods' => [
            'required' => 'The :attribute field is required.',
            'array' => 'The :attribute must be an array.',
            'min' => 'The :attribute must contain at least one period.',
        ],

        'period_start_date' => [
            'required' => 'The :attribute field is required.',
            'date' => 'The :attribute must be a valid date.',
        ],

        'period_end_date' => [
            'required' => 'The :attribute field is required.',
            'date' => 'The :attribute must be a valid date.',
            'after_or_equal' => 'The :attribute must be after or equal to the start date.',
        ],

        'search' => [
            'string' => 'The :attribute must be a string.',
            'max' => 'The :attribute may not be greater than 255 characters.',
        ],

        'external_type_already_exists' => 'This outdoor booking type already exists for this booking.',
        'design_name_not_found' => 'The selected design does not exist in the designs list.',
        'external_asset_already_booked' => 'One or more selected external assets are already booked for the selected period.',
        'external_type_periods_overlap' => 'Periods for the same external booking type must not overlap.',
        'external_periods_outside_working_year' => 'All outdoor booking period dates must be within the selected working year (:year).',
        'external_duplicate_asset_in_period' => 'The same outdoor asset cannot be selected more than once within the same period.',
    ],

    'electronic' => [
        'search' => [
            'string' => 'The search value must be a string.',
            'max' => 'The search value must not exceed 255 characters.',
        ],

        'governorate_id' => [
            'integer' => 'The selected governorate must be valid.',
            'exists' => 'The selected governorate does not exist.',
        ],

        'page' => [
            'integer' => 'The page number must be an integer.',
            'min' => 'The page number must be at least 1.',
        ],
    ],

    'outdoor' => [
        'search' => [
            'string' => 'The search value must be a string.',
            'max' => 'The search value must not exceed 255 characters.',
        ],

        'status' => [
            'enum' => 'The selected outdoor asset status is invalid.',
        ],

        'governorate_id' => [
            'integer' => 'The selected governorate must be valid.',
            'exists' => 'The selected governorate does not exist.',
        ],

        'page' => [
            'integer' => 'The page number must be an integer.',
            'min' => 'The page number must be at least 1.',
        ],
    ],

    'customer' => [
        'page' => [
            'integer' => 'The page number must be an integer.',
            'min' => 'The page number must be at least 1.',
        ],

        'search' => [
            'string' => 'The search value must be a string.',
            'max' => 'The search value must not exceed 255 characters.',
        ],

        'contract_status' => [
            'enum' => 'The selected contract status is invalid.',
        ],

        'subscription_type' => [
            'enum' => 'The selected subscription type is invalid.',
        ],

        'start_date' => [
            'after_or_equal' => 'The :attribute must be within the selected working year.',
            'before_or_equal' => 'The :attribute must be within the selected working year.',
        ],

        'end_date' => [
            'after_or_equal' => 'The :attribute must be after or equal to the start date.',
            'before_or_equal' => 'The :attribute must be within the selected working year.',
        ],

        'contract_images' => [
            'min' => 'At least one :attribute is required.',
        ],
    ],

    'customer_bookings' => [
        'page' => [
            'integer' => 'The page number must be an integer.',
            'min' => 'The page number must be at least 1.',
        ],

        'from_date' => [
            'date' => 'The from date must be a valid date.',
        ],

        'to_date' => [
            'date' => 'The to date must be a valid date.',
            'after_or_equal' => 'The to date must be after or equal to the from date.',
        ],
    ],

    'customer_contracts_export' => [
        'from_date' => [
            'date_format' => 'The from date must be in YYYY-MM-DD format.',
        ],

        'to_date' => [
            'date_format' => 'The to date must be in YYYY-MM-DD format.',
            'after_or_equal' => 'The to date must be after or equal to the from date.',
        ],
    ],

    'map' => [
        'search' => [
            'string' => 'The search value must be a string.',
            'max' => 'The search value must not exceed 255 characters.',
        ],

        'type' => [
            'in' => 'The selected asset type is invalid.',
        ],
    ],

    'booking_id' => 'booking ID',

    'electronic_assets' => [
        'governorate_id' => [
            'required' => 'The :attribute field is required.',
            'integer' => 'The :attribute must be an integer.',
            'exists' => 'The selected :attribute does not exist.',
        ],

        'search' => [
            'string' => 'The :attribute must be a string.',
            'max' => 'The :attribute may not be greater than 255 characters.',
        ],
    ],

    'electronic_booking' => [
        'advertiser_type' => [
            'required_without' =>
                'The :attribute field is required when creating a new booking.',
        ],

        'periods' => [
            'required' =>
                'At least one booking period is required.',

            'min' =>
                'At least one booking period is required.',

            'items_required' =>
                'At least one independent screen or network screen is required within the period.',

            'overlap' =>
                'The same screen cannot be booked in overlapping periods within the same request.',

            'outside_working_year' => 'All period dates must be within the selected working year (:year).',
        ],

        'end_date' => [
            'after_or_equal' =>
                'The :attribute must be after or equal to the start date.',
        ],

        'slides' => [
            'min' =>
                'At least one slide is required.',
            'duplicate' =>
                'The slide number cannot be repeated for the same screen.',
        ],

        'network_screens' => [
            'min' =>
                'At least one screen is required within the network.',
        ],

        'designs' => [
            'min' => 'At least one design must be added.',
        ],

        'design_name' => [
            'in' =>
                'The selected design does not exist in the designs list.',
            'required' => 'A design must be selected for each slide.',
        ],

        'customer_id' => [
            'booking_mismatch' =>
                'The selected customer does not match the customer associated with the booking.',
        ],

        'booking_id' => [
            'already_exists' =>
                'An electronic booking already exists for this booking.',
        ],


        'screens' => [
            'duplicate' =>
                'The same screen cannot be repeated within the same period.',

            'not_independent' =>
                'The selected screen is not an independent screen.',
        ],

        'networks' => [
            'screen_mismatch' =>
                'One of the selected screens does not belong to the selected network.',
            'all_screens_required' =>
                'All screens belonging to the selected network must be included.',
        ],

        'availability' => [
            'conflict' =>
                'One of the selected screens is already booked during the requested period.',
        ],
    ],

    'contract' => [
        'permissions' => [
            'create_denied' => 'You do not have permission to upload contracts.',
        ],

        'start_date' => [
            'within_working_year' =>
                'The start date must be within the selected working year.',
        ],

        'end_date' => [
            'after_or_equal' =>
                'The end date must be after or equal to the start date.',

            'within_working_year' =>
                'The end date must be within the selected working year.',
        ],

        'contract_images' => [
            'min' =>
                'At least one contract image is required.',
        ],
    ],

    'flex_orders' => [
        'required' => 'The :attribute field is required.',
        'integer' => 'The :attribute must be an integer.',
        'exists' => 'The selected :attribute does not exist.',
        'string' => 'The :attribute must be a string.',
        'in' => 'The selected :attribute is invalid.',
        'array' => 'The :attribute must be an array.',
        'selected_min' => 'At least one Flex billboard must be selected.',
        'distinct' => 'The :attribute field contains a duplicate value.',
        'present' => 'The :attribute field must be present, even if the array is empty.',
        'date_format' => 'The :attribute must match the date format :format.',
        'after_or_equal' => 'The :attribute must be after or equal to the issue date.',
        'selection_overlap' => 'The same Flex billboard cannot be both selected and excluded in the same order.',
        'invalid_selected' =>'The selected billboards contain one or more billboards that are not eligible for this order type.',
        'invalid_excluded' =>'The excluded billboards contain one or more billboards that are not eligible for exclusion from this order type.',
        'incomplete_selection' =>'All eligible billboards must be either selected or excluded before issuing the order.',
        'issue_date_outside_year' => 'The issue date must be within the selected working year.',
        'deadline_outside_year' => 'The execution deadline must be within the selected working year.',
        'period_range_missing' => 'Unable to determine the advertising period date range for one or more selected Flex billboards.',
        'deadline_outside_period' => 'The execution deadline must fall within the advertising period date range for all selected Flex billboards.',
    ],


    'electronic_orders' => [
        'empty_selection' => 'At least one independent screen or network must be selected to issue an operation order.',
        'invalid_screens' => 'The selected screens contain a screen that is not eligible for an operation order within the specified booking period.',
        'invalid_networks' => 'The selected networks contain an incomplete or ineligible network for an operation order.',
        'invalid_selection' => 'The operation order cannot be issued because the selected items are invalid or an operation order has already been issued for them.',
        'issue_date_outside_year' =>  'The operation order issue date must be within the selected working year.',
        'deadline_outside_year' => 'The operation order execution deadline must be within the selected working year.',
    ],

    'outdoor_orders' => [
        'required' => 'The :attribute field is required.',
        'invalid_type' => 'The selected outdoor asset type is invalid.',
        'integer' => 'The :attribute must be an integer.',
        'exists' => 'The selected :attribute does not exist.',
        'array' => 'The :attribute must be an array.',
        'selected_min' => 'At least one outdoor asset must be selected.',
        'distinct' => 'The :attribute field contains a duplicate value.',
        'present' => 'The :attribute field must be present, even if the array is empty.',
        'date_format' => 'The :attribute must match the date format :format.',
        'after_or_equal' => 'The :attribute must be after or equal to the issue date.',
        'string' => 'The :attribute must be a string.',
        'max' => 'The :attribute must not exceed :max characters.',
        'selection_overlap' =>'The same outdoor asset cannot be both selected and excluded in the same order.',
        'invalid_selected' => 'The selected assets contain an asset that is not eligible for an outdoor order or has already been issued.',
        'invalid_excluded' =>'The excluded assets contain an asset that is not eligible for exclusion from this order.',
        'design_required' => 'Every selected outdoor asset must have a design before issuing the order.',
        'issue_date_outside_year' => 'The order issue date must be within the selected working year.',
        'deadline_outside_year' => 'The execution deadline must be within the selected working year.',
        'deadline_outside_period' => 'The execution deadline must fall within the selected outdoor booking period.',
    ],

    'notifications' => [
        'filter' => [
            'in' => 'The selected :attribute is invalid.',
        ],

        'page' => [
            'integer' => 'The :attribute must be an integer.',
            'min' => 'The :attribute must be at least :min.',
        ],

        'per_page' => [
            'integer' => 'The :attribute must be an integer.',
            'min' => 'The :attribute must be at least :min.',
            'max' => 'The :attribute must not exceed :max.',
        ],

        'read_status' => [
            'ids_required' => 'The :attribute field is required.',
            'ids_prohibited' => 'The :attribute cannot be sent with the all option.',
            'ids_array' => 'The :attribute must be an array.',
            'ids_min' => 'At least one notification must be selected.',
            'ids_max' => 'You cannot select more than :max notifications.',
            'id_required' => 'The :attribute field is required.',
            'id_uuid' => 'The :attribute must be a valid UUID.',
            'id_distinct' => 'Duplicate notifications are not allowed.',
            'all_boolean' => 'The :attribute must be a boolean.',
            'all_accepted' => 'The :attribute must be true.',
            'is_read_required' => 'The :attribute field is required.',
            'is_read_boolean' => 'The :attribute must be true or false.',
            'is_read_accepted' => 'When selecting all notifications, :attribute must be true.',
        ],

        'delete' => [
            'ids_required' => 'The :attribute field is required.',
            'ids_array' => 'The :attribute must be an array.',
            'ids_min' => 'At least one notification must be selected.',
            'ids_max' => 'You cannot select more than :max notifications.',
            'id_required' => 'The :attribute field is required.',
            'id_uuid' => 'The :attribute must be a valid UUID.',
            'id_distinct' => 'Duplicate notifications are not allowed.',
            'not_found' => 'One or more notifications do not exist or do not belong to the authenticated user.',
        ],

    ],
];
