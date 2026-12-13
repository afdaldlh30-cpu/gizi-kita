<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\FoodCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FoodImportController extends Controller
{
    public function index(): View
    {
        return view('admin.food-import.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        if (! $handle) {
            return back()->withErrors(['csv_file' => 'Gagal membaca file CSV.']);
        }

        $header = fgetcsv($handle);
        if (! is_array($header)) {
            fclose($handle);

            return back()->withErrors(['csv_file' => 'File CSV kosong atau tidak valid.']);
        }

        $header = array_map(fn ($col) => strtolower(trim((string) $col)), $header);
        $required = ['name', 'category', 'calories', 'protein', 'carbohydrate', 'fat'];

        foreach ($required as $col) {
            if (! in_array($col, $header, true)) {
                fclose($handle);

                return back()->withErrors(['csv_file' => "Kolom wajib '{$col}' tidak ditemukan di header CSV."]);
            }
        }

        $idx = array_flip($header);
        $imported = 0;

        DB::transaction(function () use ($handle, $idx, &$imported) {
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < count($idx)) {
                    continue;
                }

                $name = Str::limit(trim((string) ($row[$idx['name']] ?? '')), 150, '');
                $catName = trim((string) ($row[$idx['category']] ?? ''));
                if ($name === '' || $catName === '') {
                    continue;
                }

                $category = FoodCategory::firstOrCreate(
                    ['slug' => Str::slug($catName)],
                    ['name' => $catName]
                );

                Food::updateOrCreate(
                    ['name' => $name, 'user_id' => null],
                    [
                        'category_id' => $category->id,
                        'status' => 'approved',
                        'serving_size_g' => isset($idx['serving_size_g']) && is_numeric($row[$idx['serving_size_g']] ?? null)
                            ? max(1, (float) $row[$idx['serving_size_g']])
                            : 100,
                        'calories' => max(0, (float) ($row[$idx['calories']] ?? 0)),
                        'protein' => max(0, (float) ($row[$idx['protein']] ?? 0)),
                        'carbohydrate' => max(0, (float) ($row[$idx['carbohydrate']] ?? 0)),
                        'fat' => max(0, (float) ($row[$idx['fat']] ?? 0)),
                        'fiber' => isset($idx['fiber']) && is_numeric($row[$idx['fiber']] ?? null) ? max(0, (float) $row[$idx['fiber']]) : null,
                        'sugar' => isset($idx['sugar']) && is_numeric($row[$idx['sugar']] ?? null) ? max(0, (float) $row[$idx['sugar']]) : null,
                        'sodium' => isset($idx['sodium']) && is_numeric($row[$idx['sodium']] ?? null) ? max(0, (float) $row[$idx['sodium']]) : null,
                    ]
                );
                $imported++;
            }
        });

        fclose($handle);

        return redirect()->route('admin.makanan.index')->with('success', "Berhasil mengimpor {$imported} data makanan dari CSV.");
    }
}
