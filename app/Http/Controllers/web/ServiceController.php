<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('created_at', 'desc')->get();
        return view('pages.service.index', compact('services'));
    }

    public function show($id)
    {
        $service = Service::find($id);
        $services = Service::where('id', '!=', $service->id)->orderBy('created_at','desc')->take(6)->get();
        return view('pages.service.serviceDetails', compact('service', 'services'));
    }
}
