<?php

namespace App\Repositories\Eloquent;

use Inertia\Inertia;
use Exception;
use App\Models\Stage;
use App\Models\Student;
use App\Models\Promotion;
use App\Models\School;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Contracts\StudentPromotionRepositoryInterface;

class StudentPromotionRepository implements StudentPromotionRepositoryInterface
{
    public function create()
    {
        $school = School::with(['stages', 'settings'])->find(Auth::user()->school_id);
        $stages = $school->stages;
        $accadimic_years = $school->settings;


        return [
           'stages'=> $stages,
            'accadimic_years'=> $accadimic_years,
        ];
    }

    public function index()
    {
        $promotions = Promotion::where('school_id', Auth::user()->school_id)
            ->with([
                'student.user:name,id',
                'fromStage',
                'fromGrade',
                'fromSection',
                'toStage',
                'toGrade',
                'toSection',
            ])
            ->get();
            return $promotions;

      
    }
//هذه الدالة تسنخدم لترقية جميع الطلاب او طالب محمد من خلال ارسال الايدي الخاص بالطالب
    public function store($request)
    {
        try {
            if($request->promtion =="all"){
                 $query = Student::where([
                ['stage_id',      '=', $request->stage_id],
                ['grade_id',      '=', $request->Grade_id],
                ['section_id',    '=', $request->section_id],
                ['year_admitted', '=', $request->academic_year],
            ]);

            }else{
                    $query = Student::where([
                        ['id',             '=', $request->promtion],
                ['stage_id',      '=', $request->stage_id],
                ['grade_id',      '=', $request->Grade_id],
                ['section_id',    '=', $request->section_id],
                ['year_admitted', '=', $request->academic_year],
            ]);

            }
            // 1. تحديد الاستعلام الأساسي (بدون جلب البيانات)
            $query = Student::where([
                ['stage_id',      '=', $request->stage_id],
                ['grade_id',      '=', $request->Grade_id],
                ['section_id',    '=', $request->section_id],
                ['year_admitted', '=', $request->academic_year],
            ]);

            // 2. التحقق من الوجود بكفاءة عالية
            if (!$query->exists()) {
                return redirect()
                    ->route('promotions.create')
                    ->with('status', 'لا توجد بيانات مطابقة لشروط الترقية');
            }

            DB::transaction(function () use ($query, $request) {
                // 3. معالجة البيانات على دفعات (Chunks) للحفاظ على الذاكرة
                $query->orderBy('id')->chunkById(100, function ($students) use ($request) {

                    $studentIds = $students->pluck('id')->toArray();

                    // 4. التحديث الجماعي للطلاب (استعلام واحد فقط لهذه الدفعة)
                    // هذا بديل عن Loop الـ $student->update() البطيء جداً
                    Student::whereIn('id', $studentIds)->update([
                        'stage_id'      => $request->stage_id_new,
                        'grade_id'      => $request->Grade_id_new,
                        'section_id'    => $request->section_id_new,
                        'year_admitted' => $request->academic_year_new,
                    ]);

                    // 5. تجهيز بيانات جدول الترقيات في الذاكرة (Memory)
                    $promotionRows = $students->map(function ($student) use ($request) {
                        return [
                            'student_id'        => $student->id,
                            'school_id'         => Auth::user()->school_id,
                            'from_stage_id'     => $request->stage_id,
                            'from_grade_id'     => $request->Grade_id,
                            'from_section_id'   => $request->section_id,
                            'academic_year'     => $request->academic_year,
                            'to_stage_id'       => $request->stage_id_new,
                            'to_grade_id'       => $request->Grade_id_new,
                            'to_section_id'     => $request->section_id_new,
                            'academic_year_new' => $request->academic_year_new,
                            'created_at'        => now(),
                            'updated_at'        => now(),
                        ];
                    })->toArray();

                    // 6. استخدام Upsert لإدخال/تحديث سجلات الترقية دفعة واحدة
                    Promotion::upsert(
                        $promotionRows,
                        ['student_id'], // المفتاح الفريد لمنع التكرار
                        ['to_stage_id', 'to_grade_id', 'to_section_id', 'academic_year_new', 'updated_at']
                    );
                });
            });

            return redirect()->route('promotions.index')->with('status', 'تمت عملية الترقية بنجاح');
        } catch (\Exception $e) {
            // تسجيل الخطأ في الـ Log للمراجعة التقنية
            // \Log::error("Promotion Error: " . $e->getMessage());

            return redirect()->back()->with('status', 'حدث خطأ تقني، يرجى المحاولة لاحقاً');
        }
    }
   

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $promotion = Promotion::findOrFail($id);

                // إرجاع الطالب لحالته السابقة
                Student::where('id', $promotion->student_id)->update([
                    'stage_id'      => $promotion->from_stage_id,
                    'grade_id'      => $promotion->from_grade_id,
                    'section_id'    => $promotion->from_section_id,
                    'year_admitted' => $promotion->academic_year,
                ]);
                // حذف سجل الترقية
                Promotion::destroy($id);
            });

            return redirect()
                ->back()
                ->with('status', 'تم التراجع عن الترقية بنجاح');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('status', $e->getMessage());
        }
    }
    public function rollbackAll()
    {
        try {
            DB::transaction(function () {
                // 1) إعادة كل الطلاب لحالتهم قبل الترقية
                // نستخدم chunkById لتفادي استهلاك الذاكرة
                Promotion::orderBy('id')->chunkById(100, function ($promotions) {
                    foreach ($promotions as $promotion) {
                        Student::where('id', $promotion->student_id)->update([
                            'stage_id'      => $promotion->from_stage_id,
                            'grade_id'      => $promotion->from_grade_id,
                            'section_id'    => $promotion->from_section_id,
                            'year_admitted' => $promotion->academic_year,
                        ]);
                    }
                });

                // 2) حذف جميع سجلات الترقية
                Promotion::query()->delete(); // لا تستخدم truncate داخل transaction
            });

            return redirect()
                ->back()
                ->with('status', 'تم التراجع عن جميع الترقيات بنجاح');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('status', $e->getMessage());
        }
    }
}
