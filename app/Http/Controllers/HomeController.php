<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller; // <-- Добавили сюда
use App\Models\Text;

class HomeController extends Controller
{
    public function index()
    {
        $texts = Text::with(['user', 'category'])->latest()->paginate(10);
        return view('index', compact('texts'));
    }
}