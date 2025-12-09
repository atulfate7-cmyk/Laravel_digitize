<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

class MainController extends Controller
{
    public function create()
    {
        return view('Frontend.Pages.create');
    }
   
}
