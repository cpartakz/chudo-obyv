<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Category;
use App\Models\Text;

class CategoryController extends Controller
{
    // Страница со списком всех категорий
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // Страница с одной выбранной категорией
    public function show($id)
    {
        $category = Category::findOrFail($id);
        $texts = Text::where('category_id', $id)->with(['user', 'category'])->latest()->paginate(10);
        return view('index', compact('texts', 'category'));
    }
}