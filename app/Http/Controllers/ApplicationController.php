<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationRequest;
use App\Jobs\SendApplicationEmailJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function create()
    {
        return view('application.create');
    }

    public function store(ApplicationRequest $request)
    {
        $user = Auth::user();

        $application = $user->applications()->create( $request->except('files'));

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('applications', 'public');
                $type = strtolower($file->getClientOriginalExtension()) === 'pdf' ? 'pdf' : 'image';

                $application->files()->create([
                    'file_path' => $path,
                    'file_type' => $type,
                ]);
            }
        }

        dispatch(new SendApplicationEmailJob($application));

        return response()->json([
            'status' => true,
            'message' => 'تم إرسال الطلب بنجاح!',
            'application_id' => $application->id,
        ]);
    }

    public function success()
    {
        return view('application.success');
    }

}
