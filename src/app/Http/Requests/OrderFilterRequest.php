<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderFilterRequest extends FormRequest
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
            'channel_id'      => ['nullable', 'integer', 'exists:channels,id'],
            'order_date_from' => ['nullable', 'date'],
            'order_date_to'   => ['nullable', 'date'],
            'status'          => ['nullable', 'in:pending,shipped,cancelled'],
            'recipient_name'  => ['nullable', 'string', 'max:255'],
            'format'          => ['nullable', 'in:json,csv'],
        ];
    }
}
