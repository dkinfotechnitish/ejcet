<?php

namespace App\Http\Controllers;

use App\Models\Policy;
use Illuminate\Http\Request;

class PolicyController extends Controller
{

    public function List()
    {
        $policies = Policy::get();
        return view('admin.policy.list', compact('policies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'heading' => 'nullable|string',
            'sub_heading' => 'nullable|string',
            'sub_description' => 'nullable|string',
            'status'    => 'required|in:active,inactive',
        ]);

        Policy::create([
            'heading' => $request->heading,
            'Sub_heading' => $request->sub_heading,
            'description' => $request->sub_description,
            'page_name' => $request->page_name,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Policy Content Added Successfully');
    }

    public function edit($id)
    {
        $policy = Policy::findOrFail($id);
        return view('admin.policy.edit', compact('policy'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'heading' => 'nullable|string',
            'sub_heading' => 'nullable|string',
            'sub_description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $policy = Policy::findOrFail($id);

        $policy->update([
            'heading' => $request->heading,
            'Sub_heading' => $request->sub_heading,
            'description' => $request->sub_description,
            'page_name' => $request->page_name,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Policy Updated Successfully');
    }

    public function delete($id)
    {
        Policy::findOrFail($id)->delete();
        return back()->with('success', 'Policy deleted Successfully');
    }

    public function CopyrightPrivacy()
    {
        $data = Policy::where('status', 'active')
            ->where('page_name', 'cp')
            ->first();

        return view('copyright-policy', compact('data'));
    }

    public function ViewDisclaimer()
    {
        $data = Policy::where('status', 'active')
            ->where('page_name', 'd')
            ->first();
        return view('disclaimer', compact('data'));
    }

    public function PrivacyPolicy()
    {
        $data = Policy::where('status', 'active')
            ->where('page_name', 'pp')
            ->first();
        return view('privacy-policy', compact('data'));
    }
    public function TermCondition()
    {
        $data = Policy::where('status', 'active')
            ->where('page_name', 'tc')
            ->first();
        return view('term-condition', compact('data'));
    }
    public function ViewRefund()
    {
        $data = Policy::where('status', 'active')
            ->where('page_name', 'rcp')
            ->first();
        return view('refund', compact('data'));
    }
}
