<?php

namespace App\Models;

use App\Models\Concerns\AuditableBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class Topic extends Model
{
    use HasFactory;
    use SoftDeletes;
    use LogsActivity;
    use AuditableBy;

    protected $fillable = [
        'slug',
        'thumbnail',
        'title',
        'description'
    ];

    protected $guarded = ['id', 'created_by', 'updated_by', 'deleted_by'];
    
    
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->useLogName('topic')
        ->logAll()
        ->logOnlyDirty()
        ->dontSubmitEmptyLogs();
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject');
    }
}
