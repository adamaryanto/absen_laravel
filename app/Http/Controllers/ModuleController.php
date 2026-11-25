<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ModuleController extends Controller
{
    public function show(string $module)
    {
        $data = config('modules.'.$module);
        abort_unless($data, 404);

        $roles = $data['roles'] ?? null;
        if ($roles && ! in_array(Auth::user()->role, $roles, true)) {
            abort(403, 'Anda tidak punya akses ke modul ini.');
        }

        return view('modules.show', [
            'module' => $data,
            'slug' => $module,
        ]);
    }
}
