<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // Registrasi ditutup karena dalam sistem absensi ini hanya admin yang bisa membuat akun guru
        abort(404);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Registrasi ditutup karena dalam sistem absensi ini hanya admin yang bisa membuat akun guru
        abort(404);
    }
}
