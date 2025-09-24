<?php

namespace App\Services\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Concern\ModelFilterTrait;
use App\Services\Media\ImageStoreService;

class UserService
{
    use ModelFilterTrait;

    protected $imageStoreService;

    public function __construct(ImageStoreService $imageStoreService)
    {
        $this->imageStoreService = $imageStoreService;
    }

    public function list($conditions = [], $limit = null)
    {
        $searchable = [
            'keyword' => function ($query, $keyword) {
                $query->where('name', 'LIKE', '%' . $keyword . '%')
                    ->orwhere('email', 'LIke', '%' . $keyword . '%');
            },
        ];

        $sortable = ['id', 'name'];

        $query = User::query();

        return $this->filterModels($query, $searchable, $sortable, ['id', 'DESC'], $conditions, $limit)->withQueryString();;
    }
    /**
     * Create a new user
     */
    public function create($inputs)
    {
        if ($inputs['avatar']) {
            $avatarImagePath = $this->imageStoreService->upload('user', $inputs['avatar']);
        }

        return User::create([
            'name' => $inputs['name'],
            'email' => $inputs['email'],
            'avatar' => $avatarImagePath ?? null,
            'password' => Hash::make($inputs['password']),
        ]);
    }

    /**
     * Update a user
     */
    public function update($post, $inputs)
    {

        if (isset($inputs['avatar']) && $inputs['avatar']) {
            if ($post->avatar) {
                $this->imageStoreService->delete([$post->avatar]);
            }
            $avatarImagePath = $this->imageStoreService->upload('user', $inputs['avatar']);
        }

        elseif (isset($inputs['avatar_remove']) && $inputs['avatar_remove'] === '1') {
            if ($post->avatar) {
                $this->imageStoreService->delete([$post->avatar]);
            }
            $avatarImagePath = null;
        }
        else {
            $avatarImagePath = $post->avatar;
        }
        $password = $post->password;
        if (!empty($inputs['password'])) {
            $password = Hash::make($inputs['password']);
        }


        $post->update([
            'name' => $inputs['name'],
            'email' => $inputs['email'],
            'avatar' => $avatarImagePath,
            'password' => $password,
        ]);

        return $post;
    }

    /**
     * Delete a user
     */
    public function delete(User $user): bool|null
    {
        if ($user->avatar) {
            $this->imageStoreService->delete([$user->avatar]);
        }

        return $user->delete();
    }

}
