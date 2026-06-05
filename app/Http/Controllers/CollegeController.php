<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\institute;
use Illuminate\Http\Request;

class CollegeController extends Controller
{
    public function CollegeStore(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'name' => 'required|string',
            'course' => 'required|string',
            'university' => 'required|string',
            'state' => 'required|string',
            'district' => 'required|string',
            'pin' => 'required',
            'itype' => 'nullable|string',
            'atype' => 'nullable|string',
        ]);

        institute::create([
            'institute_code' => $request->code,
            'institute_name' => $request->name,
            'course_name' => $request->course,
            'university' => $request->university,
            'state' => $request->state,
            'district' => $request->district,
            'pincode' => $request->pin,
            'institute_type' => $request->itype ?? '',
            'aggradation_type' => $request->atype ?? '',
        ]);

        return back()->with('success', 'College added successfully.');
    }

    public function CollegeList(Request $request)
    {
        $query = institute::query();

        if ($request->filled('institute_name')) {
            $query->where('institute_name', 'like', '%' . $request->institute_name . '%');
        }

        if ($request->filled('state')) {
            $query->where('state', 'like', '%' . $request->state . '%');
        }

        if ($request->filled('district')) {
            $query->where('district', 'like', '%' . $request->district . '%');
        }

        $CollegeData = $institutes = $query->paginate(20);

        return view('admin.colleges.list', compact('CollegeData'));
    }

    public function CollegelistSecond(Request $request){
        $query = institute::all();
        return view('admin.colleges.second-list', compact('query'));
    }

    public function editCollege($id)
    {
        $college = institute::findOrFail($id);
        return view('admin.colleges.edit', compact('college'));
    }

    public function updateCollege(Request $request, $id)
    {
        $request->validate([
            'code' => 'nullable|string',
            'name' => 'nullable|string',
            'course' => 'nullable|string',
            'address' => 'nullable|string',
            'university' => 'nullable|string',
            'state' => 'nullable|string',
            'district' => 'nullable|string',
            'pin' => 'nullable',
            'itype' => 'nullable|string',
            'atype' => 'nullable|string',
        ]);

        $college = institute::findOrFail($id);

        $college->update([
            'institute_code' => $request->code,
            'institute_name' => $request->name,
            'course_name' =>$request->course,
            'address' => $request->address,
            'university' => $request->university,
            'state' => $request->state,
            'district' => $request->district,
            'pincode' => $request->pin,
            'institute_type' => $request->itype ?? '',
            'aggradation_type' => $request->atype ?? '',
            'status' => $request->status ?? $college->status
        ]);

        return redirect()
            ->route('admin.college.list')
            ->with('success', 'College updated successfully');
    }

    public function deleteCollege($id)
    {
        $college = institute::findOrFail($id);

        $college->delete();

        return redirect()
            ->back()
            ->with('success', 'College deleted successfully');
    }

    public function CollegeHeadStore(Request $request)
    {
        $request->validate([
            'heading'          => 'nullable|string',
            'subheading'      => 'nullable|string|max:255',
            'title'           => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'disclaimer'     => 'nullable|string',
            'status'          => 'required|in:active,inactive',
        ]);

        // return  $request->heading;

        College::Create(
            [
                'heading'        => $request->heading,
                'subheading'      => $request->subheading ?? '',
                'title'           => $request->title ?? '',
                'description'     => $request->description ?? '',
                'disclaimer'     => $request->disclaimer ?? '',
                'status'          => $request->status,
            ]
        );

        return redirect()->back()->with('success', 'Section saved successfully');
    }

    public function editHeadCollege(Request $request, $id)
    {
        $section = College::findOrFail($id);

        return view('admin.colleges.head_edit', compact('section'));
    }

    public function updateHeadCollege(Request $request, $id)
    {
        $section = College::findOrFail($id);

        $request->validate([
            'heading'           => 'nullable|string|max:255',
            'subheading'           => 'nullable|string|max:255',
            'title'           => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'disclaimer'     => 'nullable|string',
            'status'          => 'required|in:active,inactive',
        ]);

        $section->update([
            'heading'           => $request->heading ?? '',
            'subheading'           => $request->subheading ?? '',
            'title'           => $request->title ?? '',
            'description'     => $request->description ?? '',
            'disclaimer'     => $request->disclaimer ?? '',
            'status'          => $request->status,
        ]);

        return redirect()
            ->route('admin.college.head')
            ->with('success', 'Section updated successfully');
    }

    public function CollegeHeadList(Request $request)
    {
        $sections = College::where('status', 'active')->get();
        return view('admin.colleges.head_list', compact('sections'));
    }

    public function deleteHeadCollege($id)
    {
        $section = College::findOrFail($id);
        $section->delete();

        return redirect()
            ->back()
            ->with('success', 'Section deleted successfully');
    }
}
