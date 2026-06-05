<?php

namespace App\Http\Controllers;

use App\Models\TopHead;
use Illuminate\Http\Request;

class HeaderController extends Controller
{

    public function HomesubmitHeader(Request $request)
    {
        $request->validate([
            'logo'  => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'rename' => 'nullable|string',
        ]);

        if ($request->hasFile('logo')) {
            $logoName = time() . '_' . $request->logo->getClientOriginalName();
            $request->logo->move(public_path('uploads/logo'), $logoName);
        }

        TopHead::create([
            'logo'    => $logoName ?? '',
            'head_btn'      => $request->rename ?? '',
            'status'   => 'active',
        ]);


        return redirect()->back()->with('success', 'Head Section Added Successfully!');
    }

    public function HomesubmitMenu(Request $request)
    {
        $request->validate([
            'navbar' => 'nullable|string',
            'navbar_order' => 'nullable|integer|min:0',
        ]);

        TopHead::create([
            'navbar'    => $request->navbar ?? '',
            'navbar_order' => $request->navbar_order,
            'status'   => 'active',
        ]);


        return redirect()->back()->with('success', 'Menu Section Added Successfully!');
    }

    public function headerList()
    {
        $top = TopHead::whereNotNull('navbar')
            ->where('navbar', '!=', '')
            ->orderBy('navbar_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $head = TopHead::where(function ($query) {
            $query->whereNotNull('logo')
                ->where('logo', '!=', '');
        })
            ->orWhere(function ($query) {
                $query->whereNotNull('head_btn')
                    ->where('head_btn', '!=', '');
            })
            ->orderBy('id', 'desc')
            ->get();

        $hero = TopHead::whereNotNull('hero_images')
            ->where('hero_images', '!=', '')
            ->get(['hero_images', 'hero_title', 'hero_description', 'id', 'status']);
        return view('admin.home.navbar-list', compact('top', 'head', 'hero'));
    }

    public function editMenu($id)
    {
        $data = TopHead::findOrFail($id);
        // return $data;
        return view('admin.home.navbar-edit', compact('data'));
    }

    public function updateHead(Request $request, $id)
    {
        $request->validate([
            'logo'  => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'rename' => 'nullable|string',
            'status' => 'required|in:active,inactive'
        ]);

        $data = TopHead::findOrFail($id);

        if ($request->hasFile('logo')) {
            if ($data->logo && file_exists(public_path('uploads/logo/' . $data->logo))) {
                unlink(public_path('uploads/logo/' . $data->logo));
            }
            $logoName = time() . '_' . $request->logo->getClientOriginalName();
            $request->logo->move(public_path('uploads/logo'), $logoName);

            $data->logo = $logoName;
        }

        $data->head_btn = $request->rename ?? $data->head_btn;
        $data->status = $request->status ?? $data->status;

        $data->save();

        return redirect()->back()->with('success', 'Data Updated Successfully!');
    }

    public function updateMenu(Request $request, $id)
    {
        $request->validate([
            'navbar' => 'nullable|string',
            'navbar_order' => 'nullable|integer|min:0',
        ]);

        $menu = TopHead::findOrFail($id);

        $menu->update([
            'navbar' => $request->navbar ?? $menu->navbar,
            'navbar_order' => $request->navbar_order ?? 0,
            'status' => $request->status ?? $menu->status,
        ]);

        return redirect()->back()->with('success', 'Menu Updated Successfully!');
    }

    public function deleteHead($id)
    {
        $data = TopHead::findOrFail($id);

        if (!empty($data->logo) && file_exists(public_path('uploads/logo/' . $data->logo))) {
            unlink(public_path('uploads/logo/' . $data->logo));
        }

        $data->delete();

        return redirect()->back()->with('success', 'Header deleted successfully!');
    }

    public function deleteMenu($id)
    {
        $data = TopHead::findOrFail($id);

        $data->delete();

        return redirect()->back()->with('success', 'Menu deleted successfully!');
    }

    public function submitHero(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $imagePaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {

                $name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/hero'), $name);

                $imagePaths[] = 'uploads/hero/' . $name;
            }
        }

        TopHead::create([
            'hero_title' => $request->title,
            'hero_description' => $request->description,
            'hero_images' => $imagePaths,
            'status' => 'active'
        ]);

        return back()->with('success', 'Hero Section Added Successfully');
    }

    public function editHero($id)
    {
        $data = TopHead::findOrFail($id);
        return view('admin.home.navbar-edit', compact('data'));
    }

    public function updateHero(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'replace_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $data = TopHead::findOrFail($id);

        $oldImages = $data->hero_images ?? [];

        if (!is_array($oldImages)) {
            $oldImages = json_decode($oldImages, true) ?? [];
        }

        if ($request->hasFile('replace_images')) {
            foreach ($request->file('replace_images') as $key => $file) {

                if (isset($oldImages[$key]) && file_exists(public_path($oldImages[$key]))) {
                    unlink(public_path($oldImages[$key]));
                }

                $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/hero'), $name);

                $oldImages[$key] = 'uploads/hero/' . $name;
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/hero'), $name);

                $oldImages[] = 'uploads/hero/' . $name;
            }
        }

        $data->update([
            'hero_title' => $request->title,
            'hero_description' => $request->description,
            'hero_images' => $oldImages,
            'status' => $request->status
        ]);

        return back()->with('success', 'Hero Section Updated Successfully');
    }
    // public function updateHero(Request $request, $id)
    // {
    //     $request->validate([
    //         'title' => 'required',
    //         'description' => 'nullable',
    //         'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
    //         'status' => 'required|in:active,inactive',
    //     ]);

    //     $data = TopHead::findOrFail($id);

    //     $imagePaths = [];

    //     if (!empty($data->hero_images)) {
    //         $oldImages = $data->hero_images;

    //         if (is_array($oldImages)) {
    //             foreach ($oldImages as $img) {
    //                 $filePath = public_path($img);

    //                 if (file_exists($filePath)) {
    //                     unlink($filePath);
    //                 }
    //             }
    //         }
    //     }

    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $image) {

    //             $name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
    //             $image->move(public_path('uploads/hero'), $name);

    //             $imagePaths[] = 'uploads/hero/' . $name;
    //         }
    //     }

    //     $data->update([
    //         'hero_title' => $request->title ?? $data->hero_images,
    //         'hero_description' => $request->description ?? $data->hero_description,
    //         'hero_images' => $imagePaths ?? $data->hero_images,
    //         'status' => $request->status
    //     ]);

    //     return back()->with('success', 'Hero Section Updated Successfully');
    // }

    public function deleteHero($id)
    {
        $data = TopHead::findOrFail($id);

        $images = $data->hero_images;

        if (!empty($images)) {
            foreach ($images as $img) {
                $filePath = public_path($img);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
        }

        $data->delete();

        return redirect()->back()->with('success', 'Hero Section deleted successfully!');
    }
}
