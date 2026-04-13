<?php

namespace App\Http\Controllers;

use App\Models\Hero_section;
use Illuminate\Http\Request;

class HeroSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $heroContents = Hero_section::all();
        return view('admin.pages.hero_section.index', compact('heroContents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Hero_section $hero_section)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hero_section $hero_section)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hero_section $hero_section)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hero_section $hero_section)
    {
        //
    }
}
