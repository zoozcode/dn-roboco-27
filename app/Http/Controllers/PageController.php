<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sponsor;

class PageController extends Controller
{
    function home(){
        $sponsor = Sponsor::all();
        return view("Page.home", ["sponsor"=>$sponsor]);
    }
}
