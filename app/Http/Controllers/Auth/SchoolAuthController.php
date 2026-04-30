<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\CreateSchoolRequest;
use App\Services\SchoolService;
use App\DTOs\SchoolDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SchoolAuthController extends Controller
{
    public function __construct(private SchoolService $schoolService) {}

    public function register(CreateSchoolRequest $request): JsonResponse
    {
        try {
            $schoolDTO = SchoolDTO::fromArray($request->validated());
            $school = $this->schoolService->createSchool($schoolDTO);

            return response()->json([
                'message' => 'تم إنشاء المدرسة بنجاح',
                'school' => $school
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في إنشاء المدرسة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('school')->attempt($credentials)) {
            $school = Auth::guard('school')->user();
            $token = $school->createToken('school-auth-token')->plainTextToken;

            return response()->json([
                'message' => 'تم تسجيل الدخول بنجاح',
                'school' => $school,
                'token' => $token
            ]);
        }

        return response()->json([
            'message' => 'بيانات الاعتماد غير صحيحة'
        ], 401);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'تم تسجيل الخروج بنجاح'
        ]);
    }
}
