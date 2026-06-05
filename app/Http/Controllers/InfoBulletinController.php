<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use Illuminate\Http\Request;

class InfoBulletinController extends Controller
{
    public function InfoBulletinStore(Request $request)
    {
        $request->validate([
            'heading'       => 'nullable|string',
            'subheading'       => 'nullable|string',
            'title'       => 'nullable|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);

        Bulletin::create([
            'heading'       => $request->heading ?? '',
            'sub_heading'       => $request->subheading ?? '',
            'title'       => $request->title ?? '',
            'subtitle'    => $request->subtitle ?? '',
            'description' => $request->description ?? '',
            'status'      => $request->status,
        ]);

        return back()->with('success', 'Info Bulletin added successfully');
    }

    public function InfoBulletinList()
    {

        $bulletin = Bulletin::orderBy('id', 'desc')->get();
        return view('admin.infoBuletin.list', compact('bulletin'));
    }

    public function infoBulletinEdit($id)
    {
        $section = Bulletin::findOrFail($id);
        return view('admin.infoBuletin.edit', compact('section'));
    }

    public function infoBulletinUpdate(Request $request, $id)
    {
        $request->validate([
            'heading'       => 'nullable|string',
            'subheading'       => 'nullable|string',
            'title'       => 'nullable|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);

        $section = Bulletin::findOrFail($id);

        $section->update([
            'heading'       => $request->heading ?? '',
            'sub_heading'       => $request->subheading ?? '',
            'title'       => $request->title ?? '',
            'subtitle'    => $request->subtitle ?? '',
            'description' => $request->description ?? '',
            'status'      => $request->status,
        ]);

        return redirect()
            ->route('admin.info.bulletin.list')
            ->with('success', 'Info Bulletin updated successfully');
    }

    public function infoBulletinDelete($id)
    {
        Bulletin::findOrFail($id)->delete();

        return redirect()
            ->back()
            ->with('success', 'Info Bulletin deleted successfully');
    }

    public function InfoBulletinDocsList()
    {
        $bulletin = Bulletin::orderBy('id', 'desc')->get();
        return view('admin.infoBuletin.list', compact('bulletin'));
    }
}
