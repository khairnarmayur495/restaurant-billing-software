<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $items = MenuItem::latest()->paginate(10);
        return view('menu.index', compact('items'));
    }

    public function create()
    {
        return view('menu.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:100',
            'category'     => 'required|string|max:50',
            'price'        => 'required|numeric|min:0.01',
            'is_available' => 'boolean',
        ]);

        $data['is_available'] = $request->boolean('is_available');
        MenuItem::create($data);

        return redirect()->route('menu.index')->with('success', 'Menu item added successfully.');
    }

    public function edit(MenuItem $menu)
    {
        return view('menu.edit', compact('menu'));
    }

    public function update(Request $request, MenuItem $menu)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:100',
            'category'     => 'required|string|max:50',
            'price'        => 'required|numeric|min:0.01',
            'is_available' => 'boolean',
        ]);

        $data['is_available'] = $request->boolean('is_available');
        $menu->update($data);

        return redirect()->route('menu.index')->with('success', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menu)
    {
        $menu->update(['is_available' => false]);
        return redirect()->route('menu.index')->with('success', 'Menu item deactivated.');
    }
}