<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuestionaryController extends Controller
{
    public function index()
    {
        return view("admin.pages.questionary_section.index");
    }
}
