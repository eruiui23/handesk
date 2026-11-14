<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'requester' => 'required|array',
            'priority'  => 'required|integer',
            'type'      => 'integer',
        ];
    }
}
