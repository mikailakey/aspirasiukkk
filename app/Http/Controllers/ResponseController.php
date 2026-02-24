<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Response;
use App\Models\Aspirasi;
use Illuminate\Support\Facades\Auth;

class ResponseController extends Controller
{
    public function store(Request $request, Aspirasi $aspirasi){
        $request->validate(['message' => 'required']);

        if (Auth::user()->role == 'user'
        && $aspirasi->user_id !== Auth::id()){
            abort(403); 
        }

        Response::create([
            'id_aspirasi' => $aspirasi->id,
            'users_id' => Auth::id(),
            'message' => $request->message,
        ]);

        return redirect()->route('aspirasi.show', $aspirasi)->with('success', 'Balasan dikirim');
    }

}
