<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display the admin menu management page.
     */
    public function index()
    {
        $menuItems = MenuItem::orderBy('type')->orderBy('name')->get();
        $dishTypes = MenuItem::dishTypes();
        return view('admin.menu', compact('menuItems', 'dishTypes'));
    }

    /**
     * Store a new dish.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|string|in:' . implode(',', array_keys(MenuItem::dishTypes())),
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('dishes', 'public');
        }

        MenuItem::create($data);
        return back()->with('success', 'Dish added successfully!');
    }

    /**
     * Update an existing dish.
     */
    public function update(Request $request, MenuItem $menu)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|string|in:' . implode(',', array_keys(MenuItem::dishTypes())),
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $data['image'] = $request->file('image')->store('dishes', 'public');
        }

        $menu->update($data);
        return back()->with('success', 'Dish updated successfully!');
    }

    /**
     * Toggle dish availability (available / unavailable).
     */
    public function toggleAvailability(MenuItem $menu)
    {
        $menu->update(['is_available' => !$menu->is_available]);
        $status = $menu->is_available ? 'available' : 'unavailable';
        return back()->with('success', "Dish marked as {$status}!");
    }

    /**
     * Delete a dish and its image.
     */
    public function destroy(MenuItem $menu)
    {
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        $menu->delete();
        return back()->with('success', 'Dish deleted!');
    }
}
