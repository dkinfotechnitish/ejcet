<?php

namespace App\Http\Controllers;

use App\Models\AboutPageSection;
use Illuminate\Http\Request;

class AboutController extends Controller
{

    public function AboutSectionList()
    {
        $sections = AboutPageSection::get();
        return view('admin.about.list', compact('sections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'           => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'sub_description'     => 'nullable|string',
            'status'          => 'required|in:active,inactive',
        ]);

        AboutPageSection::Create(
            [
                'title'           => $request->title ?? '',
                'description'     => $request->description ?? '',
                'sub_description'     => $request->sub_description ?? '',
                'status'          => $request->status,
            ]
        );

        return redirect()->back()->with('success', 'Section saved successfully');
    }

    public function edit($id)
    {
        $section = AboutPageSection::findOrFail($id);

        return view('admin.about.edit', compact('section'));
    }

    public function update(Request $request, $id)
    {
        $section = AboutPageSection::findOrFail($id);

        $request->validate([
            'title'           => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'sub_description'     => 'nullable|string',
            'status'          => 'required|in:active,inactive',
        ]);

        $section->update([
            'title'           => $request->title ?? '',
            'description'     => $request->description ?? '',
            'sub_description'     => $request->sub_description ?? '',
            'status'          => $request->status,
        ]);

        return redirect()
            ->route('admin.about.index')
            ->with('success', 'Section updated successfully');
    }

    public function destroy($id)
    {
        $section = AboutPageSection::findOrFail($id);
        $section->delete();

        return redirect()
            ->back()
            ->with('success', 'Section deleted successfully');
    }
}
