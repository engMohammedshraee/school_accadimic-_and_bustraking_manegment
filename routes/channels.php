<?php

use App\Models\User;
use App\Models\Student;
use App\Models\Bus;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('school.{schoolId}', function ($user, $schoolId) {
    return (int) $user->school_id === (int) $schoolId;
});

// Broadcast::channel('bus.location.{busId}', function ($user, $busId) {
//     // السماح لأولياء أمور الطلاب في هذه الحافلة بمتابعة الموقع
//     $bus = Bus::find($busId);
//     if (!$bus) return false;

//     return true;
    
// });
// Broadcast::channel('bus.tracking.{busId}', function ($user, $busId) {
//     // السماح لأولياء أمور الطلاب في هذه الحافلة بمتابعة الموقع
//     $bus = Bus::find($busId);
//     if (!$bus) return false;
//     $student=Student::where('bus_id',$busId)->get();
//     $user_ids=$student->guardians()->pluck('user_id')->toArray();
//     // foreach($student as $s){
//     //     if($s->guardians()->where('user_id', $user->id)->exists()){
//     //         return true;
//     //     }
//     // }


//     return $user
//         ->whereIn('id', $user_ids)
//         ->exists() || $user->id === $bus->driver_id;
// });

Broadcast::channel('parent.{parentId}.notifications', function ($user, $parentId) {
    return (int) $user->id === (int) $parentId;
});

Broadcast::channel('driver.{driverId}.notifications', function ($user, $driverId) {
    return (int) $user->id === (int) $driverId && $user->user_type === 'driver';
});

Broadcast::channel('school.{schoolId}.announcements', function ($user, $schoolId) {
    return (int) $user->school_id === (int) $schoolId;
});
