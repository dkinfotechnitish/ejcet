<?php

namespace App\Http\Controllers;

use App\Models\CandidateProfile;
use App\Models\Doc_announancement;
use App\Models\DocAnnounancement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocAnnouncementController extends Controller
{
    public function InfoDocAnnouncementStore(Request $request)
    {
        $request->validate([
            'title'              => 'nullable|string|max:255',
            'url'              => 'nullable|string|max:255',
            'gif'    => 'nullable|file|mimes:gif|max:2048',
            'syllabus_docs'      => 'nullable|file|mimes:pdf,doc,docx',
            'info_bulltin_docs'  => 'nullable|file|mimes:pdf,doc,docx',
            'status'             => 'required|in:active,inactive',
        ]);

        $gifPath = null;
        if ($request->hasFile('gif')) {
            $gifPath = time() . '_' . $request->gif->getClientOriginalName();
            $request->gif->move(public_path('uploads/doc/gif'), $gifPath);
        }

        $syllabusPath = null;
        if ($request->hasFile('syllabus_docs')) {
            $syllabusPath = time() . '_' . $request->syllabus_docs->getClientOriginalName();
            $request->syllabus_docs->move(public_path('uploads/doc/syllabus_docs'), $syllabusPath);
        }

        $DocAnnounancementPath = null;
          if ($request->hasFile('info_bulltin_docs')) {
            $DocAnnounancementPath = time() . '_' . $request->info_bulltin_docs->getClientOriginalName();
            $request->info_bulltin_docs->move(public_path('uploads/doc/info_bulltin_docs'), $DocAnnounancementPath);
        }

        DocAnnounancement::create([
            'title'             => $request->title ?? '',
            'url'             => $request->url ?? '',
            'gif'             => $gifPath ?? '',
            'syllabus_docs'     => $syllabusPath ?? '',
            'info_bulltin_docs' => $DocAnnounancementPath ?? '',
            'status'            => $request->status,
        ]);

        return redirect()
            ->route('admin.announcement.docs.index')
            ->with('success', 'Documents And Announancements created successfully.');
    }

    public function InfoDocAnnouncementList()
    {
        $docs = DocAnnounancement::orderBy('id', 'desc')->get();
        $profile = CandidateProfile::orderBy('id', 'desc')->get();
        return view('admin.document.list', compact('docs', 'profile'));
    }

    public function infoDocAnnouncementEdit($id)
    {
        $bulletin = DocAnnounancement::findOrFail($id);
        return view('admin.document.edit', compact('bulletin'));
    }

    public function infoDocAnnouncementUpdate(Request $request, $id)
    {
        $bulletin = DocAnnounancement::findOrFail($id);

        $request->validate([
            'title'             => 'nullable|string|max:255',
            'url'             => 'nullable|string|max:255',
            'gif'    => 'nullable|file|mimes:gif|max:2048',
            'syllabus_docs'     => 'nullable|file|mimes:pdf,doc,docx',
            'info_bulltin_docs' => 'nullable|file|mimes:pdf,doc,docx',
            'status'            => 'required|in:active,inactive',
        ]);

        $bulletin->title  = $request->title ?? '';
        $bulletin->url  = $request->url ?? '';
        $bulletin->status = $request->status ?? '';

        $fileName = $bulletin->gif;
        if ($request->hasFile('gif')) {
            if ($bulletin->gif && file_exists(public_path('uploads/doc/gif' . $bulletin->gif))) {
                unlink(public_path('uploads/doc/gif' . $bulletin->gif));
            }

            $docFile = $request->file('gif');
            $fileName = time() . '_' . $docFile->getClientOriginalName();
            $docFile->move(public_path('uploads/doc/gif'), $fileName);
        }

        $syllabusName = $bulletin->syllabus_docs;
        if ($request->hasFile('syllabus_docs')) {
            if ($bulletin->syllabus_docs && file_exists(public_path('uploads/doc/syllabus_docs' . $bulletin->syllabus_docs))) {
                unlink(public_path('uploads/doc/syllabus_docs' . $bulletin->syllabus_docs));
            }

            $docFile = $request->file('syllabus_docs');
            $syllabusName = time() . '_' . $docFile->getClientOriginalName();
            $docFile->move(public_path('uploads/doc/syllabus_docs'), $syllabusName);
        }

        $bulletinName = $bulletin->info_bulltin_docs;
        if ($request->hasFile('info_bulltin_docs')) {
            if ($bulletin->info_bulltin_docs && file_exists(public_path('uploads/doc/info_bulltin_docs' . $bulletin->info_bulltin_docs))) {
                unlink(public_path('uploads/doc/info_bulltin_docs' . $bulletin->info_bulltin_docs));
            }

            $docFile = $request->file('info_bulltin_docs');
            $bulletinName = time() . '_' . $docFile->getClientOriginalName();
            $docFile->move(public_path('uploads/doc/info_bulltin_docs'), $bulletinName);
        }

        $bulletin->save();

        return redirect()
            ->route('admin.announcement.docs.index')
            ->with('success', 'Announcements & documents updated successfully.');
    }

    public function infoDocAnnouncementDelete($id)
    {
        $bulletin = DocAnnounancement::find($id);

        if (!$bulletin) {
            return redirect()->back()->with('error', 'Record not found.');
        }

        if ($bulletin->gif && Storage::disk('public')->exists($bulletin->gif)) {
            Storage::disk('public')->delete($bulletin->gif);
        }

        if ($bulletin->syllabus_docs && Storage::disk('public')->exists($bulletin->syllabus_docs)) {
            Storage::disk('public')->delete($bulletin->syllabus_docs);
        }

        if ($bulletin->info_bulltin_docs && Storage::disk('public')->exists($bulletin->info_bulltin_docs)) {
            Storage::disk('public')->delete($bulletin->info_bulltin_docs);
        }

        $bulletin->delete();

        return redirect()
            ->back()
            ->with('success', 'Announcements and documents deleted successfully.');
    }
}
