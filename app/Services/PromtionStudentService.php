<?php 
namespace App\Services;

use App\Repositories\Eloquent\StudentPromotionRepository;
use Inertia\Inertia;

class PromtionStudentService
{
    public function __construct(
        public StudentPromotionRepository $student_promotion,
    ){

    }
    public function index(){
        $promotions = $this->student_promotion->index();
        // dd($promotions);
          return Inertia::render('Students/promotion/index', [
            'promotions' => $promotions,
            'status'     => session('status'),
        ]);
    }
    
        public function create()
        {
            $data= $this->student_promotion->create();
            // dd($data);
                return Inertia::render('Students/promotion/create', [
            'Stages' => $data['stages'],
            'accadimic_years' => $data['accadimic_years'],
            'status' => session('status'),
        ]);
        }
        public function store($request)
        {
            return $this->student_promotion->store($request);
        }
        public function destroy($id)
        {
            return $this->student_promotion->destroy($id);
        }
         public function rollbackAll(){
            return $this->student_promotion->rollbackAll();
         }



    
}