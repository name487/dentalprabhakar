<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'dose', 'frequency', 'duration', 'timing'])]
class Medicine extends Model {}
