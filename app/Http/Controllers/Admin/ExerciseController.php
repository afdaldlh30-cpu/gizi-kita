<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExerciseController extends Controller
{
    public function index(): View
    {
        $exercises = Exercise::orderBy('name')->paginate(15);

        return view('admin.exercises.index', compact('exercises'));
    }

    public function create(): View
    {
        return view('admin.exercises.form', ['exercise' => new Exercise]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:exercises,name'],
            'met' => ['required', 'numeric', 'min:1', 'max:25'],
        ]);

        Exercise::create($data);

        return redirect()->route('admin.olahraga.index')->with('success', 'Data aktivitas olahraga berhasil ditambahkan.');
    }

    public function edit(Exercise $olahraga): View
    {
        return view('admin.exercises.form', ['exercise' => $olahraga]);
    }

    public function update(Request $request, Exercise $olahraga): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('exercises', 'name')->ignore($olahraga->id)],
            'met' => ['required', 'numeric', 'min:1', 'max:25'],
        ]);

        $olahraga->update($data);

        return redirect()->route('admin.olahraga.index')->with('success', 'Data aktivitas olahraga berhasil diperbarui.');
    }

    public function destroy(Exercise $olahraga): RedirectResponse
    {
        $olahraga->delete();

        return redirect()->route('admin.olahraga.index')->with('success', 'Data aktivitas olahraga berhasil dihapus.');
    }
}
