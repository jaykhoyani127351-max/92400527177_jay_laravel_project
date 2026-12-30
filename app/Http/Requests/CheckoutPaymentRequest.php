<?php

namespace App\Http\Requests;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutPaymentRequest extends FormRequest
{
    /**
     * Supported NetBanking institutions.
     *
     * @var list<string>
     */
    public const BANKS = [
        'HDFC Bank',
        'ICICI Bank',
        'State Bank of India',
        'Axis Bank',
        'Kotak Mahindra Bank',
    ];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Normalize card numbers by removing whitespace before validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('card_number')) {
            $this->merge([
                'card_number' => preg_replace('/\s+/', '', (string) $this->input('card_number')),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $method = (string) $this->input('payment_method');

        return [
            'payment_method' => ['required', Rule::in(array_keys(Payment::METHODS))],
            'upi_id' => [
                Rule::requiredIf($method === 'upi'),
                'nullable',
                'string',
                'max:80',
                'regex:/^[a-zA-Z0-9._-]{2,}@[a-zA-Z]{2,}$/',
            ],
            'card_holder' => [
                Rule::requiredIf($method === 'card'),
                'nullable',
                'string',
                'max:80',
            ],
            'card_number' => [
                Rule::requiredIf($method === 'card'),
                'nullable',
                'digits_between:12,19',
            ],
            'card_expiry' => [
                Rule::requiredIf($method === 'card'),
                'nullable',
                'regex:/^(0[1-9]|1[0-2])\/\d{2}$/',
            ],
            'card_cvv' => [
                Rule::requiredIf($method === 'card'),
                'nullable',
                'digits_between:3,4',
            ],
            'bank_name' => [
                Rule::requiredIf($method === 'netbanking'),
                'nullable',
                Rule::in(self::BANKS),
            ],
        ];
    }

    /**
     * Custom error messages for payment validation.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'upi_id.required' => 'Please enter your UPI ID (e.g., name@upi).',
            'upi_id.regex' => 'Enter a valid UPI ID such as yourname@okaxis or mobile@upi.',
            'card_holder.required' => 'Please enter the cardholder name.',
            'card_number.required' => 'Please enter your 16-digit card number.',
            'card_number.digits_between' => 'Card number must contain 12 to 19 digits.',
            'card_expiry.required' => 'Please enter card expiry in MM/YY format.',
            'card_expiry.regex' => 'Expiry must be in MM/YY format (e.g., 08/28).',
            'card_cvv.required' => 'Please enter the 3 or 4 digit CVV.',
            'bank_name.required' => 'Please choose your bank for NetBanking.',
        ];
    }

    /**
     * Build a safe masked summary string for the payment record.
     */
    public function paymentSummary(): string
    {
        $method = (string) $this->validated('payment_method');

        return match ($method) {
            'upi' => 'UPI: '.trim((string) $this->validated('upi_id')),
            'card' => 'Card •••• '.substr((string) $this->validated('card_number'), -4).' ('.$this->validated('card_expiry').')',
            'netbanking' => 'NetBanking: '.$this->validated('bank_name'),
            default => 'Pay at Studio Desk',
        };
    }
}
