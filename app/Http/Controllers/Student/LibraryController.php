<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Library;
use App\Services\LibraryService;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function __construct(
        protected LibraryService $library
    )
    {

    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        return $this->library->getLibrary();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->library->createlibrary();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return $this->library->storeLibrary($request);
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        return $this->library->editlibrary($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        return $this->library->updateLibrary($request,$id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        return $this->library->destroyLibrary($id);
    }
      public function downloadAttachment($id)
    {
        $file=Library::findorfail($id);
        $filename=$file['file_name'];
        return $this->library->downloadLibrary($filename);
    }
}
