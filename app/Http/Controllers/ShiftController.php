<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        return view('shifts.index', ['shifts' => Shift::orderBy('name')->paginate(15)]);
    }

    public function create()
    {
        return view('shifts.form', ['shift' => new Shift]);
    }

    public function store(Request $request)
    {
        Shift::create($this->validated($request));

        return redirect()->route('shifts.index')->with('success', 'Shift ditambahkan.');
    }

    public function edit(Shift $shift)
    {
        return view('shifts.form', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        $shift->update($this->validated($request));

        return redirect()->route('shifts.index')->with('success', 'Shift diperbarui.');
    }

    public function destroy(Shift $shift)
    {
        if ($shift->employees()->exists()) {
            return back()->withErrors(['shift' => 'Shift masih dipakai karyawan. Pindahkan dulu karyawannya ke shift lain.']);
        }
        $shift->delete();

        return redirect()->route('shifts.index')->with('success', 'Shift dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'break_start' => ['nullable', 'date_format:H:i'],
            'break_end' => ['nullable', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'is_night' => ['boolean'],
            'grace_late_minutes' => ['nullable', 'integer', 'min:0', 'max:60'],
        ]);
    }
}
