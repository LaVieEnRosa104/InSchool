<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class AuthController extends Controller {
    public function showLogin() {
        return view('auth.login');
    }
    public function login(Request $request) {
        $request->validate([
            'nuptk' => 'required|string',
            'password' => 'required|string',
        ]);
        if (Auth::attempt(['nuptk' => $request->nuptk, 'password' => $request->password])) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user instanceof User && $user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('guru.dashboard');
        }
        return back()->withErrors(['nuptk' => 'NUPTK atau password salah.']);
    }
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}