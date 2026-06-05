<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSection;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $sections = CourseSection::orderBy('title')->get();

        return view('admin.course.index', compact('sections'));
    }

    public function indexCategory()
    {
        $sections = CourseSection::orderBy('title')->get();

        return view('admin.course.index-category', compact('sections'));
    }

    public function CourseCategory(Request $request)
    {
        $request->validate([
            'heading'  => 'nullable|string',
            'subheading'  => 'nullable|string',
            'note'  => 'nullable|string',
            'title'  => 'nullable|string|max:255',
            'subtitle'  => 'nullable|string',
            'order'  => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->only('heading', 'subheading', 'note', 'title', 'subtitle', 'status', 'apply_link');

        if ($request->filled('order')) {
            $data['order'] = $request->order;
        }

        CourseSection::create($data);
        return back()->with('success', 'Course Category added successfully.');
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'section_id' => 'required|exists:course_sections,id',
            'name'       => 'nullable|string|max:255',
            'duration'   => 'nullable|string|max:50',
            'eligibility' => 'nullable|string',
        ]);

        Course::create($request->only(
            'section_id',
            'name',
            'duration',
            'eligibility',
        ));

        return back()->with('success', 'Course added successfully.');
    }

    public function list()
    {
        $courseData = CourseSection::with('courses')->get();

        return view('admin.course.list', compact('courseData'));
    }

    public function listCategory()
    {
        $sections = CourseSection::get();

        return view('admin.course.list-category', compact('sections'));
    }

    public function edit($id)
    {
        $courseData   = Course::findOrFail($id);

        return view('admin.course.edit', compact('courseData'));
    }

    public function editCategory($id)
    {
        $course   = CourseSection::findOrFail($id);

        return view('admin.course.edit-category', compact('course'));
    }

    public function updateCategory(Request $request, $id)
    {
        $section = CourseSection::findOrFail($id);

        $request->validate([
            'title'      => 'nullable|string|max:255',
            'subtitle'   => 'nullable|string',
            'apply_link' => 'nullable|string',
            'order' => 'nullable',

            'status'     => 'required|in:active,inactive',
        ]);

        $section->update($request->all());

        return back()->with('success', 'Course category updated successfully');
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $request->validate([
            'section_id'  => 'required|exists:course_sections,id',
            'name'        => 'required|string|max:255',
            'duration'    => 'required|string|max:100',
            'eligibility' => 'nullable|string',
        ]);

        $course->update($request->all());

        return redirect()->route('admin.course.list')
            ->with('success', 'Course updated successfully');
    }

    public function destroyCategory($id)
    {
        $section = CourseSection::findOrFail($id);

        $section->courses()->delete();

        $section->delete();

        return back()->with('success', 'Course category and all related courses deleted successfully');
    }


    public function destroy($id)
    {
        Course::findOrFail($id)->delete();
        return back()->with('success', 'Course deleted successfully');
    }
}
