<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{

    public function index(Request $request)
    {
        $recordsPerPage = $request->input('records', 10);
        $sortOrder = $request->input('sort', 'desc');
        $faqs = Faq::orderBy('id', $sortOrder)
            ->paginate($recordsPerPage);

        return view('admin.faqs.index')->with(compact('faqs', 'sortOrder'));
    }

    public function create(){

        return view('admin.faqs.create');
    }

    public function edit(Faq $faq){

        return view('admin.faqs.edit')->with(compact('faq'));
    }

    public function store(Request $request)
    {
        // Check if there are already 6 FAQs
        if (Faq::count() >= 6) {
            return redirect()->route('faq.index')->with('error', 'You cannot add more than 6 FAQs.');
        }
    
        // Validate the request data
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string|max:1500',
        ]);
    
        // Create the new FAQ
        Faq::create($validated);
    
        return redirect()->route('faq.index')->with('success', 'FAQ created successfully.');
    }
    
    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string|max:1500',
        ]);
    

        $faq->update($validated);
    
        return redirect()->route('faq.index')->with('success', 'FAQ updated successfully.');
    }
    
    public function destroy(Faq $faq)
    {

        $faq->delete();
    
        return redirect()->route('faq.index')->with('success', 'FAQ deleted successfully.');
    }
}
