<?php

namespace App\Http\Controllers;

use App\Idea;

class IdeaTagsController extends TagsController
{
    public function store(Idea $idea)
    {
        return $this->attachTag($idea);
    }

    public function destroy(Idea $idea, $tag)
    {
        return $this->detachTag($idea, $tag);
    }
}
