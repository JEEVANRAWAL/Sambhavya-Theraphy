<?php

namespace App\Http\Controllers;

use App\Models\Why_choose_us;
use Illuminate\Http\Request;

class WhyChooseUsController extends Controller
{
    public function index()
    {
        $why_choose_us_contents = Why_choose_us::all();
        return view('admin.pages.whyChooseUs_section.index', compact('why_choose_us_contents'));
    }

    public function update(Request $request, Why_choose_us $why_choose_us)
    {
        $validatedData = $request->validate([
            'header' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sub_titles' => 'required|array',
            'sub_titles.*' => 'required|string',
            'sub_descriptions' => 'required|array',
            'sub_descriptions.*' => 'required|string',
        ]);

        $final_data = [
            'heading' => $validatedData['header'],
            'description' => $validatedData['description'],
            'content' => array_map(function ($title, $description) {
                return ['sub_title' => $title, 'sub_description' => $description];
            }, $validatedData['sub_titles'], $validatedData['sub_descriptions']),
        ];

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('why_choose_us_images', 'public');
            $final_data['image'] = 'storage/' . $imagePath;
        }


        try {
            $why_choose_us->update($final_data);
        } catch (\Exception $e) {
            return redirect()->route('why_choose_us_section.index')->with('error', 'An error occurred while updating the why choose us section: ' . $e->getMessage());
        }
        return redirect()->route('why_choose_us_section.index')->with('success', 'Why choose us section updated successfully.');
    }
}
