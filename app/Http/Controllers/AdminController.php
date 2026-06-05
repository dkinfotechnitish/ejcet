<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSection;
use App\Models\CurrentEvent;
use App\Models\institute;
use App\Models\notice;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function viewMaster()
    {

        $courseCount = CourseSection::count('title');
        $degreeCount = Course::count('name');
        $collegeCount = institute::count('institute_name');
        $collegeStateCount = institute::distinct()->count('state');
        $collegeDistrictCount = institute::distinct()->count('district');
        $rankCount = Scholarship::count('rank');
        $benefitCount = Scholarship::count('benefit_title');

        return view('admin.master', compact('courseCount', 'degreeCount', 'rankCount', 'benefitCount', 'collegeCount', 'collegeDistrictCount', 'collegeStateCount'));
    }

    public function HomeSubmitNotice(Request $request)
    {
        $request->validate([
            'heading'  => 'nullable|string',
            'title'  => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'file'   => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'gif'    => 'nullable|file|mimes:gif|max:2048',
            'status' => 'required',
            'modal_content' => 'nullable|string',
            'btn_txt' => 'nullable|string|max:255',
            'btn_link' => 'nullable|string',
            'is_modal' => 'nullable|boolean',
        ]);

        $gifName = null;

        if ($request->hasFile('gif')) {
            $gifName = time() . '_' . $request->gif->getClientOriginalName();
            $request->gif->move(public_path('uploads/notice/gif'), $gifName);
        }

        $fileName = null;

        if ($request->hasFile('file')) {
            $fileName = time() . '_' . $request->file('file')->getClientOriginalName();
            $request->file('file')->move(public_path('uploads/notice'), $fileName);
        }

        notice::create([
            'heading'    => $request->heading,
            'title'    => $request->title,
            'content'  => $request->description ?? '',
            'document' => $fileName ?? '',
            'gif'      =>  $gifName ?? '',
            'status'   => $request->status,
            'modal_content' => $request->modal_content ?? '',
            'btn_txt' => $request->btn_txt ?? '',
            'btn_link' => $request->btn_link ?? '',
            'is_modal' => $request->is_modal ?? false,
        ]);


        return redirect()->back()->with('success', 'Public Notice Added Successfully!');
    }

    public function noticeList()
    {
        $notices = Notice::orderBy('id', 'desc')->get();
        return view('admin.home.notice-list', compact('notices'));
    }

    public function editNotice($id)
    {
        $notice = Notice::findOrFail($id);
        return view('admin.home.edit-notice', compact('notice'));
    }

    public function updateNotice(Request $request, $id)
    {
        $notice = Notice::findOrFail($id);

        $request->validate([
            'heading'  => 'nullable|string',
            'title'  => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'file'   => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'gif'    => 'nullable|file|mimes:gif|max:2048',
            'status' => 'required|in:active,inactive,upcoming',
            'modal_content' => 'nullable|string',
            'btn_txt' => 'nullable|string|max:255',
            'btn_link' => 'nullable|string',
            'is_modal' => 'nullable|boolean',
        ]);

        $fileName = $notice->document;
        if ($request->hasFile('file')) {
            if ($notice->document && file_exists(public_path('uploads/notice/' . $notice->document))) {
                unlink(public_path('uploads/notice/' . $notice->document));
            }

            $docFile = $request->file('file');
            $fileName = time() . '_' . $docFile->getClientOriginalName();
            $docFile->move(public_path('uploads/notice'), $fileName);
        }

        $gifName = $notice->gif;
        if ($request->hasFile('gif')) {
            if ($notice->gif && file_exists(public_path('uploads/notice/gif/' . $notice->gif))) {
                unlink(public_path('uploads/notice/gif/' . $notice->gif));
            }

            $gifFile = $request->file('gif');
            $gifName = time() . '_' . $gifFile->getClientOriginalName();
            $gifFile->move(public_path('uploads/notice/gif'), $gifName);
        }

        $notice->update([
            'heading'    => $request->heading,
            'title'    => $request->title,
            'content'      => $request->description ?? '',
            'document' => $fileName,
            'gif'      => $gifName,
            'status'   => $request->status,
            'modal_content' => $request->modal_content ?? '',
            'btn_txt' => $request->btn_txt ?? '',
            'btn_link' => $request->btn_link ?? '',
            'is_modal' => $request->is_modal ?? false,
        ]);

        return redirect()->back()->with('success', 'Public Notice Updated Successfully!');
    }

    public function deleteNotice($id)
    {
        $notice = Notice::find($id);

        if (!$notice) {
            return redirect()->back()->with('error', 'Notice not found.');
        }

        if ($notice->file) {
            $file_path = public_path('uploads/notices/' . $notice->file);
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        if ($notice->gif) {
            $gif_path = public_path('uploads/notices/gif' . $notice->gif);
            if (file_exists($gif_path)) {
                unlink($gif_path);
            }
        }

        $notice->delete();

        return redirect()->back()->with('success', 'Notice deleted successfully.');
    }

    public function HomeSubmitEvent(Request $request)
    {
        $request->validate([
            'title'       => 'nullable|string|max:255',
            'heading'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'file'        => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'gif'         => 'nullable|file|mimes:gif|max:2048',
            'status'      => 'required',
            'modal_content' => 'nullable|string',
            'btn_txt' => 'nullable|string|max:255',
            'btn_link' => 'nullable|string',
            'is_modal' => 'nullable|boolean',
        ]);

        $fileName = null;
        if ($request->hasFile('file')) {
            $fileName = time() . '_' . $request->file('file')->getClientOriginalName();
            $request->file('file')->move(public_path('uploads/event/docs'), $fileName);
        }

        $gifName = null;
        if ($request->hasFile('gif')) {
            $gifName = time() . '_' . $request->gif->getClientOriginalName();
            $request->gif->move(public_path('uploads/event/gif'), $gifName);
        }

        CurrentEvent::create([
            'title'       => $request->title,
            'heading'    => $request->heading,
            'content' => $request->description,
            'document'    => $fileName,
            'gif'         => $gifName,
            'status'      => $request->status,
            'modal_content' => $request->modal_content ?? '',
            'btn_txt' => $request->btn_txt ?? '',
            'btn_link' => $request->btn_link ?? '',
            'is_modal' => $request->is_modal ?? false,
        ]);

        return back()->with('success', 'Event Added Successfully!');
    }

    public function eventList()
    {
        $events = CurrentEvent::orderBy('id', 'desc')->get();
        return view('admin.home.current-event-list', compact('events'));
    }

    public function EditEvent($id)
    {
        $event = CurrentEvent::findOrFail($id);
        return view('admin.home.edit-current-event', compact('event'));
    }

    public function UpdateEvent(Request $request, $id)
    {
        $event = CurrentEvent::findOrFail($id);

        $request->validate([
            'heading'  => 'nullable|string',
            'title'  => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'file'   => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'gif'    => 'nullable|file|mimes:gif|max:2048',
            'status' => 'required|in:active,inactive,upcoming',
            'modal_content' => 'nullable|string',
            'btn_txt' => 'nullable|string',
            'btn_link' => 'nullable|string',
            'is_modal' => 'nullable|boolean',

        ]);

        $fileName = $event->document;
        if ($request->hasFile('file')) {
            if ($event->document && file_exists(public_path('uploads/event/' . $event->document))) {
                unlink(public_path('uploads/event/' . $event->document));
            }

            $docFile = $request->file('file');
            $fileName = time() . '_' . $docFile->getClientOriginalName();
            $docFile->move(public_path('uploads/event'), $fileName);
        }

        $gifName = $event->gif;
        if ($request->hasFile('gif')) {
            if ($event->gif && file_exists(public_path('uploads/event/gif/' . $event->gif))) {
                unlink(public_path('uploads/event/gif/' . $event->gif));
            }

            $gifFile = $request->file('gif');
            $gifName = time() . '_' . $gifFile->getClientOriginalName();
            $gifFile->move(public_path('uploads/event/gif'), $gifName);
        }

        $event->update([
            'heading'    => $request->heading,
            'title'    => $request->title,
            'content'      => $request->description ?? '',
            'document' => $fileName,
            'gif'      => $gifName,
            'status'   => $request->status,
            'modal_content' => $request->modal_content ?? '',
            'btn_txt' => $request->btn_txt ?? '',
            'btn_link' => $request->btn_link ?? '',
            'is_modal' => $request->is_modal ?? false,
        ]);

        return redirect()->back()->with('success', 'Public Notice Updated Successfully!');
    }

    public function DeleteEvent($id)
    {
        $event = CurrentEvent::find($id);

        if (!$event) {
            return redirect()->back()->with('error', 'Notice not found.');
        }

        if ($event->file) {
            $file_path = public_path('uploads/event/' . $event->file);
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        if ($event->gif) {
            $gif_path = public_path('uploads/event/gif' . $event->gif);
            if (file_exists($gif_path)) {
                unlink($gif_path);
            }
        }

        $event->delete();

        return redirect()->back()->with('success', 'Notice deleted successfully.');
    }
}
