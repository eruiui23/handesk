<?php

namespace App\Http\Controllers;

use App\Lead;

class LeadTagsController extends TagsController
{
    public function store(Lead $lead)
    {
        return $this->attachTag($lead);
    }

    public function destroy(Lead $lead, $tag)
    {
        return $this->detachTag($lead, $tag);
    }
}
