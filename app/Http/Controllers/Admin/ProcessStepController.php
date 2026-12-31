<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProcessStep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProcessStepController extends Controller
{
    public function index(): View
    {
        return view('admin.process-step.index', ['processSteps' => ProcessStep::orderBy('sort_order')->orderBy('id')->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.process-step.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['status'] = $request->boolean('status');
        ProcessStep::create($data);

        return redirect()->route('admin.process-steps.index')->with('success', 'Process step created successfully.');
    }

    public function edit(ProcessStep $processStep): View
    {
        return view('admin.process-step.edit', compact('processStep'));
    }

    public function update(Request $request, ProcessStep $processStep): RedirectResponse
    {
        $data = $this->validated($request);
        $data['status'] = $request->boolean('status');
        $processStep->update($data);

        return redirect()->route('admin.process-steps.index')->with('success', 'Process step updated successfully.');
    }

    public function destroy(ProcessStep $processStep): RedirectResponse
    {
        $processStep->delete();

        return back()->with('success', 'Process step deleted successfully.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        return $request->validate([
            'step_number' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
