<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model dasar: semua kolom boleh diisi lewat service (validasi ada di Form Request).
 */
abstract class BaseModel extends Model
{
    protected $guarded = ['id'];
}
