<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UpdateProfileRequest;

class UserController extends Controller
{
    // Remove the constructor completely or use correct syntax
    
    public function showUpdateForm()
    {
        return view('user.update');
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = Auth::user();
        $user->name = $request->name;
        
        if($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        
        $user->save();
        
        return redirect()->route('dashboard')->with('success', 'Su perfil ha sido actualizado correctamente');
    }
}