<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\menu;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index() {

    $categories = Category::all();
    $menus = menu::all();

    return view('welcome', compact('categories', 'menus'));

    }
}
