<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Auth;

trait AuditableBy
{
    public static function bootAuditableBy(): void
    {
        static::creating(function ($model) {
            $user_id = Auth::id();
            if ($user_id) {
                $model->forceFill([
                    'created_by' => $model->created_by ?? $user_id,
                    'updated_by' => $user_id,
                ]);
            }
        });

        static::updating(function ($model) {
            if ($user_id = Auth::id()) {
                $model->forceFill(['updated_by' => $user_id]);
            }
        });

        static::deleting(function ($model) {
            if ($user_id = Auth::id()) {
                $model->setAttribute('deleted_by', $user_id);
                $model->saveQuietly(); // Dùng để không kích hoạt sự kiện "updating", gọi chung là kích hoạt sự kiện
            }
        });

        if (method_exists(static::class, 'restored')) {
            static::restored(function ($model) {
                $model->forceFill(['deleted_by' => null])->saveQuietly();
            });
        }
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
    public function updater()
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }
    public function deleter()
    {
        return $this->belongsTo(\App\Models\User::class, 'deleted_by');
    }
}
