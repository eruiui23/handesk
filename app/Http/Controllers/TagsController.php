<?php

namespace App\Http\Controllers;

abstract class TagsController extends Controller
{
    protected function attachTag($taggable)
    {
        $taggable->attachTags([request('tag')]);

        return response()->json();
    }

    protected function detachTag($taggable, $tag)
    {
        $taggable->detachTag($tag);

        return response()->json();
    }
}
