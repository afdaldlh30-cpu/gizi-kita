<?php

namespace App\Http\Controllers;

use App\Http\Requests\MeasurementRequest;
use App\Models\Measurement;
use App\Models\User;
use App\Services\BmiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MeasurementController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $measurements = $user->measurements()
            ->orderByDesc('measured_at')
            ->orderByDesc('id')
            ->paginate(10);

        $chartData = $user->measurements()
            ->orderBy('measured_at')
            ->orderBy('id')
            ->get(['measured_at', 'weight_kg', 'bmi']);

        return view('user.monitoring', [
            'user' => $user,
            'measurements' => $measurements,
            'chartData' => $chartData,
            'disclaimer' => BmiService::DISCLAIMER,
        ]);
    }

    public function store(MeasurementRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->load('profile');

        $user->measurements()->create($this->measurementPayload($request, $user));

        return redirect()->route('pemantauan.index')->with('success', 'Data pengukuran berhasil disimpan.');
    }

    public function update(MeasurementRequest $request, Measurement $pemantauan): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->load('profile');
        Gate::forUser($user)->authorize('update', $pemantauan);

        $pemantauan->update($this->measurementPayload($request, $user));

        return redirect()->route('pemantauan.index')->with('success', 'Data pengukuran berhasil diperbarui.');
    }

    /**
     * Build a validated measurement payload with calculated BMI and category.
     *
     * @return array<string, mixed>
     */
    private function measurementPayload(MeasurementRequest $request, User $user): array
    {
        $data = $request->validated();
        $bmi = BmiService::calculate((float) $data['weight_kg'], (float) $data['height_cm']);

        return [
            'weight_kg' => $data['weight_kg'],
            'height_cm' => $data['height_cm'],
            'bmi' => $bmi,
            'bmi_category' => $user->isAdult() ? BmiService::category($bmi) : 'Anak/Remaja (<18 th)',
            'measured_at' => $data['measured_at'],
            'note' => $data['note'] ?? null,
        ];
    }

    public function destroy(Measurement $pemantauan): RedirectResponse
    {
        Gate::forUser(Auth::guard('web')->user())->authorize('delete', $pemantauan);

        $pemantauan->delete();

        return redirect()->route('pemantauan.index')->with('success', 'Data pengukuran berhasil dihapus.');
    }
}
