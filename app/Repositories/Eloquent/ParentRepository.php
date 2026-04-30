<?php

namespace App\Repositories\Eloquent;

use App\Models\Guardian;
use App\Models\HomeLocation;
use App\Models\School;
use App\Models\User;
use App\Repositories\Contracts\ParentInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Traits\FilesTrait;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Intl\Countries;


class ParentRepository implements ParentInterface
{
    use FilesTrait;
    public function __construct(
        protected UserRepositoryInterface $user
    ) {
        // throw new \Exception('Not implemented');
    }

    public function index()
    {
        $school = School::with('parents.user')->findOrFail(Auth::user()->school_id);
        $parents = $school->parents;
        return $parents;
    }
    public function create()
    {
        $countries = Countries::getNames('ar');
        return $countries;
    }
    public function store($request)
    {


        DB::beginTransaction();
        try {
            $user = $this->user->create($request);
            if ($request->latitude && $request->longitude) {
                $homelocation = HomeLocation::firstOrCreate([
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                ]);
            }


            $guardian = Guardian::create([
                'user_id'         => $user->id,
                'home_location_id' => $homelocation->id??null,
            ]);

            DB::commit();

            return [
                'success' => true,
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => 'حدث خطأ أثناء إنشاء ولي الأمر: ' . $e->getMessage(),
            ];
        }
    }
    public function update($request, $id)
    {
        DB::beginTransaction();
        try {
            $parent = Guardian::findorfail($id);
            $user = $parent->user;
            $user = $this->user->update($request, $user->id);
            $homelocation = $parent->homelocation->update([
                'latitude' => $request->latitude ?? null,
                'longitude' => $request->longitude ?? null,
                'address' => $request->address ?? null
            ]);

            DB::commit();

            return [
                'success' => true,
                'message' => "تم تعديل بيانات ولي الامر بنجاح"

            ];
        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => 'حدث خطأ أثناء تعديل بيانات ولي الأمر: ' . $e->getMessage(),
            ];
        }
    }
    public function edit($id)
    {
        $parent = Guardian::with([
            'user',
            'homelocation'
        ])->findOrFail($id);
        return $parent;
    }
    public function destroy($id)
    {
        $parent = Guardian::findorfail($id);
        try {
            if ($parent->user->photo) {
                $parent->user()->delete();
                $this->deleteFile($parent->user->photo);
            } else {

                $parent->user->delete();
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    public function chelderns($parent_id)
    {
        $parent = Guardian::with([
            'cheldrens.user:id,name,email,phone,gender,address,photo',
            'cheldrens.grade:id,name',
            'cheldrens.section:id,name',
            'cheldrens.bus:id,plate_number',
            'cheldrens.guardians.user:id,phone'
        ])->findOrFail($parent_id);
        $cheldren = $parent->cheldrens;
        return $cheldren;
    }
}
