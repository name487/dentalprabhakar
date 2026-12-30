<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['medicine', 'dose', 'frequency', 'duration', 'timing'])]
class PrescriptionItem extends Model
{
    public $timestamps = false;
}
