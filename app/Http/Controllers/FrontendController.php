<?php

namespace App\Http\Controllers;

use App\Models\AboutPageSection;
use App\Models\Bulletin;
use App\Models\CandidateProfile;
use App\Models\Contact;
use App\Models\CourseSection;
use App\Models\CurrentEvent;
use App\Models\DocAnnounancement;
use App\Models\notice;
use App\Models\Modal;
use App\Models\Scholarship;
use App\Models\Syllabus;
use App\Models\TopHead;

class FrontendController extends Controller
{
    public function ViewMaster()
    {

        $notice = notice::whereIn('status', ['active', 'upcoming'])
            ->where(function ($q) {
                $q->whereNull('heading')
                    ->orWhere('heading', '');
            })->get();

        $event = CurrentEvent::whereIn('status', ['active', 'upcoming'])
            ->where(function ($q) {
                $q->whereNull('heading')
                    ->orWhere('heading', '');
            })->get();

        $profileData = CandidateProfile::select('title', 'subtitle', 'url', 'emoji')->first();

        $anotherData = CandidateProfile::select('emoji', 'newtitle', 'newsubtitle')->get();

        $heroImages = TopHead::where('status', 'active')
            ->whereNotNull('hero_images')
            ->where('hero_images', '!=', '')
            ->value('hero_images');

        $titleDesc = \App\Models\TopHead::where('status', 'active')
            ->whereNotNull('hero_title')
            ->where('hero_title', '!=', '')
            ->first();

        return view('master', compact('notice', 'event', 'profileData', 'anotherData', 'heroImages', 'titleDesc'));
    }

    public function ViewInfoBulletin()
    {
        $infodata = Bulletin::where('status', 'active')->whereNull('heading')
            ->orWhere('heading', '')->get();
        $infoBultin = DocAnnounancement::where('status', 'active')
            ->whereNotNull('info_bulltin_docs')
            ->where('info_bulltin_docs', '!=', '')
            ->get(['info_bulltin_docs', 'title'])->first();

        return view('info-bulletin', compact('infodata', 'infoBultin'));
    }

    public function ViewCourse()
    {
        $courseData = CourseSection::with('courses')
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('heading')
                    ->orWhere('heading', '');
            })
            ->where(function ($q) {
                $q->whereNull('note')
                    ->orWhere('note', '');
            })->orderBy('order', 'asc')
            ->get();
        return view('course', compact('courseData'));
    }

    public function ViewInfoAboutUs()
    {
        $aboutData = AboutPageSection::where('status', 'active')->get();
        $courseData = CourseSection::where('status', 'active')->select('title')->get();

        return view('about', compact('aboutData', 'courseData'));
    }

    public function ViewScholrship()
    {
        $scholrshipData = Scholarship::whereIn('status', ['active', 'upcoming'])
            ->whereNotNull('rank')
            ->where('rank', '!=', '')
            ->get();
        $data = Scholarship::whereIn('status', ['active', 'upcoming'])
            ->where(function ($q) {
                $q->whereNull('heading')
                    ->orWhere('heading', '');
            })
            ->where(function ($q) {
                $q->whereNull('rank')
                    ->orWhere('rank', '');
            })
            ->get();

            $firstData = $data->first();
            $restData = $data->slice(1);
        return view('scholrship', compact('scholrshipData', 'firstData', 'restData'));
    }

    public function ViewSyllabus()
    {
        // $syllabus = Cache::remember('info_bulltin_docs', 60*5, function () {
        //    return  DocAnnounancement::latest()->value('info_bulltin_docs');
        // });
        $syllabus = DocAnnounancement::where('status', 'active')->latest()->first(['syllabus_docs', 'title']);
        $syllabusData = Syllabus::where('status', 'active')
            ->whereNull('heading')
            ->orWhere('heading', '')->get();

        return view('syllabus', compact('syllabus', 'syllabusData'));
    }
  
  

    public function ViewContact()
    {
        $contactData = Contact::where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('heading')
                    ->orWhere('heading', '');
            })
            ->where(function ($q) {
                $q->whereNull('follw')
                    ->orWhere('follw', '');
            })->get();

        $socialLinks = \App\Models\Contact::where('status', 'active')
            ->whereNotNull('follw')
            ->where('follw', '!=', '')
            ->get();
        return view('contact', compact('contactData', 'socialLinks'));
    }
}
