<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'heading'  => 'nullable|string',
            'subheading'  => 'nullable|string',
            'title'  => 'nullable|string|max:255',
            'sub_description'   => 'nullable|string',
            'status'            => 'required|in:active,inactive',
        ]);

        // return $request->all();

        Contact::Create(
            [
                'heading'         => $request->heading ?? '',
                'sub_heading'     => $request->subheading ?? '',
                'title'           => $request->title ?? '',
                'description'     => $request->sub_description ?? '',
                'follw'           => $request->follow ?? null,
                'status'          => $request->status,
            ]
        );

        return back()->with('success', 'Contact page updated successfully');
    }

    public function List()
    {
        $list = Contact::all();
        return view('admin.contact.lists', compact('list'));
    }

    public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        return view('admin.contact.edit', compact('contact'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'heading'  => 'nullable|string',
            'subheading'  => 'nullable|string',
            'title'  => 'nullable|string|max:255',
            'sub_description'   => 'nullable|string',
            'follow'            => 'nullable',
            'status'            => 'required|in:active,inactive',
        ]);

        $contact = Contact::findOrFail($id);
        $contact->update([
            'heading'         => $request->heading ?? '',
            'sub_heading'     => $request->subheading ?? '',
            'title'           => $request->title ?? '',
            'description'     => $request->sub_description ?? '',
            'follw'           => $request->follow ?? null,
            'status'          => $request->status,
        ]);

        return redirect()->route('admin.contact.list')
            ->with('success', 'Contact updated successfully');
    }

    public function delete($id)
    {
        Contact::findOrFail($id)->delete();

        return back()->with('success', 'Contact deleted successfully');
    }
}
