<?php

namespace App\Services;

use Exception;
use App\DTOs\StageData;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\RedirectResponse;
use App\Repositories\Contracts\StageRepositoryInterface;

class StageService
{
    public function __construct(
        private StageRepositoryInterface $stageRepository
    ) {}

    public function getAllStages(int $schoolId)
    {
        return $this->stageRepository->all($schoolId);
    }

    public function getPaginatedStages(int $schoolId, int $perPage = 15)
    {
        return $this->stageRepository->paginate($schoolId, $perPage);
    }

    public function createStage(StageData $data)
    {
        try {
            DB::beginTransaction();

            $stage = $this->stageRepository->create($data->toArray());

            DB::commit();
            return $stage;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateStage(int $id, StageData $data)
    {
        try {
            DB::beginTransaction();

            $updated = $this->stageRepository->update($id, $data->toArray());

            DB::commit();
            return $updated;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

   public function deleteStage(int $id): RedirectResponse
{
    try {
        // التحقق من إمكانية الحذف
        if (!$this->stageRepository->canDelete($id)) {

            return redirect()->route('stages.index')
                ->with('flash.banner', 'لا يمكن حذف المرحلة لأنها مرتبطة بصفوف دراسية')
                ->with('flash.bannerStyle', 'danger');
        }

        DB::beginTransaction();

        $stage = $this->stageRepository->find($id);
        $stageName = $stage->name ?? 'المرحلة';

        $this->stageRepository->delete($id);

        DB::commit();

        return redirect()->route('stages.index')
            ->with('flash.banner', "تم حذف '{$stageName}' بنجاح")
            ->with('flash.bannerStyle', 'success');

    } catch (Exception $e) {
        DB::rollBack();

        return redirect()->route('stages.index')
            ->with('flash.banner', 'حدث خطأ أثناء الحذف لان المرحلة لديها صفوف مرتبطة بها')
            ->with('flash.bannerStyle', 'danger');
    }
}
}
