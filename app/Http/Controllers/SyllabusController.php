<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\Request;

class SyllabusController extends Controller
{

    public function InfoScholarshipStore(Request $request)
    {
        $request->validate([
            'heading'  => 'nullable|string',
            'subheading'  => 'nullable|string',
            'title'  => 'nullable|string|max:255',
            'subtitle'  => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'rank'              => 'nullable|string|max:50',
            'benefit_title'     => 'nullable|string|max:255',
            'benefit_description' => 'nullable|string',
            'amount'            => 'nullable|string|max:100',
            'status'            => 'required|in:active,inactive',
        ]);

        Scholarship::create([
            'heading'    => $request->heading,
            'sub_heading'    => $request->subheading,
            'title'    => $request->title,
            'subtitle'    => $request->subtitle,
            'description'      => $request->description ?? '',
            'rank' => $request->rank,
            'benefit_title' => $request->benefit_title,
            'benefit_description' => $request->benefit_description,
            'amount' => $request->amount,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.scholarship.index')
            ->with('success', 'Scholarship slab added successfully 🎉');
    }

    public function InfoScholarshipList()
    {
        $slabs = Scholarship::latest()->get();
        return view('admin.scholarship.list', compact('slabs'));
    }

    public function infoScholarshipEdit($id)
    {
        $slab = Scholarship::findOrFail($id);
        return view('admin.scholarship.edit', compact('slab'));
    }

    public function infoScholarshipUpdate(Request $request, $id)
    {
        $request->validate([
             'heading'  => 'nullable|string',
            'subheading'  => 'nullable|string',
            'title'  => 'nullable|string|max:255',
            'subtitle'  => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'rank'              => 'nullable|string|max:50',
            'benefit_title'     => 'nullable|string|max:255',
            'benefit_description' => 'nullable|string',
            'amount'            => 'nullable|string|max:100',
            'status'            => 'required|in:active,inactive',
        ]);

        $slab = Scholarship::findOrFail($id);

        $slab->update([
            'heading'    => $request->heading,
            'sub_heading'    => $request->subheading,
            'title'    => $request->title,
            'subtitle'    => $request->subtitle,
            'description'      => $request->description ?? '',
            'rank' => $request->rank,
            'benefit_title' => $request->benefit_title,
            'benefit_description' => $request->benefit_description,
            'amount' => $request->amount,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.scholarship.index')
            ->with('success', 'Scholarship slab updated successfully ✅');
    }

    public function infoScholarshipDelete($id)
    {
        Scholarship::findOrFail($id)->delete();

        return back()->with('success', 'Scholarship slab deleted successfully 🗑️');
    }
}
