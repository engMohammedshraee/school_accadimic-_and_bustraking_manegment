<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\updateSettingRequest;
use App\Http\Requests\UpdateStageRequest;
use App\Models\School;
use App\Traits\FilesTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SettingsController extends Controller
{
    use FilesTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $school_info = School::with('settings')->find(Auth::user()->school_id);



        return Inertia::render('Settings/edit', [
            'school_info' => $school_info
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateSettingRequest $request, $id)
    {
        $school_info = School::findorfail($id);
        $school_info = School::with('settings')->findorfail($id);
        $data_School = $request->except('logo_image');
        if (!$request->hasfile('logo_image')) {
            $data_School['logo_image'] = $school_info['logo_image'];
        } else {
            $this->deleteFile($school_info['logo_image']);
            $new_image = $this->uploadFile($request, 'logo_image', 'school');
            $data_School['logo_image'] = $new_image;
            // DD($new_image,$data_School['logo_image']);
        }
        $school_info->update($data_School);
        $school_info->settings()->firstOrCreate(
            [
                'school_id'      => $school_info->id, // شرط البحث
                'accadimic_year' => $request->current_session // شرط البحث
            ],
            [
                // البيانات التي سيتم إدراجها في حال لم يجد السجل
                'accadimic_year' => $request->current_session, // أو أي قيمة أخرى تريد تعيينها
                // أضف أي حقول أخرى هنا
            ]
        );

        return redirect()->route('dashboard')->with('success', 'تم تحديث معلومات المدرسة بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
