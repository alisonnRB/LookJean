<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['telefone', 'whatsapp', 'instagram', 'facebook', 'email'])]
class Midia extends Model {}
