<?php

namespace App\Http\Controllers;

use App\Models\Syllabus;
use Illuminate\Http\Request;

class SyllabusAdminController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'heading' => 'nullable|string|max:255',
            'subheading' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'sub-title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive,upcoming',
        ]);

        $data = [
            'heading' => $request->heading,
            'sub_heading' => $request->subheading,
            'title' => $request->title,
            'sub_title' => $request->input('sub-title'),
            'description' => $request->description,
            'status' => $request->status,
        ];

        $existing = Syllabus::whereNotNull('heading')->first();

        if ($existing && !$request->heading) {
            unset($data['heading']);
            unset($data['sub_heading']);
        }

        Syllabus::create($data);

        return back()->with('success', 'Syllabus added successfully!');
    }

    public function edit($id)
    {
        $section = Syllabus::findOrFail($id);
        return view('admin.syllabus.edit', compact('section'));
    }

    public function list()
    {
        $syllabus = Syllabus::all();

        return view('admin.syllabus.list', compact('syllabus'));
    }


    public function update(Request $request, $id)
    {
        $syllabus = Syllabus::findOrFail($id);

        $request->validate([
            'heading'  => 'nullable|string',
            'subheading'  => 'nullable|string',
            'title'  => 'nullable|string|max:255',
            'subtitle'  => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'status' => 'nullable|in:active,inactive'
        ]);

        $syllabus->update([
            'heading'    => $request->heading,
            'sub_heading'    => $request->subheading,
            'title'    => $request->title,
            'subtitle'    => $request->subtitle,
            'description'      => $request->description ?? '',
            'status'   => $request->status,
        ]);

        return redirect()->back()->with('success', 'content Updated Successfully!');
    }

    public function delete($id)
    {
        $event = Syllabus::find($id);

        $event->delete();

        return redirect()->back()->with('success', 'Content deleted successfully.');
    }

}
