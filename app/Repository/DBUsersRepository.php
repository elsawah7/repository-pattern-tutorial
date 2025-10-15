<?php

namespace App\Repository;

use App\Models\User;
use App\Repositoryinterface;
use App\Repositoryinterface\UserRepositoryInreface;

class DBUsersRepository implements UserRepositoryInreface
{
    public function all()
    {
        return User::all();
    }
    public function create($attributes)
    {
        return User::create($attributes);
    }
}
