<?php

namespace App\Http\Controllers;

use App\Models\HomepageSectionInfo;
use Illuminate\Http\Request;

class HomepageSectionInfoController extends Controller
{
    public function homepageSectionInfo()
    {
        $sectionInfos = HomepageSectionInfo::all();

        return view('admin.pages.homePage_sectionInfo.index', compact('sectionInfos'));
    }

    public function create()
    {
        $sectionsInfo = [
            [
                'name' => 'about_us',
            ],
            [
                'name' => 'why_choose_us',
            ],
            [
                'name' => 'what_we_do',
            ],
            [
                'name' => 'how_we_work',
            ],
            [
                'name' => 'testimonials',
            ],
            [
                'name' => 'blogs',
            ],
            [
                'name' => 'consultation',
            ],
            [
                'name' => 'questionnaire',
            ],
        ];

        $sectionData = HomepageSectionInfo::pluck('section_name')->toArray();
        foreach ($sectionsInfo as $key => $section) {
            if (in_array($section['name'], $sectionData)) {
                unset($sectionsInfo[$key]);
            }
        }

        $sections = collect($sectionsInfo);

        return view('admin.pages.homePage_sectionInfo.add', compact('sections'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'section_name' => 'required|unique:homepage_section_infos,section_name',
            'title' => 'required|string',
            'sub_title' => 'nullable|string',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string',
        ]);

        HomepageSectionInfo::create($validated);

        return redirect()->route('homepage-section-info.index')->with('success', 'Homepage section info created successfully.');
    }

    public function show(HomepageSectionInfo $homepageSectionInfo)
    {
        return view('admin.pages.homePage_sectionInfo.view', compact('homepageSectionInfo'));
    }

    public function edit(HomepageSectionInfo $homepageSectionInfo)
    {
        return view('admin.pages.homePage_sectionInfo.add', compact('homepageSectionInfo'));
    }

    public function update(Request $request, HomepageSectionInfo $homepageSectionInfo)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'sub_title' => 'nullable|string',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string',
        ]);

        $homepageSectionInfo->update($validated);

        return redirect()->route('homepage-section-info.index')->with('success', 'Homepage section info updated successfully.');
    }

    public function destroy(HomepageSectionInfo $homepageSectionInfo)
    {
        $homepageSectionInfo->delete();

        return redirect()->route('homepage-section-info.index')->with('success', 'Homepage section info deleted successfully.');
    }
}
