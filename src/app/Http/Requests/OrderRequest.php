<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'channel_id'                       => ['required', 'exists:channels,id'],
            'order_number'                     => ['required', 'string'],
            'order_date'                       => ['required', 'date'],

            'recipient.name'                   => ['required', 'string'],
            'recipient.phone'                  => ['required', 'string'],
            'recipient.address'                => ['required', 'string'],

            'shipments'                        => ['required', 'array', 'min:1'],
            'shipments.*.shipment_number'      => ['required', 'string'],
            'shipments.*.shipping_date'        => ['nullable', 'date'],
            'shipments.*.status'               => ['required', 'in:pending,shipped,cancelled'],

            'shipments.*.items'                => ['required', 'array', 'min:1'],
            'shipments.*.items.*.product_name' => ['required', 'string'],
            'shipments.*.items.*.sku'          => ['nullable', 'string'],
            'shipments.*.items.*.quantity'     => ['required', 'integer', 'min:1'],
            'shipments.*.items.*.unit_price'   => ['required', 'numeric', 'min:0'],
        ];
    }
}
