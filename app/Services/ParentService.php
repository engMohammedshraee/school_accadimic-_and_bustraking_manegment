<?php

namespace App\Services;

use App\Models\BloodGroup;
use App\Models\Guardian;
use App\Models\HomeLocation;
use App\Repositories\Contracts\ParentInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Symfony\Component\Intl\Countries;

class ParentService
{
    public function __construct(
        protected ParentInterface $parent,
        protected UserRepositoryInterface $user
    ) {}
    public function getallparent()
    {
        $parents = $this->parent->index();
        return Inertia::render('Parent/index', [
            'parents' => $parents,
        ]);
    }
    public function chelderns($parent_id)
    {
        $cheldern = $this->parent->chelderns($parent_id);
        return Inertia::render('Students/index', [
            'students' => $cheldern
        ]);
    }
    public function createparent()
    {
        $countries = $this->parent->create();

        return Inertia::render('Parent/create', [
            'countries' => $countries,
            'bloods' => BloodGroup::all()
        ]);
    }
    public function storeparent($request)
    {
    

        try {
           
             $this->parent->store($request);
            // dd($parent);
            // DB::commit();

            $request->session()->flash('flash.banner', 'تم انشاء ولي الامر بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ
            return redirect()->route('parents.index');
        } catch (Exception $e) {
            DB::rollBack();
            $request->session()->flash('flash.banner', 'لم يتم الانشاء تاكد من البيانات');
            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ

            return redirect()->back();
        }
    }
    public function editparent($id)
    {
        $parent = $this->parent->edit($id);

        return Inertia::render('Parent/edit', [
            'parent' => $parent,
            'bloods' => BloodGroup::all(),
            'countries'=>Countries::getNames('ar')
        ]);
    }
    public function updateparent($request, $id)
    {
        $message = $this->parent->update($request, $id);
        if ($message['success']) {
            $request->session()->flash('flash.banner', $message['message']);
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ
            return redirect()->route('parents.index');
        } else {
            $request->session()->flash('flash.banner', $message['message']);
            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ

            return redirect()->back();
        }
    }
    public function deleteparent($id)
    {
        return $this->parent->destroy($id);
    }
}
