<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Questionary;
use Illuminate\Http\Request;

class FunnelController extends Controller
{
    public function index(Request $request)
    {
        $theraphy_card_id = $request->theraphy_card_id;
        $questionaries = Questionary::where("theraphy_type_id", $theraphy_card_id)->get();
        return view('pages.funnel.index', compact('questionaries'));
    }
}
