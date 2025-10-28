<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GlobalTag;
use Illuminate\Http\Request;

class ManageTagController extends Controller
{
    public function index(Request $request)
    {
        $recordsPerPage = $request->input('records', 10);
        $sortOrder = $request->input('sort', 'asc');
        $tags = GlobalTag::orderBy('id', $sortOrder)
            ->paginate($recordsPerPage);
        return view('admin.global.tags.index',compact('tags'));
    }

    public function create()
    {
        return view('admin.global.tags.create');
    }

    public function store(Request $request)
    {
        $tagCount = GlobalTag::count();
        if ($tagCount >= 6) {
            return redirect()->route('tags.index')->with('error', 'You cannot create more than 6 tags.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Create the new tag
        GlobalTag::create([
            'name' => $request->name,
        ]);

        return redirect()->route('tags.index')->with('success', 'Tag created successfully!');
    }


    public function edit(GlobalTag $tag)
    {
        return view('admin.global.tags.edit', compact('tag'));
    }

    public function update(Request $request, GlobalTag $tag)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $tag->update([
            'name' => $request->name,
        ]);

        return redirect()->route('tags.index')->with('success', 'Tag updated successfully!');
    }

    public function destroy(GlobalTag $tag)
    {
        $tag->delete();

        return redirect()->route('tags.index')->with('success', 'Tag deleted successfully!');
    }
}
