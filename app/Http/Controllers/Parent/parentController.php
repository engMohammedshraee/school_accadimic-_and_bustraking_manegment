<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Http\Requests\Parenr\ParentRequest;
use App\Models\Guardian;
use App\Models\GuardianStudent;
use App\Services\ParentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class parentController extends Controller
{
    public function __construct(
        protected ParentService $parent
    )
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->parent->getallparent();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->parent->createparent();

        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ParentRequest $request)
    {
        // dd($request->all());
        return $this->parent->storeparent($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return $this->parent->editparent($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ParentRequest $request, int $id)
    {
        return $this->parent->updateparent($request,$id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        
               $parent=Guardian::findorfail($id);
        $parent->user->delete();
        return redirect()->back();
    }
     public function chelderns($parent_id){
        return $this->parent->chelderns($parent_id);
        
     }
     
}
