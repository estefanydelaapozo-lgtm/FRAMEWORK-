<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller {
    public function login(Request $r) {
        $d = $r->validate(['email' => 'required|email', 'password' => 'required|string']);
        $u = User::where('email', $d['email'])->first();
        abort_unless($u && Hash::check($d['password'], $u->password), 401, 'Credenciales incorrectas');
        $token = Str::random(60);
        $u->update(['api_token' => hash('sha256', $token)]);
        return ['token' => $token, 'user' => $u];
    }
    public function registro(Request $r) {
        $d = $r->validate(['name' => 'required|string|max:80', 'email' => 'required|email|unique:users', 'password' => 'required|string|min:8']);
        User::create($d + ['role' => 'cliente']); // el registro público solo crea clientes
        return response()->noContent(201);
    }
    public function logout(Request $r) {
        $r->user()->update(['api_token' => null]);
        return response()->noContent();
    }
}
