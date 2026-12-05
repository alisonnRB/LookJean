<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['usuario', 'password'])]
#[Hidden(['password', 'remember_token'])]
class Adm extends Authenticatable
{
    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }
}
