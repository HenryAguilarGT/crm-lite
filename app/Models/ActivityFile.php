<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityFile extends Model
{
    protected $table = 'activity_files';

    protected $fillable = ['activity_id', 'file_name', 'file_path', 'file_type', 'file_size', 'drive_file_id', 'drive_web_view_link'];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
