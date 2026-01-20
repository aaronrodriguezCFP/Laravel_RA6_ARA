<?php

namespace App\Http\Controllers;

use App\Models\PostARA;
use Illuminate\Http\Request;

class PostARAController extends Controller
{
    public function index()
    {
        // Traemos los posts con su usuario (autor) para optimizar
        $posts = PostARA::with('user')->get();
        return view('posts.index', compact('posts'));
    }
}
