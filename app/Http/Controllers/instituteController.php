<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\CourseSection;
use App\Models\institute;
use Illuminate\Http\Request;

class instituteController extends Controller
{

    public function participatingInstitute(Request $request)
    {
        $query = institute::query();
        $courseName = CourseSection::all();

        $headData = College::whereIn('status', ['active', 'upcoming'])
            ->where(function ($q) {
                $q->where(function ($q2) {
                    $q2->whereNull('heading')
                        ->orWhere('heading', '');
                })->where(function ($q3) {
                    $q3->whereNull('disclaimer')
                        ->orWhere('disclaimer', '');
                });
            })
            ->get();


            $stateData = institute::select('state')->distinct()->get();
            $courseData = institute::select('course_name')->distinct()->get();

        if ($request->filled('course')) {
            $query->where('course_name', 'like', '%' . $request->course . '%');
        }
        if ($request->filled('institute_name')) {
            $query->where('institute_name', 'like', '%' . $request->institute_name . '%');
        }
        if ($request->filled('state')) {
            $query->where('state', 'like', '%' . $request->state . '%');
        }

       $institutes = $query->whereIn('status', ['active', 'upcoming'])->paginate(20);
        if ($request->ajax()) {
            return view('institute_table', compact('institutes'))->render();
        }

        return view('institute', compact('institutes', 'courseName', 'headData', 'stateData', 'courseData'));
    }
}
