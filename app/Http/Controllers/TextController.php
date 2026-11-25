<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Text;
use App\Models\Category;

class TextController extends Controller
{
    public function create() 
    {
        $categories = Category::all(); 
        return view('components.journalist', compact('categories'));
    }

    public function store(Request $request) 
    {
        $request->validate([
            'heading' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'text' => 'required',
        ]);

        Text::create([
            'heading' => $request->heading,
            'text' => $request->text,
            'category_id' => $request->category_id,
            'user_id' => auth()->id(), 
        ]);

        return redirect('/')->with('success', 'Статья успешно опубликована!');
    }
}