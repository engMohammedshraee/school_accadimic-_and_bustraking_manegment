<?php

namespace App\Policies;

use App\Models\User;
use App\Models\SubjectAssignment;

class SubjectAssignmentPolicy
{
    public function access(User $user, SubjectAssignment $assignment): bool
    {
        if ($user->role === 'admin') {
            return true;
        }
        
        if ($user->role === 'teacher') {
            return $assignment->teacher_id === $user->id;
        }
        
        return false;
    }
    
    public function approveGrades(User $user): bool
    {
        return $user->role === 'admin';
    }
}