<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Traits\FilesTrait;
use Exception;
use Illuminate\Support\Facades\DB;

class UserRepository implements UserRepositoryInterface
{
    use FilesTrait;
    public function create( $request)
    {
        $user_data = $request->except('photo');
        if (! $request->hasFile('photo')) {
            $user = User::create($request->validated());
            return $user;
        } else {

            $photo = $this->uploadFile($request, 'photo', 'users');
            $user_data['photo'] = $photo;
            $user = User::create($user_data);
            return $user;
        }
    }

    public function update($request, $id)
    {

        try {
            $user = User::find($id);

            $data = $request->except('photo');

            // رفع صورة إذا موجودة
            if ($request->hasFile('photo')) {
                if ($user->photo) {
                    $this->deleteFile($user->photo);
                }

                $data['photo'] = $this->uploadFile($request, 'photo', 'users');
            }

            // إذا الباسورد فاضي لا تحدثه
            if (empty($request->password)) {
                unset($data['password']);
            }
            $user->update($data);

            return $user;
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function delete(User $user): bool
    {
        return $user->delete();
    }
    // public function create($data)
    // {
    //     return User::create($data->validated());
    // }

    // public function update($id, $data)
    // {
    //     return User::find($id)?->update($data->validated());
    // }

    // public function delete($id)
    // {
    //     return User::find($id)?->delete();
    // }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function findByUsername(string $username): ?User
    {
        return User::where('username', $username)->first();
    }

    public function findByType(string $type): Collection
    {
        return User::where('user_type', $type)->get();
    }

    public function findByIds(array $ids): Collection
    {
        return User::whereIn('id', $ids)->get();
    }
}
