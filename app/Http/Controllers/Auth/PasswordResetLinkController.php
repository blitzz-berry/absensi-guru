<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nip' => ['required', 'string'],
        ]);

        // Kita mencari user berdasarkan NIP, dan kemudian mengambil email-nya
        $user = User::where('nip', $request->nip)->first();

        if (!$user) {
            return back()->withInput(['nip' => $request->nip])
                        ->withErrors(['nip' => __('Akun dengan NIP tersebut tidak ditemukan.')]);
        }

        // Kita gunakan email dari user yang ditemukan untuk mengirim reset link
        $status = Password::sendResetLink(
            ['email' => $user->email]
        );

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))
                    : back()->withInput(['nip' => $request->nip])
                        ->withErrors(['nip' => __($status)]);
    }
}
