<?php

namespace App\Http\Controllers;

use App\Models\HowWeWork_step;
use Illuminate\Http\Request;

use function PHPSTORM_META\map;

class HowWeWorkStepController extends Controller
{
    public function index()
    {
        $howWeWorkSteps = HowWeWork_step::all()->sortBy('order');
        
        return view('admin.pages.howWeWorkStep_section.index', compact('howWeWorkSteps'));
    }

    public function create()
    {
        return view('admin.pages.howWeWorkStep_section.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'step_title' => 'required|string|max:255',
            'step_description' => 'required|string|max:270',
        ]);

        $order = HowWeWork_step::max('order') + 1;
        $request->merge(['order' => $order]);

        HowWeWork_step::create($request->all());

        return redirect()->route('how_we_work_step.index')->with('success', 'Step created successfully.');
    }

    public function show(HowWeWork_step $howWeWork_step)
    {
        return view('admin.pages.howWeWorkStep_section.view', compact('howWeWork_step'));
    }

    public function edit(HowWeWork_step $howWeWork_step)
    {
        return view('admin.pages.howWeWorkStep_section.add', compact('howWeWork_step'));
    }

    public function update(Request $request, HowWeWork_step $howWeWork_step)
    {
        $request->validate([
            'step_title' => 'required|string|max:255',
            'step_description' => 'required|string|max:270',
        ]);

        $howWeWork_step->update($request->all());

        return redirect()->route('how_we_work_step.index')->with('success', 'Step updated successfully.');
    }

    public function destroy(HowWeWork_step $howWeWork_step)
    {
        $steps = HowWeWork_step::where('order', '>', $howWeWork_step->order)->get();
        foreach ($steps as $step) {
            $step->order -= 1;
            $step->save();
        }

        $howWeWork_step->delete();
        
        return redirect()->route('how_we_work_step.index')->with('success', 'Step deleted successfully.');
    }

    public function updateOrder(Request $request)
    {
        $orderList = $request->input('order');
 
        foreach ($orderList as $data) {
            HowWeWork_step::where('id', $data['id'])->update(['order' => $data['order']]);
        }
        return response()->json(['message' => 'Order updated successfully']);
    }
}
