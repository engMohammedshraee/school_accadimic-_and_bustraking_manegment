<?php


namespace App\Repositories\Eloquent;


use App\Models\Fee;
use App\Models\Grade;
use App\Models\School;
use App\Models\Stage;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Contracts\FeesRepositoryInterface;

class FeesRepository implements FeesRepositoryInterface
{


    public function index()
    {

        // $school = Auth::user()->school;
        // $fees = $school->fees()
        //     ->with(['stage', 'grade'])
        //     ->orderBy('year', 'desc')
        //     ->orderBy('stage_id')
        //     ->orderBy('grade_id')
        //     ->get();

        $fees = Fee::with(['stage', 'grade'])
            ->whereHas('stage', function ($query) {
                $query->where('school_id', Auth::user()->school_id);
            })
            ->orderBy('year', 'desc')
            ->orderBy('stage_id')
            ->orderBy('grade_id')
            ->get();
            return $fees;
    }


    public function create()
    {

        $stages = Stage::where('school_id', Auth::user()->school_id)->get();
        return $stages;
    }


    public function edit($id)
    {

        $fee = Fee::findorfail($id);
        $editfee = Fee::with(['stage', 'grade'])->where('id', $fee->id)->first();
        return $editfee;
    }


    public function store($request)
    {
        $fees= Fee::create($request);
        
          return $fees;

       
    }



    public function update($request, $id)
    {
        try {
            $fees = Fee::findorfail($id);
            $fees->update($request->all());
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    public function destroy($id)
    {
        try {
            Fee::destroy($id);
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
