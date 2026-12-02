<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::with('profile')->withCount('measurements')->latest()->paginate(12);

        return view('admin.users.index', compact('users'));
    }

    public function edit(User $pengguna): View
    {
        $pengguna->load('profile');

        return view('admin.users.edit', ['user' => $pengguna]);
    }

    public function update(UserUpdateRequest $request, User $pengguna): RedirectResponse
    {
        $data = $request->validated();

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $pengguna->update($payload);
        $pengguna->profile()->updateOrCreate(
            ['user_id' => $pengguna->id],
            [
                'birth_date' => $data['birth_date'],
                'gender' => $data['gender'],
            ]
        );

        return redirect()->route('admin.pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $pengguna): RedirectResponse
    {
        $pengguna->delete();

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
