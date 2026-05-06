<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicRule;
use App\Models\Course;
use Illuminate\Http\Request;

class RuleController extends Controller
{
    public function index()
    {
        $rules = AcademicRule::orderBy('priority')->paginate(20);
        return view('admin.rules.index', compact('rules'));
    }

    public function create()
    {
        $courses = Course::where('is_active', true)->orderBy('course_code')->get();
        return view('admin.rules.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rule_code' => 'required|unique:academic_rules',
            'rule_name' => 'required|string|max:255',
            'rule_type' => 'required|string',
            'applicable_to' => 'required|string',
            'description' => 'required|string',
            'parameters' => 'nullable|json',
            'evaluation_action' => 'required|string',
            'violation_message' => 'required|string',
            'recommendation' => 'nullable|string',
            'priority' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $validated['condition_type'] = 'PHP';
        $validated['condition_logic'] = $this->generateConditionLogic($validated);

        AcademicRule::create($validated);
        return redirect()->route('admin.rules.index')->with('success', 'Rule created successfully.');
    }

    public function edit($id)
    {
        $rule = AcademicRule::findOrFail($id);
        $courses = Course::where('is_active', true)->orderBy('course_code')->get();
        return view('admin.rules.edit', compact('rule', 'courses'));
    }

    public function update(Request $request, $id)
    {
        $rule = AcademicRule::findOrFail($id);
        $validated = $request->validate([
            'rule_code' => 'required|unique:academic_rules,rule_code,' . $id,
            'rule_name' => 'required|string|max:255',
            'rule_type' => 'required|string',
            'applicable_to' => 'required|string',
            'description' => 'required|string',
            'parameters' => 'nullable|json',
            'evaluation_action' => 'required|string',
            'violation_message' => 'required|string',
            'recommendation' => 'nullable|string',
            'priority' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $validated['condition_type'] = 'PHP';
        $validated['condition_logic'] = $this->generateConditionLogic($validated);

        $rule->update($validated);
        return redirect()->route('admin.rules.index')->with('success', 'Rule updated.');
    }

    public function destroy($id)
    {
        AcademicRule::findOrFail($id)->delete();
        return redirect()->route('admin.rules.index')->with('success', 'Rule deleted.');
    }

    /**
     * Generate condition logic automatically based on rule type and applicable course.
     */
    private function generateConditionLogic(array $data)
    {
        if (($data['rule_type'] ?? '') === 'Grade Requirement') {
            $thresholds = [
                'BSCS' => 75,
                'BSBA HR' => 83,
                'BSBA MM' => 83,
            ];

            $applicableTo = $data['applicable_to'] ?? '';
            if (isset($thresholds[$applicableTo])) {
                return 'return $grade >= ' . $thresholds[$applicableTo] . ';';
            }

            return 'return $grade >= $subject->passing_grade;';
        }

        return 'return true;';
    }
}