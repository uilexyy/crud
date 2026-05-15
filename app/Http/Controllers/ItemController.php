<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(): View
    {
        $items = Item::latest()->paginate(10);

        return view('items.index', compact('items'));
    }

    public function create(): View
    {
        if (Auth::user()->isAdmin()) {
            abort(403, 'Admins cannot create items.');
        }

        return view('items.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (Auth::user()->isAdmin()) {
            abort(403, 'Admins cannot create items.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        Item::create($validated);

        return to_route('items.index')->with('success', 'Item created successfully.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Only admins can delete items.');
        }

        $item->delete();

        return to_route('items.index')->with('success', 'Item deleted successfully.');
    }
}
