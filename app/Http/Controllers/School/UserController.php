<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Services\UserService;
use App\DTOs\UserDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private UserService $userService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            $schoolId = $request->user()->school_id;
            $perPage = $request->get('per_page', 15);
            $userType = $request->get('user_type');

            $users = $this->userService->getUsersBySchool($schoolId, $perPage);

            if ($userType) {
                $users = $users->where('user_type', $userType);
            }

            return response()->json([
                'message' => 'تم جلب المستخدمين بنجاح',
                'users' => $users
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب المستخدمين',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(CreateUserRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $data['school_id'] = $request->user()->school_id;
            $data['code'] = $data['code'] ?? $this->userService->generateUserCode($data['school_id']);

            $userDTO = UserDTO::fromArray($data);
            $user = $this->userService->createUser($userDTO);

            return response()->json([
                'message' => 'تم إنشاء المستخدم بنجاح',
                'user' => $user
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في إنشاء المستخدم',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $user = $this->userService->findUserById($id);

            if (!$user) {
                return response()->json([
                    'message' => 'المستخدم غير موجود'
                ], 404);
            }

            if ($user->school_id !== request()->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بالوصول إلى هذا المستخدم'
                ], 403);
            }

            return response()->json([
                'message' => 'تم جلب بيانات المستخدم بنجاح',
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب بيانات المستخدم',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        try {
            $user = $this->userService->findUserById($id);

            if (!$user) {
                return response()->json([
                    'message' => 'المستخدم غير موجود'
                ], 404);
            }

            if ($user->school_id !== $request->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بتحديث هذا المستخدم'
                ], 403);
            }

            $userDTO = UserDTO::fromArray($request->validated());
            $success = $this->userService->updateUser($user, $userDTO);

            if ($success) {
                return response()->json([
                    'message' => 'تم تحديث المستخدم بنجاح',
                    'user' => $user->fresh()
                ]);
            }

            return response()->json([
                'message' => 'فشل في تحديث المستخدم'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في تحديث المستخدم',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $user = $this->userService->findUserById($id);

            if (!$user) {
                return response()->json([
                    'message' => 'المستخدم غير موجود'
                ], 404);
            }

            if ($user->school_id !== request()->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بحذف هذا المستخدم'
                ], 403);
            }

            $success = $this->userService->deleteUser($user);

            if ($success) {
                return response()->json([
                    'message' => 'تم حذف المستخدم بنجاح'
                ]);
            }

            return response()->json([
                'message' => 'فشل في حذف المستخدم'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في حذف المستخدم',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getDrivers(Request $request): JsonResponse
    {
        try {
            $schoolId = $request->user()->school_id;
            $drivers = $this->userService->getDriversBySchool($schoolId);

            return response()->json([
                'message' => 'تم جلب السائقين بنجاح',
                'drivers' => $drivers
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب السائقين',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getParents(Request $request): JsonResponse
    {
        try {
            $schoolId = $request->user()->school_id;
            $parents = $this->userService->getParentsBySchool($schoolId);

            return response()->json([
                'message' => 'تم جلب أولياء الأمور بنجاح',
                'parents' => $parents
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب أولياء الأمور',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
