<?php

namespace App\Http\Controllers;

use App\Models\Questionary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionaryController extends Controller
{
    public function index(Request $request)
    {
        $questionary = Questionary::where('theraphy_type_id', $request->theraphy_type_id)->get();
        return view("admin.pages.questionary_section.index", compact('questionary'));
    }

    public function update(Request $request)
    {
       $questions = json_decode($request->questions, true);
       $theraphyTypeId = $request->theraphyTypeId;


        $validated = validator(['questions' => $questions], [
            'questions' => 'required|array',
            'questions.*.label' => 'required|string|max:255',
            'questions.*.title' => 'required|string|max:255',
            'questions.*.sub' => 'nullable|string|max:255',
            'questions.*.type' => 'required|in:single,multi',
            'questions.*.required' => 'required|boolean',
            'questions.*.options' => 'required|array',
            'questions.*.options.*.text' => 'required|string|max:255',
        ])->validate();

        DB::beginTransaction();
            try {
                 Questionary::query()->where('theraphy_type_id', $theraphyTypeId)->delete();
        
                foreach ($validated['questions'] as $question) {
                    $question['theraphy_type_id'] = $theraphyTypeId;
                    Questionary::create($question);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['message' => 'Error updating questionary: ' . $e->getMessage()], 500);
            }
        DB::commit();

        return response()->json(['message' => 'Questionary updated successfully'], 200);
    }
}
