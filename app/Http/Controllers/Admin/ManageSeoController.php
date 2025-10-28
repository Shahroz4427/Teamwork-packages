<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManageSeoForPage;
use App\Models\Service;
use Illuminate\Http\Request;

class ManageSeoController extends Controller
{

    public function index(Request $request)
    {
        $recordsPerPage = $request->input('records', 10);
        $sortOrder = $request->input('sort', 'asc');
        $pages = ManageSeoForPage::orderBy('id', $sortOrder)
            ->paginate($recordsPerPage);

        return view('admin.seo.index')->with(compact('pages', 'sortOrder'));
    }

    public function create()
    {
        $services = Service::all();
        return view('admin.seo.create',compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'page' => 'required|string|unique:manage_seo_for_pages,page',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'keywords' => 'required|string',
        ]);

        ManageSeoForPage::create($request->only(['page', 'title', 'description', 'keywords']));

        return redirect()->route('seo.index')->with('success', 'SEO Tag created successfully.');
    }

    public function edit($id)
    {
        $seo = ManageSeoForPage::findOrFail($id);
        $services = Service::all();

        return view('admin.seo.edit', compact('seo', 'services'));
    }

    public function update(Request $request, ManageSeoForPage $seo)
    {
        $request->validate([
            'page' => 'required|string|unique:manage_seo_for_pages,page,' . $seo->id,
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'keywords' => 'required|string',
        ]);

        $seo->update($request->only(['page', 'title', 'description', 'keywords']));

        return redirect()->route('seo.index',$seo->id)->with('success', 'SEO Tag updated successfully.');
    }


    public function destroy(ManageSeoForPage $seo)
    {
        $seo->delete();
        return redirect()->route('seo.index')->with('success', 'SEO Tag updated successfully.');
    }

}
