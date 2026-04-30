<?php

namespace App\Services;

use App\Repositories\Contracts\LibraryRepositoryInterface;
use Inertia\Inertia;

class LibraryService
{
    public function __construct(
        protected LibraryRepositoryInterface $library
    ) {}
    public function getLibrary()
    {
        $books = $this->library->index();
        return Inertia::render('Library/index', [
            'books' => $books
        ]);
    }
    public function createlibrary()
    {
        $stages =$this->library->create();
        return Inertia::render('Library/create',[
            'stages'=>$stages
        ]);
    }
    public function storeLibrary($request)
    {
        $storemessage = $this->library->store($request);
        if ($storemessage['success']) {
            $request->session()->flash('flash.banner', 'تم رفع الملف الى المكتبة  بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ


            return redirect()->route('library.index');
        } else {
            $request->session()->flash('flash.banner', 'لم يتم رفع الملف الى المكتبة   ');

            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ
            return redirect()->back();
        }
    }
    public function editlibrary($id)
    {
        $data= $this->library->edit($id);
          return Inertia::render('Library/edit',[
            'stages'=>$data['stages'],
            'book'=>$data['book']
        ]);
    }
    public function updateLibrary($request,$id)
    {
        $storemessage= $this->library->update($request,$id);
         if ($storemessage['success']) {
            $request->session()->flash('flash.banner', 'تم تعديل الملف الى المكتبة  بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ


            return redirect()->route('library.index');
        } else {
            $request->session()->flash('flash.banner', 'لم يتم تعديل الملف الى المكتبة   ');

            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ
            return redirect()->back();
        }
    }
    public function destroyLibrary($id)
    {
        $deletemessage= $this->library->destroy($id);
         if ($deletemessage['success']) {
           

            return redirect()->route('library.index');
        } else {
            return redirect()->back();
        }
    }
    public function downloadLibrary($filename)
    {
        return $this->library->download($filename);
    }
}
