<?php

namespace App\Http\Controllers;

use App\Models\Ebook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class contr extends Controller
{
    public function index() {
        $ebooks = Ebook::orderBy('likes','desc')
            ->take(5)
            ->get();
        $ethor = Ebook::all();
        return view('index', compact('ebooks'));
    }

    public function show($id)     {
        $ebook = Ebook::findOrFail($id); // Find by ID or throw 404 if not found
        return view('full', compact('ebook')); // Pass the user to the view
    }

    public function showLoginForm(){
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('name', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->intended('/home');
        }
        return back()->withErrors([
            'name' => 'Invalid credentials.',
        ])->withInput();
    }

    public function destroy($id){
        $ebook = Ebook::findOrFail($id);
        $ebook->delete();

        return redirect()->route('goback')->with('success', 'Book deleted successfully.');
    }

    public function edit($id)
    {
        $ebook = Ebook::findOrFail($id);
        if (Auth::check() && (Auth::user()->id == $ebook->author || Auth::user()->id == 1)) {
            return view('edit', compact('ebook'));
        } else {
            return redirect()->route('goback');
        }
    }

    public function update(Request $request, $id)
    {
        $ebook = Ebook::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'descript' => 'nullable|string',
        ]);

        $ebook->update($validated);

        return redirect()->route('goback')->with('success', 'Item updated successfully!');
    }

    public function add()
    {
        if (Auth::check()) {
            return view('add');
        } else {
            return redirect()->route('goback');
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['author'] = Auth::user()->id;

        Ebook::create($validated);
        return redirect()->route('goback')->with('success', 'Item created successfully!');
    }
}
