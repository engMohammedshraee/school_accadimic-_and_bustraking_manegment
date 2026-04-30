<?php

use App\Http\Controllers\Parent\Dashboard\MyChildrenController;
use App\Http\Controllers\Parent\parentController;
use Illuminate\Http\Request;
// use App\Http\Controllers\Parent\ParentController as ParentParentController;
// use App\Http\Controllers\Parent\ParentController;
use Illuminate\Support\Facades\Route;
Route::resource('/parent/mychildren',MyChildrenController::class);
Route::get('/parent/reportfees', [MyChildrenController::class, 'report_fees'])->name('parent.reportfees');
Route::get('cheldern/{parent_id}',[parentController::class,'chelderns'])->name('parent.chelderns');
Route::resource('/parents',parentController::class);
Route::get('headers',function(Request $request){
    $contenttype=$request->getAcceptableContentTypes();
    return $contenttype;
    $request->headers->set('XName','masar');
    $apname=$request->header('XName');
    return $apname;

    return $request->header('X-Header-Name');
});
// Route::get('children',[parentController::class,'mychildren'])->name('mychildren');