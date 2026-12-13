<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\ExerciseLog;
use App\Models\User;
use App\Services\NutritionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ExerciseLogController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->load('profile');

        $date = $request->filled('tanggal')
            ? Carbon::parse($request->string('tanggal')->toString())
            : today();

        $exercises = Exercise::orderBy('name')->get();
        $logs = $user->exerciseLogs()
            ->with('exercise')
            ->whereDate('logged_at', $date->toDateString())
            ->latest('id')
            ->get();

        $latestMeasurement = $user->measurements()->latest('measured_at')->latest('id')->first();
        $weightKg = (float) ($user->profile?->weight_kg ?? $latestMeasurement?->weight_kg ?? 60);

        return view('user.exercise.index', [
            'user' => $user,
            'date' => $date,
            'exercises' => $exercises,
            'logs' => $logs,
            'totalBurned' => round((float) $logs->sum('calories_burned'), 1),
            'weightKg' => $weightKg,
            'disclaimer' => NutritionService::DISCLAIMER,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->load('profile');

        $data = $request->validate([
            'exercise_id' => ['required', 'integer', 'exists:exercises,id'],
            'logged_at' => ['required', 'date', 'before_or_equal:'.now()->addDays(7)->toDateString()],
            'duration_min' => ['required', 'integer', 'min:1', 'max:720'],
        ]);

        $exercise = Exercise::findOrFail($data['exercise_id']);
        $latestMeasurement = $user->measurements()->latest('measured_at')->latest('id')->first();
        $weightKg = (float) ($user->profile?->weight_kg ?? $latestMeasurement?->weight_kg ?? 60);

        $caloriesBurned = NutritionService::caloriesBurned(
            (float) $exercise->met,
            $weightKg,
            (int) $data['duration_min']
        );

        $user->exerciseLogs()->create([
            'exercise_id' => $exercise->id,
            'logged_at' => $data['logged_at'],
            'duration_min' => $data['duration_min'],
            'calories_burned' => $caloriesBurned,
        ]);

        return redirect()
            ->route('exercise.index', ['tanggal' => $data['logged_at']])
            ->with('success', "Aktivitas {$exercise->name} ({$caloriesBurned} kkal) berhasil dicatat.");
    }

    public function destroy(ExerciseLog $exerciseLog): RedirectResponse
    {
        Gate::forUser(Auth::guard('web')->user())->authorize('delete', $exerciseLog);

        $date = $exerciseLog->logged_at->toDateString();
        $exerciseLog->delete();

        return redirect()
            ->route('exercise.index', ['tanggal' => $date])
            ->with('success', 'Catatan olahraga berhasil dihapus.');
    }
}
