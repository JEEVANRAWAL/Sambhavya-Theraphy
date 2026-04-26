<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function show(Team $team)
    {
        return view("pages.team.teamMemberDetails", compact("team"));
    }
}
