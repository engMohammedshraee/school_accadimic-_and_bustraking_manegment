<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
// use Illuminate\Database\Query\Builder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class Student extends Model
{
    use HasFactory;
    use SoftDeletes;
    //    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'school_id',
        'stage_id',
        'grade_id',
        'section_id',
        'bus_id',
        'year_admitted',
    ];

    protected $casts = [
        // 'year_admitted'=>'integer',
        // 'id_number'=>'integer'
    ];

    // العلاقات
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }
    public function Stage()
    {
        return $this->belongsTo(Stage::class, 'stage_id');
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function bus()
    {
        return $this->belongsTo(Bus::class)->withDefault([
            'plat_number' => 123
        ]);
    }

    // public function guardians()
    // {
    //     return $this->belongsToMany(Guardian::class, 'guardian_students')
    //         ->withPivot('relation')
    //         ->withTimestamps();
    // }

    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(
            Guardian::class,
            'guardian_students',
            'student_id',
            'guardian_id',
            'id',
            'id'
        )
            ->withPivot('relation')
            ->withTimestamps();
    }
    public function studentAccounts()
    {
        return $this->hasMany(StudentAccount::class);
    }
    public function feeInvoices()
    {
        return $this->hasMany(Fee_invoice::class);
    }
    public function receiptsStudents()
    {
        return $this->hasMany(ReceiptStudent::class);
    }
    public function processingfees()
    {
        return $this->hasMany(ProcessingFee::class);
    }
    public function expenses()
    {
        return $this->hasMany(ExpensesStudent::class);
    }
    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }
    public function Libraries()
    {
        return $this->hasMany(Library::class);
    }
    public function monthlymarks()
    {
        return $this->hasMany(MonthlyMark::class);
    }
    // نطاق بالمدرسة
    public function scopeBySchool($query, $schoolId)
    {
        return $query->where('school_id', $schoolId);
    }

    // نطاق بالصف الدراسي
    public function scopeByGrade($query, $gradeId)
    {
        return $query->where('grade_id', $gradeId);
    }

    // نطاق بالشعبة
    public function scopeBySection($query, $sectionId)
    {
        return $query->where('section_id', $sectionId);
    }

    // نطاق بالحافلة
    public function scopeByBus($query, $busId)
    {
        return $query->where('bus_id', $busId);
    }
    // protected static function booted(): void
    // {
    //     static::creating(function (Student $student) {
    //         if (empty($student->id_number)) {
    //             $currentYear = now()->year;
    //             $schoolId    = $student->school_id;

    //             $prefix = $currentYear . $schoolId;

    //             $lastStudent = Student::where('school_id', $schoolId)
    //                 ->where('id_number', 'LIKE', "{$prefix}%")
    //                 ->orderByDesc('id_number')
    //                 ->first();

    //             $nextSequentialId = 1;

    //             if ($lastStudent) {
    //                 $prefixLength   = strlen((string) $prefix);
    //                 $sequentialPart = substr($lastStudent->id_number, $prefixLength);
    //                 $nextSequentialId = ((int) $sequentialPart) + 1;
    //             }

    //             $student->id_number = $prefix . $nextSequentialId;
    //         }
    //     });
    // }
    public static function getTodayAttendanceStats(string $name, int $value,)
    {

        $query = self::where($name, $value);
        // $query = self::where($field, $Id);
        // ->where('grade_id', $gradeId)
        // ->orwhere('section_id', $gradeId);
        //لازم تعديل هذا ليتناسب مع الشعبة والصف

        $totalStudents = $query->count();
        // dd($totalStudents);

        $presentCount = $query->clone()
            ->whereHas('attendance', function ($q) {
                $q->whereDate('attendence_date', today())
                    ->where('attendence_status', true); // أو 'present'
            })->count();
        // dd($presentCount);


        $absentCount = $totalStudents - $presentCount;
        // dd($absentCount);


        return [
            'total' => $totalStudents,
            'present' => $presentCount,
            'absent' => $absentCount,
            'attendance_rate' => $totalStudents > 0
                ? round(($presentCount / $totalStudents) * 100, 2)
                : 0,
        ];
    }
      public function scopeFilter(Builder $builder, array $filters)
    {
        $options = array_merge([
            'id' => null,
            'section_id' => null,
            'grade_id' => null,
            'bus_id' => null,
        ], $filters);
        $builder->when($options['id'], function ($builder, $value) {
            $builder->where('id', $value);
        });
        $builder->when($options['section_id'], function ($builder, $value) {
            $builder->where('section_id', $value);
        });
        $builder->when($options['grade_id'], function ($builder, $value) {
            $builder->where('grade_id', $value);
        });
        $builder->when($options['bus_id'], function ($builder, $value) {
            $builder->where('bus_is', $value);
        });
    }
    protected static function booted()
    {
        static::creating(function ($model) {
            $school = School::find(Auth::user()->school_id);

            // تأكد من وجود مستخدم مسجل دخول
            if (Auth::check()) {
                $model->school_id = $school->id;
                $model->year_addmited = $school->current_session;
            }
        });
    }
 
    public function monthlyGrades()
    {
        return $this->hasMany(MonthlyGrade::class);
    }

    public function finalExams()
    {
        return $this->hasMany(FinalExam::class);
    }

    public function termResults()
    {
        return $this->hasMany(TermResult::class);
    }
}
