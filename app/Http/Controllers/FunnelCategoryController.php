<?php

namespace App\Http\Controllers;

use App\Models\Theraphy_type;
use Illuminate\Http\Request;

class FunnelCategoryController extends Controller
{
    public function index()
    {
        $theraphy_types = Theraphy_type::where("status", 1)->with("questionaries")->get();
        return view('admin.pages.questionary_section.funnelCategories', compact('theraphy_types'));
    }
}
