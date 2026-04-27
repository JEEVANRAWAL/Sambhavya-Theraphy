<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FunnelController extends Controller
{
    public function index()
    {
        return view('pages.funnel.index');
    }
}
