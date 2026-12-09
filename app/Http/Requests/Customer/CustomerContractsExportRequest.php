<?php

namespace App\Http\Requests\Customer;

use App\Enums\PermissionEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Http\Exceptions\HttpResponseException;

class CustomerContractsExportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            PermissionEnum::UPLOAD_CONTRACT->value
        ) ?? false;
    }

    public function rules(): array
    {
        return [
            'from_date' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'to_date' => [
                'nullable',
                'date_format:Y-m-d',
                Rule::when(
                    $this->filled('from_date'),
                    ['after_or_equal:from_date']
                ),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'from_date.date_format' =>
                __('validation.customer_contracts_export.from_date.date_format'),

            'to_date.date_format' =>
                __('validation.customer_contracts_export.to_date.date_format'),

            'to_date.after_or_equal' =>
                __('validation.customer_contracts_export.to_date.after_or_equal'),
        ];
    }

    public function attributes(): array
    {
        return [
            'from_date' => __('validation.attributes.from_date'),
            'to_date' => __('validation.attributes.to_date'),
        ];
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(
            response()->json([
                'message' => __('messages.customer_contracts_export.permission_denied'),
            ], 403)
        );
    }
}
