<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    public function submitAccount(Request $request, string $locale, string $slug)
    {
        $game = Game::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->firstOrFail();
    
        $inputFields = $game->input_fields ?? [];
    
        if (empty($inputFields)) {
            abort(422, 'Game belum memiliki konfigurasi input akun.');
        }
    
        $rules = [];
        $allowedFields = [];
    
        foreach ($inputFields as $field) {
            $name = $field['name'] ?? '';
    
            // Hanya izinkan nama field yang aman.
            if (! preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $name)) {
                continue;
            }
    
            if (in_array($name, $allowedFields, true)) {
                abort(422, 'Terdapat nama field yang duplikat pada konfigurasi game.');
            }
    
            $allowedFields[] = $name;
    
            $type = $field['type'] ?? 'text';
            $required = (bool) ($field['required'] ?? false);
    
            $fieldRules = [
                'bail',
                $required ? 'required' : 'nullable',
            ];
    
            if ($type === 'number') {
                $fieldRules[] = 'numeric';
            } else {
                $fieldRules[] = 'string';
            }
    
            if ($type === 'select') {
                $options = $field['options'] ?? [];
    
                $fieldRules[] = Rule::in($options);
            }
    
            $min = $field['min'] ?? null;
            $max = $field['max'] ?? null;
    
            if ($min !== null && $min !== '') {
                $fieldRules[] = 'min:' . $min;
            }
    
            if ($max !== null && $max !== '') {
                $fieldRules[] = 'max:' . $max;
            }
    
            $rules["customer_data.{$name}"] = $fieldRules;
        }
    
        if (empty($allowedFields)) {
            abort(422, 'Konfigurasi input game tidak valid.');
        }
    
        $rules['customer_data'] = [
            'required',
            'array:' . implode(',', $allowedFields),
        ];
    
        $validated = $request->validate($rules, [
            'customer_data.required' => 'Data akun wajib diisi.',
            'customer_data.array' => 'Format data akun tidak valid.',
            'required' => 'Kolom :attribute wajib diisi.',
            'numeric' => 'Kolom :attribute harus berupa angka.',
            'string' => 'Kolom :attribute harus berupa teks.',
            'min' => 'Kolom :attribute belum memenuhi batas minimum.',
            'max' => 'Kolom :attribute melebihi batas maksimum.',
            'in' => 'Pilihan :attribute tidak valid.',
        ]);
    
        $request->session()->put("pending_topup.{$game->id}", [
            'game_id' => $game->id,
            'game_slug' => $game->slug,
            'customer_data' => $validated['customer_data'],
        ]);
    
        return back()->with(
            'account_success',
            'Data akun berhasil divalidasi.'
        );
    }

    public function show(string $locale, string $slug): View
    {
        $game = Game::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->with('category')
            ->firstOrFail();

        $inputFields = $game->input_fields ?? [];

        return view('page.game.show', compact(
            'game',
            'inputFields'
        ));
    }
}
