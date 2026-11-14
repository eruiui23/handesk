<?php

namespace App\Http\Requests;

class StoreIdeaRequest extends IdeaRequest
{
    public function rules()
    {
        return ['requester' => 'required|array'] + parent::rules();
    }
}
