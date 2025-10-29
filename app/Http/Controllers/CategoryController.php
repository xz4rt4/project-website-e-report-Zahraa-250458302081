<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function IndexCategory(){
        $category = Category::all();
        return view('admin.category.indexcategory', compact('category'));
    }
    public function createCategory(Request $request){
        Category::create([
            'category' => $request->category,
            'slug' => Str::slug($request->category),
        ]);

        return redirect()->back()->with('success',"Data $request->category Berhasil Ditambahkan");
    }
    public function updateCategory(Request $request){
        $category = Category::findOrFail($request->id);
        $category->update([
            'category' => $request->category,
            'slug' => Str::slug($request->category),
        ]);

         return redirect()->back()->with('success',"Data $request->category Berhasil Di-Update");
    }
    public function deleteCategory(Request $request){
        $category = Category::findOrFail($request->id);
        $category->delete();
        return redirect()->back()->with('delete',"Data $request->category Berhasil Dihapus");
    }
}
