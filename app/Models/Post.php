<?php

namespace App\Models;

use App\Models\Concerns\AuditableBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Post extends Model
{
    use HasFactory;
    use SoftDeletes;
    use LogsActivity;
    use AuditableBy;

    protected $fillable = [
        'thumbnail',
        'slug',
        'title',
        'description',
        'content',
        'is_public',
    ];
    protected $guarded = ['id', 'created_by', 'updated_by', 'deleted_by'];

    public function topics()
    {
        return $this->belongsToMany(Topic::class, 'posts_topics');
    }


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->useLogName('post')
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject');
    }
}
