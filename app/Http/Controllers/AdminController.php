<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller; 

class AdminController extends Controller
{
    private function isAdmin(): bool
    {
        if (!Auth::check()) {
            return false;
        }

        $userId = Auth::id();
        return DB::table('administrator')->where('id', $userId)->exists();
    }
    
    private function unauthorizedResponse()
    {
        return redirect('/')->with('error', 'You do not have administrative privileges.');
    }


    public function showPanel()
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }
        
        $users = User::all(); 
        
        $userCount = $users->count();
        $adminStatus = 'Yes'; 
        
        return view('pages.admin.panel', compact('userCount', 'adminStatus', 'users'));
    }

    public function block(User $user)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }
        
        $user->status = 'Blocked'; 
        $user->save();

        return redirect()->route('admin.panel')->with('success', "User **{$user->name}** has been blocked.");
    }

    public function unblock(User $user)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $user->status = 'Active'; 
        $user->save();

        return redirect()->route('admin.panel')->with('success', "User **{$user->name}** has been unblocked.");
    }
}