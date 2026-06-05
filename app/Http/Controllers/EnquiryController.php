<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{

    public function EnquirySubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'mobile'  => 'required|digits:10',
            'email'   => 'nullable|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        Enquiry::create([
            'name'    => $request->name,
            'mobile'  => $request->mobile,
            'email'   => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Enquiry submitted successfully!');
    }

    public function editEnquiry($id)
    {
        $enquiry = Enquiry::findOrFail($id);
        return view('admin.contact.enquiry-edit', compact('enquiry'));
    }

    public function EnquiryUpdate(Request $request, $id)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'mobile'  => 'required|digits:10',
            'email'   => 'nullable|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $enquiry = Enquiry::findOrFail($id);
        $enquiry->update([
            'name'    => $request->name,
            'mobile'  => $request->mobile,
            'email'   => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status'  => $request->status ?? $enquiry->status,
        ]);

        return redirect()->route('admin.enquiry.list')->with('success', 'Enquiry updated successfully!');
    }

    public function EnquiryList()
    {
        $enquiryData = Enquiry::orderBy('created_at', 'desc')->get();
        return view('admin.contact.enquiry', compact('enquiryData'));
    }

    public function deleteEnquiry($id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->delete();
        return redirect()->route('admin.enquiry.list')->with('success', 'Enquiry deleted successfully!');
    }
}
