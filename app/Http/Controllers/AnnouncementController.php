<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index()
    {
        return view('announcements.index', ['items' => Announcement::with('author', 'branch')->latest('published_at')->paginate(15)]);
    }

    public function create()
    {
        return view('announcements.form', ['item' => new Announcement, 'branches' => Branch::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'branch_id' => ['nullable', 'exists:branches,id'],
        ]);
        Announcement::create($data + ['author_id' => Auth::id(), 'published_at' => now()]);

        return redirect()->route('announcements.index')->with('success', 'Pengumuman diterbitkan.');
    }

    public function edit(Announcement $announcement)
    {
        return view('announcements.form', ['item' => $announcement, 'branches' => Branch::orderBy('name')->get()]);
    }

    public function update(Request $request, Announcement $announcement)
    {
        $announcement->update($request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'branch_id' => ['nullable', 'exists:branches,id'],
        ]));

        return redirect()->route('announcements.index')->with('success', 'Pengumuman diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route('announcements.index')->with('success', 'Pengumuman dihapus.');
    }
}
