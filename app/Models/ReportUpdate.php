<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportUpdate extends Model
{
    protected $fillable = ['report_id', 'user_id', 'old_status', 'new_status', 'note'];
}
