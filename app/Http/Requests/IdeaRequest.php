<?php

namespace App\Http\Requests;

use App\Rules\ValidRepository;
use Illuminate\Foundation\Http\FormRequest;

class IdeaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title'              => 'required|min:3',
            'body'               => 'required',
            'repository'         => new ValidRepository,
            'development_effort' => 'integer|max:10|min:0',
            'sales_impact'       => 'integer|max:10|min:0',
            'current_impact'     => 'integer|max:10|min:0',
        ];
    }
}
