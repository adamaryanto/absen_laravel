<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PositionController extends Controller
{
    public function index()
    {
        $rows = Position::with('parent')
            ->withCount('employees')
            ->orderBy('level')
            ->orderBy('name')
            ->paginate(15);

        return view('positions.index', ['rows' => $rows]);
    }

    public function create()
    {
        return view('positions.form', [
            'item' => new Position,
            'positions' => Position::orderBy('level')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Position::create($this->validated($request));

        return redirect()->route('positions.index')->with('success', 'Jabatan ditambahkan.');
    }

    public function edit(Position $position)
    {
        return view('positions.form', [
            'item' => $position,
            'positions' => Position::orderBy('level')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Position $position)
    {
        $position->update($this->validated($request, $position));

        return redirect()->route('positions.index')->with('success', 'Jabatan diperbarui.');
    }

    public function destroy(Position $position)
    {
        abort_if($position->employees()->exists(), 422, 'Jabatan masih dipakai karyawan.');
        abort_if($position->children()->exists(), 422, 'Jabatan masih menjadi atasan jabatan lain.');

        $position->delete();

        return redirect()->route('positions.index')->with('success', 'Jabatan dihapus.');
    }

    private function validated(Request $request, ?Position $position = null): array
    {
        $tenantId = Tenant::currentId();
        $nameRule = Rule::unique('positions', 'name');

        if ($tenantId !== null) {
            $nameRule->where('tenant_id', $tenantId);
        }

        if ($position) {
            $nameRule->ignore($position->id);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', $nameRule],
            'level' => ['required', 'integer', 'min:1', 'max:20'],
            'parent_id' => ['nullable', 'exists:positions,id'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        abort_if($position && ! empty($data['parent_id']) && (int) $data['parent_id'] === (int) $position->id, 422, 'Jabatan tidak bisa menjadi atasan dirinya sendiri.');

        $data['parent_id'] = $data['parent_id'] ?? null;
        $data['description'] = $data['description'] ?? null;

        return $data;
    }
}
