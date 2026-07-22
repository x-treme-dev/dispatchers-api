<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */

    //validation
    public function rules(): array
    {
        return [ 
            // поле filial_id должно соответствовать полю id в таблице filials 
            'filial_id' => ['required', 'exists:filials,id'],
            'date'=>'required',
            'time'=>'required',
            'service' => 'required',
            'type'=>'required',
            'description' => 'required',
            'radio' => 'nullable',
            'phone' => 'nullable',
            'district' => 'nullable',
            'city' => 'required_without:addressmap',
            'street' => 'required_without:addressmap',
            'building' => 'nullable',
            'addressmap' => 'required_without:city,street',
            'notes' => 'nullable',
            'cityarea' => 'nullable',
            'image' => 'nullable|mimes:jpeg,png,jpg',
        ];
    }
}
