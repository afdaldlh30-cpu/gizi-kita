<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\NutritionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->load('profile');

        return view('user.profile', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'birth_date' => ['required', 'date', 'before:today'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'height_cm' => ['nullable', 'numeric', 'min:100', 'max:250'],
            'weight_kg' => ['nullable', 'numeric', 'min:20', 'max:300'],
            'activity_level' => ['nullable', Rule::in(array_keys(NutritionService::ACTIVITY_LABELS))],
            'goal' => ['nullable', Rule::in(array_keys(NutritionService::GOAL_LABELS))],
            'goal_pace' => ['nullable', Rule::in(array_keys(NutritionService::PACE_LABELS))],
            'target_weight_kg' => ['nullable', 'numeric', 'min:25', 'max:300'],
            'password' => ['nullable', 'string', Password::defaults(), 'confirmed'],
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $user->update($payload);
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'birth_date' => $data['birth_date'],
                'gender' => $data['gender'],
                'height_cm' => $data['height_cm'] ?? $user->profile?->height_cm,
                'weight_kg' => $data['weight_kg'] ?? $user->profile?->weight_kg,
                'activity_level' => $data['activity_level'] ?? $user->profile?->activity_level,
                'goal' => $data['goal'] ?? $user->profile?->goal,
                'goal_pace' => $data['goal_pace'] ?? $user->profile?->goal_pace,
                'target_weight_kg' => array_key_exists('target_weight_kg', $data) ? $data['target_weight_kg'] : $user->profile?->target_weight_kg,
            ]
        );

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $request->validate([
            'delete_password' => ['required', 'string'],
        ]);

        if (! $user->verifyPassword((string) $request->input('delete_password'))) {
            return back()->withErrors([
                'delete_password' => 'Kata sandi konfirmasi tidak sesuai.',
            ]);
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $user->delete();

        return redirect()->route('home')->with('success', 'Akun dan seluruh data pribadi Anda telah dihapus permanen.');
    }
}
