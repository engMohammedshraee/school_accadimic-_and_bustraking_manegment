<?php

namespace App\Repositories\Eloquent;

use App\Http\Resources\TeacherResource;
use App\Models\School;
use App\Models\Teacher;
use App\Models\User;
use App\Repositories\Contracts\TeacherRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeacherRepository implements TeacherRepositoryInterface
{
    public function __construct(
        protected Teacher $model,
        protected UserRepositoryInterface $user
    ) {}

    public function create($request)
    {
        DB::beginTransaction();
        try {
            $user = $this->user->create($request);

            $teacherData = array_merge($request->validated(), [
                'user_id' => $user->id
            ]);

            $teacher = Teacher::create($teacherData);
            DB::commit();
            return [
                'success' => true,
                'user' => $user,
                'message' => 'تم الانشاء بنجاح'
            ];
        } catch (Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => "فشل الانشاء" . $e
            ];
        }
    }

    // public function findById(int $id): ?Teacher
    // {
    //     return $this->model->with('user.documents')->find($id);
    // }
    //     public function create($data)
    // {
    //     $user = $this->user->create($data);

    //     return Teacher::create([
    //         'user_id' => $user->id,
    //         ...$data->validated()
    //     ]);
    // }

    public function findById(int $id)
    {
        return Teacher::with('user.documents')->find($id);
       
    }
    public function show( $id){
         $teacher = Teacher::with([
            'user:id,name,photo,phone',
            'user.documents'
        ])->findOrFail($id);
        // $teacher=
        return $teacher;
    }

    public function delete(int $id)
    {
        return Teacher::find($id)?->delete();
    }


    public function update(int $id, $request)
    {
        try {
            $teacher = Teacher::find($id);
            $teacher->update($request->validated());


            return $teacher;
        } catch (Exception $e) {
            return false;
        }
    }

    // public function delete(int $id)
    // {
    //     $teacher = $this->model->find($id);
    //     $teacher->delete();

    //     return $teacher;
    // }

    public function getBySchool(): Collection
    {

        return School::with('teachers.user')
            ->find(Auth::user()->school_id)
            ->teachers;
    }

    public function paginateBySchool(
        int $schoolId,
        int $perPage = 15,
        ?string $search = null
    ): LengthAwarePaginator {
        return $this->model
            ->with('user')
            // ->where('school_id', $schoolId)
            ->when($search, function ($q, $search) {
                $q->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('specilaiz', 'like', "%{$search}%");
            })
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function countBySchool(int $schoolId): int
    {
        return $this->model
            // ->where('school_id', $schoolId)
            ->count();
    }

    public function countSchoolBusAdmin(int $schoolId): int
    {
        return $this->model::with('bus')
            ->get()      // ->where('school_id','=',$schoolId)
            ->count();
    }


    public function countMastersBySchool(int $schoolId): int
    {
        return $this->model
            // ->where('school_id', $schoolId)
            ->where('degree', 'master')
            ->count();
    }

    public function avgExperienceBySchool(int $schoolId): float
    {
        return (float) $this->model
            // ->where('school_id', $schoolId)
            ->avg('expirt_years') ?? 0.0;
    }
}
