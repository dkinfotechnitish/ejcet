<?php

namespace App\Http\Controllers;

use App\Models\CandidateProfile;
use Illuminate\Http\Request;

class CandidateProfileController extends Controller
{
    public function CandidateProfileStore(Request $request)
    {
        $request->validate([
            'title'              => 'nullable|string|max:255',
            'subtitle'              => 'nullable|string|max:255',
            'url'              => 'nullable|string|max:255',
            'emoji'              => 'nullable|string|max:255',
            'newtitle'              => 'nullable|string|max:255',
            'newsubtitle'              => 'nullable|string|max:255',
            'status'             => 'required|in:active,inactive',
        ]);

        CandidateProfile::create([
            'title'    => $request->title ?? '',
            'subtitle'    => $request->subtitle ?? '',
            'emoji'    => $request->emoji ?? '',
            'newtitle'    => $request->newtitle ?? '',
            'newsubtitle'    => $request->newsubtitle ?? '',
            'url'      => $request->url ?? '',
            'status'   => $request->status,
        ]);

        return redirect()->back()->with('success', 'Candidate Profile Added Successfully!');
    }

    public function CandidateProfileList()
    {
        $profile = CandidateProfile::orderBy('id', 'desc')->get();
        return view('admin.document.list-candidate-profile', compact('profile'));
    }

    public function CandidateProfileEdit($id)
    {
        $profile = CandidateProfile::findOrFail($id);
        return view('admin.document.edit-candidate-profile', compact('profile'));
    }

    public function CandidateProfileUpdate(Request $request, $id)
    {
        $profile = CandidateProfile::findOrFail($id);

        $request->validate([
            'title'              => 'nullable|string|max:255',
            'subtitle'              => 'nullable|string|max:255',
            'url'              => 'nullable|string|max:255',
            'emoji'              => 'nullable|string|max:255',
            'newtitle'              => 'nullable|string|max:255',
            'newsubtitle'              => 'nullable|string|max:255',
            'status'             => 'required|in:active,inactive',
        ]);


        $profile->update([
            'title'    => $request->title ?? '',
            'subtitle'      => $request->subtitle ?? '',
            'emoji'      => $request->emoji ?? '',
            'newtitle'      => $request->newtitle ?? '',
            'newsubtitle'      => $request->newsubtitle ?? '',
            'url'      => $request->url ?? '',
            'status'   => $request->status,
        ]);

        return redirect()->back()->with('success', 'Candidate Profile Updated Successfully!');
    }

    public function CandidateProfileDelete($id)
    {
        $profile = CandidateProfile::find($id);

        if (!$profile) {
            return redirect()->back()->with('error', 'Profile not found.');
        }

        $profile->delete();

        return redirect()->back()->with('success', 'Profile deleted successfully.');
    }
}
