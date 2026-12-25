<?php

namespace App\Http\Requests\Enquiry;

use App\Support\EnquiryCaptcha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEnquiryRequest extends FormRequest
{
    public const LICENCE_PRODUCTS = [
        'cloud-cms' => 'Cloud CMS License (Annual)',
        'pen-drive' => 'Pen Drive Software Licence',
    ];

    public function authorize(): bool
    {
        return true;
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isEmpty() && !EnquiryCaptcha::verify($this)) {
                    $validator->errors()->add('g-recaptcha-response', 'Please complete the reCAPTCHA checkbox and try again.');
                }
            },
        ];
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
            'source_page' => ['required_without:partnership_model', 'string', 'max:50'],
            'partnership_model' => ['sometimes', 'required', 'string', Rule::in(array_keys(config('partnership.models')))],
            'enquiry_type' => ['nullable', Rule::in(['product', 'retail', 'franchise', 'demo', 'sell', 'rent', 'ticket', 'licence'])],
            'licence_product' => ['exclude_unless:enquiry_type,licence', 'required', Rule::in(array_keys(self::LICENCE_PRODUCTS))],
            'product_category' => ['nullable', 'string', 'max:255'],
            'product_name' => ['nullable', 'string', 'max:255'],
        ];
    }
}
