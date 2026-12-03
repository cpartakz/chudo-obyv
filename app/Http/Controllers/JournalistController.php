<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller; // <-- Добавили сюда
use App\Models\Text;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class JournalistController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        return view('journalist.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'heading' => 'required|max:255',
            'text' => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        Text::create([
            'heading' => $request->heading,
            'text' => $request->text,
            'category_id' => $request->category_id,
            'user_id' => Auth::id(),
        ]);

        return redirect('/')->with('success', 'Статья успешно опубликована!');
    }
}