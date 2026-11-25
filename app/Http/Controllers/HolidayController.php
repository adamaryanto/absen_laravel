<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function index()
    {
        return view('holidays.index', ['items' => Holiday::orderBy('date')->paginate(15)]);
    }

    public function create()
    {
        return view('holidays.form', ['item' => new Holiday]);
    }

    public function store(Request $request)
    {
        Holiday::create($request->validate([
            'date' => ['required', 'date', 'unique:holidays,date'],
            'name' => ['required', 'string', 'max:255'],
            'is_national' => ['boolean'],
        ]));

        return redirect()->route('holidays.index')->with('success', 'Hari libur ditambahkan.');
    }

    public function edit(Holiday $holiday)
    {
        return view('holidays.form', ['item' => $holiday]);
    }

    public function update(Request $request, Holiday $holiday)
    {
        $holiday->update($request->validate([
            'date' => ['required', 'date', 'unique:holidays,date,'.$holiday->id],
            'name' => ['required', 'string', 'max:255'],
            'is_national' => ['boolean'],
        ]));

        return redirect()->route('holidays.index')->with('success', 'Hari libur diperbarui.');
    }

    public function destroy(Holiday $holiday)
    {
        $holiday->delete();

        return redirect()->route('holidays.index')->with('success', 'Hari libur dihapus.');
    }
}
