<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function Store(Request $request)
    {
        $request->validate([
            'heading'       => 'nullable|string',
            'subheading'       => 'nullable|string',
            'title'       => 'nullable|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);

        Faq::create([
            'heading'       => $request->heading ?? '',
            'subheading'       => $request->subheading ?? '',
            'title'       => $request->title ?? '',
            'subtitle'    => $request->subtitle ?? '',
            'description' => $request->description ?? '',
            'status'      => $request->status,
        ]);

        return back()->with('success', 'FAQs added successfully');
    }

    public function List()
    {

        $bulletin = Faq::orderBy('id', 'desc')->get();
        return view('admin.faq.list', compact('bulletin'));
    }

    public function Edit($id)
    {
        $section = Faq::findOrFail($id);
        return view('admin.faq.edit', compact('section'));
    }

    public function Update(Request $request, $id)
    {
        $request->validate([
            'heading'       => 'nullable|string',
            'subheading'       => 'nullable|string',
            'title'       => 'nullable|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);

        $section = Faq::findOrFail($id);

        $section->update([
            'heading'       => $request->heading ?? '',
            'subheading'       => $request->subheading ?? '',
            'title'       => $request->title ?? '',
            'subtitle'    => $request->subtitle ?? '',
            'description' => $request->description ?? '',
            'status'      => $request->status,
        ]);

        return redirect()
            ->route('admin.faq.list')
            ->with('success', 'FAQs updated successfully');
    }

    public function Delete($id)
    {
        Faq::findOrFail($id)->delete();

        return redirect()
            ->back()
            ->with('success', 'FAQs deleted successfully');
    }


    public function ViewFaq()
    {
        $data = Faq::where('status', 'active')->whereNull('heading')
            ->orWhere('heading', '')->get();

        return view('faq', compact('data'));
    }
}
