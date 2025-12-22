<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Administrator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{

    public function show($admin): View
    {
        $admin = Administrator::findOrFail($admin);
        return view('pages.admin.show', ['admin' => $admin]);
    }

    private function isAdmin(): bool
    {
        if (!Auth::check()) {
            return false;
        }

        $userId = Auth::id();
        return DB::table('administrator')->where('id', $userId)->exists();
    }

    private function isSuperAdmin(): bool
    {
        if (!Auth::guard('admin')->check()) {
            return false;
        }

        $admin = Auth::guard('admin')->user();
        return $admin->role === 'SuperAdmin';
    }

    private function unauthorizedResponse()
    {
        return redirect('/')->with('error', 'You do not have administrative privileges.');
    }


    public function showPanel(Request $request): RedirectResponse|View
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $query = $request->input('query');

        $users = User::query();

        if ($query) {
            $users->where(function ($q) use ($query): void {
                $q->where('name', 'ILIKE', "%{$query}%")
                    ->orWhere('username', 'ILIKE', "%{$query}%")
                    ->orWhere('email', 'ILIKE', "%{$query}%");
            });
        }

        $users = $users->orderByRaw("CASE WHEN status = 'Deleted' THEN 1 ELSE 0 END")
                       ->orderBy('id', 'asc')
                       ->get();

        $userCount = $users->count();
        $adminStatus = 'Yes';

        return view('pages.admin.users.panel', ['userCount' => $userCount, 'adminStatus' => $adminStatus, 'users' => $users, 'query' => $query]);
    }

    public function createUserForm(): RedirectResponse|View
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        return view('pages.admin.users.createuser');
    }

    public function storeNewUser(Request $request): RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $request->validate([
            'name'      => 'required|string|max:250',
            'username'  => 'required|string|max:250|unique:users',
            'email'     => 'required|email|max:250|unique:users',
            'address'   => 'required|string|max:250',
            'picture'   => 'nullable|image|mimes:png,jpg,jpeg,gif|max:4096',
            'password'  => 'required|min:8|confirmed',
        ]);

        $fileName = null;

        if ($request->hasFile('picture') && $request->file('picture')->isValid()) {
            $fileName = FileController::store($request->file('picture'), 'profile');
        } else {
            $fileName = FileController::$default;
        }

        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'address'  => $request->address,
            'picture'  => $fileName,
            'password' => Hash::make($request->password),
            'status'   => 'Active',
        ]);

        return redirect()->route('admin.panel')
            ->with('success', "New user **{$user->name}** has been successfully created (Status: Active).");
    }

    public function edit(User $user): RedirectResponse|View
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        return view('pages.admin.users.edituser', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'address' => 'nullable|string|max:500',
            'profile_image' => 'nullable|mimes:png,jpg,jpeg,gif|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {
            $fileName = FileController::store($request->file('profile_image'), 'profile');
            $user->picture = $fileName;
        }

        $user->fill($data);
        $user->save();

        return redirect()->route('admin.panel')->with('success', "User **{$user->name}** (Status: {$user->status}) updated successfully by Admin.");
    }

    public function block(User $user): RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $user->status = 'Blocked';
        $user->save();

        event(new \App\Events\UserBlocked($user));

        return redirect()->route('admin.panel')->with('success', "User **{$user->name}** has been blocked.");
    }

    public function unblock(User $user): RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $user->status = 'Active';
        $user->save();

        event(new \App\Events\UserUnblocked($user));

        return redirect()->route('admin.panel')->with('success', "User **{$user->name}** has been unblocked.");
    }

    public function delete(User $user): RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }


        // Delete profile image if not default
        if ($user->picture && $user->picture !== 'default.jpg') {
            \Storage::disk('Disk2542')->delete('profile/' . $user->picture);
        }

        $user->status = 'Deleted';
        $user->save();
        $user->delete();

        return redirect()->route('admin.panel')->with('success', "User **{$user->name}** has been deleted.");
    }

    public function dashboard(): RedirectResponse|View
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        return view('pages.admin.dashboard');
    }

    public function manageAdmins(Request $request): View
    {
        if (!$this->isSuperAdmin()) {
            abort(404);
        }

        $query = $request->input('query');

        $admins = Administrator::query();

        if ($query) {
            $admins->where(function ($q) use ($query): void {
                $q->where('name', 'ILIKE', "%{$query}%")
                    ->orWhere('username', 'ILIKE', "%{$query}%")
                    ->orWhere('email', 'ILIKE', "%{$query}%");
            });
        }

        $admins = $admins->orderBy('id', 'asc')->get();
        
        return view('pages.admin.manage-admins', ['admins' => $admins, 'query' => $query]);
    }

    public function createAdmin(): View
    {
        if (!$this->isSuperAdmin()) {
            abort(404);
        }

        return view('pages.admin.create-admin');
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        if (!$this->isSuperAdmin()) {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:administrator,username',
            'email' => 'required|email|unique:administrator,email',
            'password' => 'required|string|min:8|confirmed',
            'picture' => 'nullable|mimes:png,jpg,jpeg,gif|max:2048',
        ]);

        $fileName = null;

        if ($request->hasFile('picture') && $request->file('picture')->isValid()) {
            $fileName = FileController::store($request->file('picture'), 'profile');
        } else {
            $fileName = FileController::$default;
        }

        Administrator::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'picture' => $fileName,
            'role' => 'Moderator',
        ]);

        return redirect()->route('admin.manage')->with('success', 'Administrator created successfully.');
    }

    public function deleteAdmin(Administrator $admin): RedirectResponse
    {
        if (!$this->isSuperAdmin()) {
            abort(404);
        }

        // Prevent deleting SuperAdmin accounts
        if ($admin->role === 'SuperAdmin') {
            return redirect()->route('admin.manage')->with('error', 'SuperAdmin accounts cannot be deleted.');
        }

        // Prevent deleting yourself
        if ($admin->id === Auth::guard('admin')->id()) {
            return redirect()->route('admin.manage')->with('error', 'You cannot delete your own account.');
        }

        // Check if admin has created categories
        $categoriesCount = DB::table('category')->where('id_administrator', $admin->id)->count();
        if ($categoriesCount > 0) {
            return redirect()->route('admin.manage')->with('error', "Cannot delete this administrator. They have created {$categoriesCount} categories. Please reassign or delete those categories first.");
        }

        // Check if admin is managing auctions
        $auctionsCount = DB::table('manage_auction')->where('id_administrator', $admin->id)->count();
        if ($auctionsCount > 0) {
            return redirect()->route('admin.manage')->with('error', "Cannot delete this administrator. They are managing {$auctionsCount} auctions. Please reassign those auctions first.");
        }

        // Disable the anonymize trigger and delete
        DB::statement('ALTER TABLE administrator DISABLE TRIGGER anonymize_admin_data');
        $admin->delete();
        DB::statement('ALTER TABLE administrator ENABLE TRIGGER anonymize_admin_data');

        return redirect()->route('admin.manage')->with('success', 'Administrator deleted successfully.');
    }

    public function editAdmin(Administrator $admin): View
    {
        $currentAdmin = Auth::guard('admin')->user();
        
        // Allow editing own profile or if SuperAdmin
        if ($currentAdmin->id !== $admin->id && !$this->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }

        return view('pages.admin.edit-admin', ['admin' => $admin]);
    }

    public function updateAdmin(Request $request, Administrator $admin): RedirectResponse
    {
        $currentAdmin = Auth::guard('admin')->user();
        
        // Allow editing own profile or if SuperAdmin
        if ($currentAdmin->id !== $admin->id && !$this->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:administrator,username,' . $admin->id,
            'email' => 'required|email|unique:administrator,email,' . $admin->id,
            'picture' => 'nullable|mimes:png,jpg,jpeg,gif|max:2048',
        ];

        // Only validate password if provided
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }

        // Only SuperAdmin can change roles, and cannot change their own role
        if ($request->has('role') && $this->isSuperAdmin() && $currentAdmin->id !== $admin->id) {
            $rules['role'] = 'required|in:Moderator,SuperAdmin';
        }

        $request->validate($rules);

        $updateData = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
        ];

        // Handle picture upload
        if ($request->hasFile('picture') && $request->file('picture')->isValid()) {
            $fileName = FileController::store($request->file('picture'), 'profile');
            $updateData['picture'] = $fileName;
        }

        // Update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        // Update role if allowed
        if ($request->has('role') && $this->isSuperAdmin() && $currentAdmin->id !== $admin->id) {
            $updateData['role'] = $request->role;
        }

        $admin->update($updateData);

        return redirect()->route('admin.show', $admin->id)->with('success', 'Administrator updated successfully.');
    }
}
