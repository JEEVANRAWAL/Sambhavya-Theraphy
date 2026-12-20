<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\HomepageSectionInfo;
use App\Models\Questionary;
use App\Models\Theraphy_type;
use Illuminate\Http\Request;

class FunnelController extends Controller
{
    public function therapyTypes()
    {
        $theraphy_cards = Theraphy_type::where('status', '1')->get();

        return view('pages.funnel.therapyTypes', compact('theraphy_cards'));
    }

    public function index(Request $request)
    {
        $theraphy_card_id = $request->theraphy_card_id;
        $questionaries = Questionary::where('theraphy_type_id', $theraphy_card_id)->get();
        $questionnaire_info = HomepageSectionInfo::where('section_name', 'questionnaire')->first();

        return view('pages.funnel.index', compact('questionaries', 'questionnaire_info'));
    }
}
