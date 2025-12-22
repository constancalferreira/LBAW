<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class CategoryController extends Controller
{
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
        return Auth::guard('admin')->user()?->role === 'SuperAdmin';
    }

    private function unauthorizedResponse(): RedirectResponse
    {
        return redirect('/')->with('error', 'You do not have administrative privileges.');
    }

    /**
     * Display a listing of the categories.
     */
    public function index(): View|RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $categories = Category::with('administrator')->orderBy('id', 'asc')->get();
        return view('pages.admin.categories.index', ['categories' => $categories]);
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(): View|RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        return view('pages.admin.categories.create');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $request->validate([
            'name' => 'required|string|max:250|unique:category,name',
            'description' => 'required|string|max:500',
        ]);

        Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'id_administrator' => Auth::guard('admin')->id(),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category): View|RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        return view('pages.admin.categories.edit', ['category' => $category]);
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $request->validate([
            'name' => 'required|string|max:250|unique:category,name,' . $category->id,
            'description' => 'required|string|max:500',
            'id_administrator' => 'nullable|exists:administrator,id',
        ]);

        $updateData = [
            'name' => $request->name,
            'description' => $request->description,
        ];

        // Only SuperAdmins can reassign categories
        if ($request->has('id_administrator') && $this->isSuperAdmin()) {
            $updateData['id_administrator'] = $request->id_administrator;
        }

        $category->update($updateData);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        // Check if category has auctions
        if ($category->auctions()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Cannot delete category with existing auctions.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
