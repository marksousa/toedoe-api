<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // web guard que o sanctum usa para SPAs
        Auth::guard('web')->logout();

        // invalidar a sessão atual oara evitar que seja reutilizada
        $request->session()->invalidate();

        // CSRF Token Novo para evitar ataques CSRF
        $request->session()->regenerateToken();

        return response()->noContent();
    }


}
