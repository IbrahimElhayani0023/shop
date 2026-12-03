<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'category' => Category::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = $request->validate([
            'name' =>'required|string|min:3|max:255',
        ]);
        $validator['slug'] = Str::slug($request->name);
        
        $category = Category::create($validator);
        return response()->json([
            'messsage' => 'Category créé avec succès.',
            'category' => $category
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return response()->json([
            'category' => $category->products()->paginate(10)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        
        $validator = $request->validate([
            'name' =>'required|string|min:3|max:255',
        ]);

        $validator['slug'] = Str::slug($request->name);

        $category->update($validator);
        return response()->json([
            'messsage' => 'Category mis à jour avec succès.',
            'category' => $category
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json([
            'message' => 'Category supprimé avec succès'
        ]);
    }
}
