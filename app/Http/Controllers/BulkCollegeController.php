<?php

namespace App\Http\Controllers;

use App\Jobs\BulkCollegeImportJob;
use App\Jobs\BulkCollegeDeleteJob;
use App\Models\institute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BulkCollegeController extends Controller
{
    public function uploadCSV(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt',
        ]);

        $file = $request->file('file');

        if (!$file->isValid()) {
            return back()->with('error', 'Invalid file uploaded.');
        }

        $csvFile = fopen($file->getRealPath(), 'r');
        fgetcsv($csvFile);

        $chunkSize = 1000;
        $allData = [];

        while (($row = fgetcsv($csvFile)) !== FALSE) {
            $row = array_map(function ($value) {
                return mb_convert_encoding(
                    trim($value),
                    'UTF-8',
                    'UTF-8, ISO-8859-1, Windows-1252'
                );
            }, $row);
            $allData[] = [
                'institute_code'   => $row[0] ?? '',
                'institute_name'   => $row[1] ?? '',
                'course_name'      => $row[2] ?? '',
                'address'          => $row[3] ?? '',
                'district'         => $row[4] ?? '',
                'state'            => $row[5] ?? '',
            ];

            if (count($allData) >= $chunkSize) {

                institute::insert($allData);
                $allData = [];
            }
        }

        if (!empty($allData)) {
            institute::insert($allData);
        }
        fclose($csvFile);

        return back()->with('success', 'File uploaded and import has been queued. Colleges will be imported.');
    }

    public function deleteCSv(Request $request)
    {
        institute::whereIn('id', explode(',', $request->selected_ids))->delete();
        return redirect()->route('admin.college.list')->with('success', 'Selected colleges will be deleted.');
    }
}
