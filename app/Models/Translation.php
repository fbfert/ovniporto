<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A Spanish or English version of one field of editable content (App\Domain\Localization). */
class Translation extends Model
{
    protected $fillable = ['subject_type', 'subject_id', 'field', 'locale', 'value', 'source_hash'];
}
