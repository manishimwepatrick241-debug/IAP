<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post; 

class PostController extends Controller
{
    public function createpost(Request $request)
    {
        $inputfields = $request->validate([
            'title' => 'required',
            'body' => 'required'
        ]);

        $inputfields['user_id'] = auth()->id();

        Post::create($inputfields);

        return redirect('/');
    }
}