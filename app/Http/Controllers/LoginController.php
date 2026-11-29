<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        return $request->session()->get('upload_authenticated') === true
            ? to_route('upload')
            : view('login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string', 'max:128'],
        ]);

        $hash = config('upload.key_hash');

        abort_unless(
            is_string($hash) && $hash !== '',
            503,
            'Upload login not configured.'
        );

        if (! password_verify($request->input('password'), $hash)) {
            throw ValidationException::withMessages([
                'password' => 'The login key is incorrect',
            ]);
        }
        $request->session()->regenerate(true);
        $request->session()->put('upload_authenticated', true);

        return to_route('upload');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
