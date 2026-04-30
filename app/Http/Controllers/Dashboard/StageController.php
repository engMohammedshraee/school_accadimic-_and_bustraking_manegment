<?php

namespace App\Http\Controllers\Dashboard;

use Exception;
use Inertia\Inertia;
use App\Models\Stage;
use Inertia\Response;
use App\DTOs\StageData;
use App\Services\StageService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\StageResource;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\StoreStageRequest;
use App\Http\Requests\UpdateStageRequest;

class StageController extends Controller
{
    public function __construct(
        private StageService $stageService
    ) {}

    public function index(): Response
    {
        $schoolId = Auth::user()->school_id;

        $stages = Stage::forSchool($schoolId)
            ->withCount('grades')
            ->get();
        return Inertia::render('Stages/index', [
            'stages' => $stages,
            'status' => session('status')

        ]);
    }

    public function store(StoreStageRequest $request): RedirectResponse
    {
        try {
            $stageData = StageData::fromRequest($request);
            $this->stageService->createStage($stageData);
            $request->session()->flash('flash.banner', 'تم إنشاء المرحلة بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ


            return redirect()->route('stages.index');
        } catch (Exception $e) {
            $request->session()->flash('flash.banner', '    حدث خطأ أثناء إنشاء المرحلة: ' . $e->getMessage());
            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ

            return redirect()->back();
        }
    }

    public function update(UpdateStageRequest $request, int $id): RedirectResponse
    {
        try {
            $stageData = StageData::fromRequest($request);
            $this->stageService->updateStage($id, $stageData);

            $request->session()->flash('flash.banner', 'تم تحديث المرحلة الدراسية بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success');

            return redirect()->route('stages.index');
        } catch (Exception $e) {
            $request->session()->flash('flash.banner', 'حدث خطأ أثناء تحديث المرحلة: ' . $e->getMessage());
            $request->session()->flash('flash.bannerStyle', 'danger');

            return redirect()->back();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
            return $this->stageService->deleteStage($id);

    }
}
