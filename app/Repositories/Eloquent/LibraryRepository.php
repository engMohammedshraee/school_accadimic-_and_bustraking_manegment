<?php

namespace App\Repositories\Eloquent;

use App\Models\Library;
use App\Models\Stage;
use App\Repositories\Contracts\LibraryRepositoryInterface;
use App\Traits\FilesTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LibraryRepository implements LibraryRepositoryInterface
{
    use FilesTrait;

    public function index()
    {
        $books = Library::with(['stage', 'grade', 'section', 'student.user', 'teacher.user'])->get();

        return $books;
    }

    public function create()
    {
        $stages = Stage::where('school_id', Auth::user()->school_id)->get();
        return $stages;
    }

    public function store($request)
    {
        try {
            $path = $this->uploadFile($request, 'file_name', 'library');
            $librarydata = $request->except('file_name');
            $librarydata['file_name'] = $path;

            Library::create($librarydata);
            return [
                'success' => true
            ];
        } catch (\Exception $e) {
            return [
                'success' => false
            ];
        }
    }

    public function edit($id) {
        $data['stages']=Stage::where('school_id',Auth::user()->school_id)->get();
        $data['book']=Library::findorfail($id);
        return $data;
    }

    public function update($request,$id) {
       try {

            $book = library::findorFail($id);
            // $book->title = $request->title;
            $data=$request->except('file_name');

            if($request->hasfile('file_name')){

                $this->deleteFile($book['file_name']);

               $file_name_new= $this->uploadFile($request,'file_name','library');

                $data['file_name'] =  $file_name_new;
            }

            $book->update($data);
              return [
                'success' => true
            ];
        } catch (\Exception $e) {
              return [
                'success' => false
            ];
        }
    }

    public function destroy($id) {
  try {

            $book = library::findorFail($id);
           
            if($book['file_name']){

                $this->deleteFile($book['file_name']);
                Library::destroy($id);

           }

              return [
                'success' => true
            ];
        } catch (\Exception $e) {
              return [
                'success' => false
            ];
        }

    }

    public function download($filename)
    {
        return Response()->download('storage/'.$filename);}
}
