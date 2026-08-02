<?php

namespace App\Services;

use inertia\Inertia;
use App\Models\School;
use App\Models\Teacher;
use App\DTOs\TeacherDTO;
use App\Events\UserDeleted;
use App\Http\Resources\TeacherResource;
use App\Models\Document;
use App\Models\SubjectAssignment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Repositories\Contracts\TeacherRepositoryInterface;
use App\Traits\FilesTrait;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Request;
use Illuminate\Support\FacadesLog;

class TeacherService
{
    use FilesTrait;
    public function __construct(
        protected TeacherRepositoryInterface $teachers,
        protected UserRepositoryInterface $users,
        protected FileUploadService $fileUploadService

    ) {}

    /**
     * إنشاء مدرس جديد (User + Teacher) داخل Transaction
     */
    public function create()
    {

        return Inertia::render('Teachers/create', [
            'degrees' => [
                ['value' => 'Dib',    'label' => 'دبلوم'],
                ['value' => 'Bic',    'label' => 'بكالوريوس'],
                ['value' => 'master', 'label' => 'ماجستير'],
                ['value' => 'dr', 'label' => 'دكتوراه'],
            ]
        ]);
    }

    public function store(Request $request)
    {
        $uploadedFiles = [];

        try {

            $teacher = DB::transaction(function () use ($request, &$uploadedFiles) {

                // 1. إنشاء المعلم + المستخدم
                $teacher = $this->teachers->create($request);

                if (!$teacher['success']) {
                    throw new \Exception($teacher['message']);
                }

                $user = $teacher['user'];

                if (!$user || !$user->id) {
                    throw new \Exception('فشل إنشاء المستخدم');
                }

                // 2. الملفات
                $uploadedDocuments = [
                    'university_certificate' => $request->file('university_certificate'),
                    'contract_image'        => $request->file('contract_image'),
                    'Cv_image'              => $request->file('Cv_image'),
                ];

                foreach ($uploadedDocuments as $type => $file) {
                    if (!$file) continue;

                    $upload = $this->fileUploadService->upload(
                        $file,
                        'users/documents',
                        $type
                    );

                    // نخزن المسار للـ rollback
                    $uploadedFiles[] = $upload['path'];
                    if ($user->photo) {
                        $uploadedFiles[] = $user->photo;
                    }

                    Document::create([
                        'documentable_id'   => $user->id,
                        'documentable_type' => User::class,
                        'document_type'     => $type,
                        'file_path'         => $upload['path'],
                        'file_name'         => $upload['original_name'],
                    ]);
                }

                return $teacher;
            });

            // ✅ نجاح
            $request->session()->flash('flash.banner', $teacher['message']);
            $request->session()->flash('flash.bannerStyle', 'success');

            return redirect()->route('teachers.index');
        } catch (\Throwable $e) {


            // 🔥 حذف الملفات في حالة الفشل
            foreach ($uploadedFiles as $path) {
                try {
                    $this->deleteFile($path);
                } catch (\Exception $ex) {
                    Log::warning('فشل حذف ملف: ' . $path);
                }
            }

            Log::error('Teacher store error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);

            $request->session()->flash('flash.banner', 'حدث خطأ أثناء الإضافة');
            $request->session()->flash('flash.bannerStyle', 'danger');

            return redirect()->back()->withInput();
        }
    }


    public function show(int $id)
    {
        $teacher = $this->teachers->show($id);
        $teacher = new TeacherResource($teacher);
        // dd($teacher);
        return Inertia::render('Teachers/show', [
            'teacher' => $teacher
        ]);
    }
    public function teacherSubjects($id){
      $teachersubgect=Teacher::with('user:id,name')
      ->with('teacherSubjects.section:id,name')
      ->with('teacherSubjects.subject:id,name')
      ->with('teacherSubjects.grade:id,name')
      ->find($id);
      return Inertia::render('Teachers/teacherSubjects',[
        'teachersubjects'=>$teachersubgect
      ]);

    }

    /**
     * جلب مدرس واحد بالتفاصيل
     */
    public function edit(int $id)
    {
        $teacher = $this->teachers->findById($id);
        // dd($teacher);
        return Inertia::render('Teachers/edit', [
            'teacher' => $teacher,
            'degrees' => [
                ['value' => 'Dib',    'label' => 'دبلوم'],
                ['value' => 'Bic',    'label' => 'بكالوريوس'],
                ['value' => 'master', 'label' => 'ماجستير'],
                ['value' => 'dr', 'label' => 'دكتوراه'],
            ]
        ]);
    }

    /**
     * تحديث بيانات المدرس (واليوزر إذا احتجت)
     */

    public function update($request, int $id)
    {
        $uploadedFiles = [];
        $oldFilesToDelete = [];

        try {
            DB::transaction(function () use ($request, $id, &$uploadedFiles, &$oldFilesToDelete) {

                // 1. جلب المعلم
                $teacher = $this->teachers->findById($id);

                // 2. تحديث المستخدم
                $user =  $this->users->update(
                    $request,
                    $teacher->user_id
                );
                if ($user->photo) {
                    $uploadedFiles['photo'] = $user->photo;
                }

                // 3. تحديث المعلم
                $teacher = $this->teachers->update(
                    $id,
                    $request
                );

                // 4. الملفات
                $uploadedDocuments = [
                    'university_certificate' => $request->file('university_certificate'),
                    'contract_image'        => $request->file('contract_image'),
                    'Cv_image'              => $request->file('Cv_image'),
                ];

                foreach ($uploadedDocuments as $type => $file) {
                    if (!$file) continue;

                    // ✔️ رفع الملف الجديد أولاً
                    $upload = $this->fileUploadService->upload(
                        $file,
                        'users/documents',
                        $type
                    );

                    $uploadedFiles[] = $upload['path'];


                    $oldDoc = Document::where('documentable_id', $teacher->user_id)
                        ->where('documentable_type', User::class)
                        ->where('document_type', $type)
                        ->first();

                    if ($oldDoc) {
                        // ❗ لا نحذف الآن — نخزنه للحذف لاحقًا
                        $oldFilesToDelete[] = $oldDoc->file_path;

                        $oldDoc->update([
                            'file_path' => $upload['path'],
                            'file_name' => $upload['original_name']
                        ]);
                    } else {
                        Document::create([
                            'documentable_id'   => $teacher->user_id,
                            'documentable_type' => User::class,
                            'document_type'     => $type,
                            'file_path'         => $upload['path'],
                            'file_name'         => $upload['original_name'],
                        ]);
                    }
                }
            });

            // ✅ هنا فقط نحذف الملفات القديمة (بعد نجاح كل شيء)
            foreach ($oldFilesToDelete as $path) {
                $this->deleteFile($path);
            }

            $request->session()->flash('flash.banner', 'تم تحديث البيانات بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success');

            return redirect()->route('teachers.index');
        } catch (\Throwable $e) {


            // 🔥 نحذف الملفات الجديدة فقط (rollback للفايل سيستم)
            foreach ($uploadedFiles as $path) {
                $this->deleteFile($path);
            }

            // Log::error($e);

            $request->session()->flash('flash.banner', 'حدث خطأ أثناء التحديث' . $e->getMessage());
            $request->session()->flash('flash.bannerStyle', 'danger');

            return redirect()->back();
        }
    }
    //best vesion for update
    //     public function update(Request $request, int $id)
    // {
    //     $uploadedFiles = [];
    //     $oldFilesToDelete = [];
    //     $oldFilesSet = [];

    //     try {
    //         // =========================
    //         // ✅ 1. التحقق من المساحة
    //         // =========================
    //         $totalUploadSize = 0;
    //         $filesToUpload = [];

    //         $potentialFiles = [
    //             'university_certificate' => $request->file('university_certificate'),
    //             'contract_image'        => $request->file('contract_image'),
    //             'Cv_image'              => $request->file('Cv_image'),
    //             'photo'                 => $request->file('photo'),
    //         ];

    //         foreach ($potentialFiles as $key => $file) {
    //             if ($file && $file->isValid()) {
    //                 $totalUploadSize += $file->getSize();
    //                 $filesToUpload[$key] = $file;
    //             }
    //         }

    //         $freeSpace = disk_free_space(storage_path());
    //         $requiredSpace = $totalUploadSize + (10 * 1024 * 1024);

    //         if ($freeSpace !== false && $requiredSpace > $freeSpace) {
    //             return back()->withInput()->with([
    //                 'flash.banner' => 'المساحة غير كافية لرفع الملفات',
    //                 'flash.bannerStyle' => 'danger',
    //             ]);
    //         }

    //         // =========================
    //         // ✅ 2. Transaction
    //         // =========================
    //         DB::transaction(function () use (
    //             $request,
    //             $id,
    //             &$uploadedFiles,
    //             &$oldFilesToDelete,
    //             &$oldFilesSet,
    //             $filesToUpload
    //         ) {

    //             $teacher = $this->teachers->findById($id);
    //             if (!$teacher) {
    //                 throw new \Exception('المعلم غير موجود');
    //             }

    //             // جلب المستخدم القديم
    //             $oldUser = $this->users->findById($teacher->user_id);
    //             $oldPhoto = $oldUser?->photo;

    //             // =========================
    //             // 🧠 تجهيز بيانات المستخدم مرة واحدة
    //             // =========================
    //             $userData = $request->except([
    //                 'photo',
    //                 'university_certificate',
    //                 'contract_image',
    //                 'Cv_image'
    //             ]);

    //             // =========================
    //             // 📸 رفع الصورة (إن وجدت)
    //             // =========================
    //             if (isset($filesToUpload['photo'])) {
    //                 $file = $filesToUpload['photo'];

    //                 if (!$file->isValid()) {
    //                     throw new \Exception('الصورة غير صالحة');
    //                 }

    //                 $upload = $this->fileUploadService->upload(
    //                     $file,
    //                     'users/photos',
    //                     'profile'
    //                 );

    //                 $uploadedFiles[] = $upload['path'];

    //                 $userData['photo'] = $upload['path'];

    //                 if ($oldPhoto && !isset($oldFilesSet[$oldPhoto])) {
    //                     $oldFilesToDelete[] = $oldPhoto;
    //                     $oldFilesSet[$oldPhoto] = true;
    //                 }
    //             }

    //             // ✅ تحديث المستخدم مرة واحدة فقط
    //             $this->users->update($userData, $teacher->user_id);

    //             // =========================
    //             // 👨‍🏫 تحديث المعلم
    //             // =========================
    //             $teacherData = $request->only([
    //                 'specialization',
    //                 'years_of_experience',
    //                 'salary',
    //                 'qualification',
    //             ]);

    //             $teacher = $this->teachers->update($id, $teacherData);

    //             // =========================
    //             // 📄 المستندات
    //             // =========================
    //             $documents = Document::where('documentable_id', $teacher->user_id)
    //                 ->where('documentable_type', User::class)
    //                 ->get()
    //                 ->keyBy('document_type');

    //             foreach (['university_certificate', 'contract_image', 'Cv_image'] as $type) {

    //                 if (!isset($filesToUpload[$type])) continue;

    //                 $file = $filesToUpload[$type];

    //                 if (!$file->isValid()) {
    //                     throw new \Exception("ملف {$type} غير صالح");
    //                 }

    //                 $upload = $this->fileUploadService->upload(
    //                     $file,
    //                     'users/documents',
    //                     $type
    //                 );

    //                 $uploadedFiles[] = $upload['path'];

    //                 $oldDoc = $documents[$type] ?? null;

    //                 if ($oldDoc) {

    //                     if ($oldDoc->file_path && !isset($oldFilesSet[$oldDoc->file_path])) {
    //                         $oldFilesToDelete[] = $oldDoc->file_path;
    //                         $oldFilesSet[$oldDoc->file_path] = true;
    //                     }

    //                     $oldDoc->update([
    //                         'file_path' => $upload['path'],
    //                         'file_name' => $upload['original_name']
    //                     ]);

    //                 } else {

    //                     Document::create([
    //                         'documentable_id'   => $teacher->user_id,
    //                         'documentable_type' => User::class,
    //                         'document_type'     => $type,
    //                         'file_path'         => $upload['path'],
    //                         'file_name'         => $upload['original_name'],
    //                     ]);
    //                 }
    //             }

    //             // =========================
    //             // 🧹 حذف الملفات القديمة بعد commit
    //             // =========================
    //             DB::afterCommit(function () use ($oldFilesToDelete) {
    //                 foreach ($oldFilesToDelete as $path) {
    //                     try {
    //                         $this->deleteFile($path);
    //                     } catch (\Throwable $e) {
    //                         // Log::warning("فشل حذف الملف: {$path}");
    //                     }
    //                 }
    //             });
    //         });

    //         return redirect()->route('teachers.index')->with([
    //             'flash.banner' => 'تم تحديث البيانات بنجاح',
    //             'flash.bannerStyle' => 'success',
    //         ]);

    //     } catch (\Throwable $e) {

    //         // ❌ حذف الملفات الجديدة (rollback)
    //         foreach ($uploadedFiles as $path) {
    //             $this->deleteFile($path);
    //         }

    //         return back()->withInput()->with([
    //             'flash.banner' => 'حدث خطأ أثناء التحديث',
    //             'flash.bannerStyle' => 'danger',
    //         ]);
    //     }
    // }
    public function delete(int $id)
    {
        DB::beginTransaction();

        try {
            $teacher = $this->teachers->findById($id);
            $user = $teacher->user;

            if (!$teacher || !$user) {
                throw new \Exception('Not found');
            }

            $filesToDelete = [];

            // الصورة
            if ($user->photo) {
                $filesToDelete[] = $user->photo;
            }

            // المستندات
            $documents = Document::where('documentable_id', $user->id)
                ->where('documentable_type', User::class)
                ->get();

            foreach ($documents as $doc) {
                if ($doc->file_path) {
                    $filesToDelete[] = $doc->file_path;
                }
            }

            // حذف من DB
            Document::where('documentable_id', $user->id)
                ->where('documentable_type', User::class)
                ->delete();

            $user->delete();

            DB::commit();

            // ✅ حذف الملفات بعد نجاح العملية
            DB::afterCommit(function () use ($filesToDelete) {
                foreach ($filesToDelete as $file) {
                    try {
                        $this->deleteFile($file);
                    } catch (\Exception $e) {
                        Log::error('File delete failed after commit', [
                            'file' => $file,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            });

            return true;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * حذف مدرس (ويمكنك توسيعها لحذف/تعامل مع User)
     */

    //  public function delete2(int $id)
    // {
    //     $teacher = $this->teachers->findById($id);

    //     if (!$teacher) {
    //         throw new \Exception("Teacher not found");
    //     }

    //     DB::transaction(function () use ($teacher) {
    //         // فقط DB
    //     });

    //     DB::afterCommit(function () use ($teacher) {
    //         event(new \App\Events\UserDeleted($teacher->user_id));
    //     });

    //     return true;
    // }
    // public function delete3(int $id)
    // {
    //     $teacher = $this->teachers->findById($id);

    //     if (!$teacher) {
    //         throw new \Exception('غير موجود');
    //     }

    //     DB::transaction(function () use ($teacher) {
    //         // فقط DB state changes لو تحتاج
    //     });

    //     DB::afterCommit(function () use ($teacher) {
    //         event(new UserDeleted($teacher->user_id));
    //     });

    //     return true;
    // }
    /**
     * جميع المعلمين لمدرسة معينة بدون Pagination (للاستخدامات الداخلية)
     */
    public function getBySchool(): Collection
    {
        return $this->teachers->getBySchool();
    }

    /**
     * قائمة المعلمين لمدرسة مع Pagination + بحث
     * مناسبة مباشرة لصفحة Index (مثل صفحة الحافلات)
     */
    public function paginatedBySchool(
        int $schoolId,
        int $perPage = 15,
        ?string $search = null
    ): LengthAwarePaginator {
        return $this->teachers->paginateBySchool($perPage, $schoolId, $search);
    }

    /**
     * إحصائيات سريعة للمدرسة (للكروت في صفحة Index)
     */
    public function getAllteacherForSchool($request)
    {
        $schoolId = Auth::user()->school_id;
        $total = $this->teachers->countBySchool($schoolId);
        $masters = $this->teachers->countMastersBySchool($schoolId);
        $avgExp = $this->teachers->avgExperienceBySchool($schoolId);
        $teachers = $this->paginatedBySchool(10, $schoolId, $request->query('search'));

        $states = [
            'totalTeachers'   => $total,
            'mastersCount'    => $masters,
            'avgExperience'   => round($avgExp, 1),
            'withExperience'  => $this->getBySchool($schoolId)
                ->filter(fn($t) => ($t->expirt_years ?? 0) > 0)
                ->count(),
        ];

        return inertia::render('Teachers/index', [
            'teachers' => $teachers,
            'stats'    => $states
        ]);
    }
    public function countadmin(int $schoolId): int
    {
        $count = $this->teachers->countSchoolBusAdmin($schoolId);
        return $count;
    }
    // public function store1($request)
    // {
    //     try {
    //         $teacher = $this->teachers->create($request);
    //         $user = $teacher['user'];
    //         $uploadedDocuments = [
    //             'university_certificate' => $request->file('university_certificate'),
    //             'contract_image' => $request->file('contract_image'),
    //             'Cv_image' => $request->file('Cv_image'),
    //         ];
    //         if ($user && $teacher['success'] === true) {
    //             foreach ($uploadedDocuments as $type => $file) {

    //                 if ($file) {
    //                     $upload = $this->fileUploadService->upload(
    //                         $file,
    //                         'users/documents',
    //                         $type
    //                     );

    //                     Document::create([
    //                         'documentable_id' => $user->id,
    //                         'documentable_type' => User::class,
    //                         'document_type' => $type,
    //                         'file_path' => $upload['path'],
    //                         'file_name' => $upload['original_name'],
    //                     ]);
    //                 }
    //             }
    //             $request->session()->flash('flash.banner', $teacher['message']);
    //             $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ
    //             return redirect()
    //                 ->route('teachers.index');
    //         }
    //     } catch (Exception $e) {
    //         $request->session()->flash('flash.banner', $teacher['message']);
    //         $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ
    //         return redirect()->back();
    //     }
    // }
    //   public function store($request)
    // {
    //     $uploadedFiles = [];

    //     try {
    //         return DB::transaction(function () use ($request, &$uploadedFiles) {

    //             // 1. Create User + Teacher
    //             $teacher = $this->teachers->create($request);

    //             if (!$teacher['success']) {
    //                 throw new \Exception($teacher['message']);
    //             }

    //             $user = $teacher['user'];

    //             // 2. Upload Documents
    //             $files = [
    //                 'university_certificate',
    //                 'contract_image',
    //                 'Cv_image'
    //             ];

    //             foreach ($files as $type) {

    //                 $file = $request->file($type);
    //                 if (!$file) continue;

    //                 $upload = $this->fileUploadService->upload(
    //                     $file,
    //                     'teachers/documents',
    //                     $type
    //                 );

    //                 $uploadedFiles[] = $upload;

    //                 $user->documents()->create([
    //                     'document_type' => $type,
    //                     'file_path' => $upload['path'],
    //                     'file_name' => $upload['original_name'],
    //                 ]);
    //             }

    //             return $teacher;
    //         });

    //     } catch (\Throwable $e) {

    //         $this->fileUploadService->rollback($uploadedFiles);

    //         Log::error('Teacher Store Failed', [
    //             'message' => $e->getMessage()
    //         ]);

    //         throw $e;
    //     }
    // }
    // public function delete1(int $id)
    // {
    //     return DB::transaction(function () use ($id) {
    //         $teacher = $this->teachers->findById($id);

    //         if (! $teacher) {
    //             return false;
    //         }

    //         // ممكن تحذف اليوزر أو تعمل ديأكتيفيت فقط حسب منطقك
    //         $this->users->delete($teacher->user_id);

    //         return $this->teachers->delete($id);
    //     });
    // }
    /* =========================
       UPDATE TEACHER (SAFE)
    ==========================*/
    // public function update($request, int $id)
    // {
    //     $newFiles = [];
    //     $oldFiles = [];

    //     try {
    //         DB::transaction(function () use ($request, $id, &$newFiles, &$oldFiles) {

    //             $teacher = $this->teachers->findById($id);

    //             $this->users->update($request, $teacher->user_id);
    //             $this->teachers->update($id, $request);

    //             $types = ['university_certificate', 'contract_image', 'Cv_image'];

    //             foreach ($types as $type) {

    //                 $file = $request->file($type);
    //                 if (!$file) continue;

    //                 $upload = $this->fileUploadService->upload(
    //                     $file,
    //                     'teachers/documents',
    //                     $type
    //                 );

    //                 $newFiles[] = $upload;

    //                 $old = $teacher->user->documents()
    //                     ->where('document_type', $type)
    //                     ->first();

    //                 if ($old) {
    //                     $oldFiles[] = $old->file_path;

    //                     $old->update([
    //                         'file_path' => $upload['path'],
    //                         'file_name' => $upload['original_name'],
    //                     ]);
    //                 } else {
    //                     $teacher->user->documents()->create([
    //                         'document_type' => $type,
    //                         'file_path' => $upload['path'],
    //                         'file_name' => $upload['original_name'],
    //                     ]);
    //                 }
    //             }
    //         });

    //         // delete old after success
    //         foreach ($oldFiles as $file) {
    //             $this->fileUploadService->delete($file);
    //         }

    //         return true;

    //     } catch (\Throwable $e) {

    //         // rollback new uploads
    //         $this->fileUploadService->rollback($newFiles);

    //         throw $e;
    //     }
    // }

    /* =========================
       DELETE TEACHER (EVENT DRIVEN)
    ==========================*/
    // public function update1($request, int $id)
    // {
    //     try {
    //         DB::beginTransaction();
    //         $teacher = $this->teachers->findById($id);
    //         $user = $this->users->update($request, $teacher->user_id);
    //         $teacher = $this->teachers->update($id, $request);
    //         $uploadedDocuments = [
    //             'university_certificate' => $request->file('university_certificate'),
    //             'contract_image' => $request->file('contract_image'),
    //             'Cv_image' => $request->file('Cv_image'),
    //         ];
    //         if ($user && $teacher) {
    //             foreach ($uploadedDocuments as $type => $file) {
    //                 if ($file) {
    //                     // حذف الملف القديم إذا كان موجود
    //                     $oldDoc = Document::where('documentable_id', $teacher->user_id)
    //                         ->where('documentable_type', User::class)
    //                         ->where('document_type', $type)
    //                         ->first();

    //                     if ($oldDoc) {
    //                         $this->deleteFile($oldDoc->file_path);
    //                         // رفع الملف الجديد
    //                         $upload = $this->fileUploadService->upload(
    //                             $file,
    //                             'users/documents',
    //                             $type
    //                         );
    //                         $oldDoc->update([
    //                             'document_type' => $type,
    //                             'file_path' => $upload['path'],
    //                             'file_name' => $upload['original_name']
    //                         ]);
    //                         // $oldDoc->delete();
    //                     } else {
    //                         $upload = $this->fileUploadService->upload(
    //                             $file,
    //                             'users/documents',
    //                             $type
    //                         );
    //                         Document::create([
    //                             'documentable_id' => $teacher->user_id,
    //                             'documentable_type' => User::class,
    //                             'document_type' => $type,
    //                             'file_path' => $upload['path'],
    //                             'file_name' => $upload['original_name'],
    //                         ]);
    //                     }
    //                 }
    //             }
    //         }



    //         DB::commit();

    //         $request->session()->flash('flash.banner', 'تم تحديث البيانات بنجاح');
    //         $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ
    //         return redirect()
    //             ->route('teachers.index');
    //     } catch (Exception $e) {

    //         $request->session()->flash('flash.banner', 'خطا في  تحديث البيانات ');
    //         $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ
    //         return redirect()->back();
    //     }
    // }
    // public function update2($request, int $id)
    // {
    //     $uploadedFiles = [];

    //     try {
    //         DB::transaction(function () use ($request, $id, &$uploadedFiles) {

    //             // 1. جلب المعلم
    //             $teacher = $this->teachers->findById($id);

    //             // 2. تحديث المستخدم
    //             $this->users->update(
    //                 $request->validated(),
    //                 $teacher->user_id
    //             );

    //             // 3. تحديث المعلم
    //             $teacher = $this->teachers->update(
    //                 $id,
    //                 $request->validated()
    //             );

    //             // 4. الملفات
    //             $uploadedDocuments = [
    //                 'university_certificate' => $request->file('university_certificate'),
    //                 'contract_image'        => $request->file('contract_image'),
    //                 'Cv_image'              => $request->file('Cv_image'),
    //             ];

    //             foreach ($uploadedDocuments as $type => $file) {
    //                 if (!$file) continue;

    //                 // رفع الملف أولاً
    //                 $upload = $this->fileUploadService->upload(
    //                     $file,
    //                     'users/documents',
    //                     $type
    //                 );

    //                 // نخزن المسار للاستخدام في rollback
    //                 $uploadedFiles[] = $upload['path'];

    //                 $oldDoc = Document::where('documentable_id', $teacher->user_id)
    //                     ->where('documentable_type', User::class)
    //                     ->where('document_type', $type)
    //                     ->first();

    //                 if ($oldDoc) {
    //                     // حذف القديم
    //                     $this->deleteFile($oldDoc->file_path);

    //                     $oldDoc->update([
    //                         'file_path' => $upload['path'],
    //                         'file_name' => $upload['original_name']
    //                     ]);
    //                 } else {
    //                     Document::create([
    //                         'documentable_id'   => $teacher->user_id,
    //                         'documentable_type' => User::class,
    //                         'document_type'     => $type,
    //                         'file_path'         => $upload['path'],
    //                         'file_name'         => $upload['original_name'],
    //                     ]);
    //                 }
    //             }
    //         });

    //         $request->session()->flash('flash.banner', 'تم تحديث البيانات بنجاح');
    //         $request->session()->flash('flash.bannerStyle', 'success');

    //         return redirect()->route('teachers.index');
    //     } catch (\Throwable $e) {

    //         // 🔥 rollback للملفات (مهم جدًا)
    //         foreach ($uploadedFiles as $path) {
    //             $this->deleteFile($path);
    //         }

    //         // (اختياري) تسجيل الخطأ
    //         // Log::error($e);

    //         $request->session()->flash('flash.banner', 'حدث خطأ أثناء التحديث');
    //         $request->session()->flash('flash.bannerStyle', 'danger');

    //         return redirect()->back();
    //     }
    // }

}
