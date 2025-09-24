<?php

namespace App\Concern;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

trait LogsAction
{
    protected $oldData = null;

    public function toArrayWithRelations()
    {
        $result = [];

        // Lấy thuộc tính cần log
        if (property_exists($this, 'attributesToLog')) {
            foreach ($this->attributesToLog as $attr) {
                $result[$attr] = $this->$attr ?? null;
            }
        }

        // Lấy quan hệ cần log
        if (property_exists($this, 'relationsToLog')) {
            foreach ($this->relationsToLog as $relation => $fields) {
                if (!$this->relationLoaded($relation)) {
                    $this->load($relation);
                }

                $related = $this->$relation;

                if ($related instanceof \Illuminate\Support\Collection) {
                    // Nhiều bản ghi
                    $result[$relation] = $related->map(function ($item) use ($fields) {
                        return collect($item)->only($fields)->toArray();
                    })->toArray();
                } elseif ($related) {
                    // Quan hệ 1 bản ghi
                    $result[$relation] = collect($related)->only($fields)->toArray();
                } else {
                    $result[$relation] = null;
                }
            }
        }
        return $result;
    }

    /**
     * Hàm so sánh sâu và lọc ra các trường thực sự thay đổi giữa 2 mảng
     */
    protected function getChangedAttributes(array $old, array $new): array
    {
        $changed = [];

        foreach ($new as $key => $value) {
            $oldValue = $old[$key] ?? null;

            // So sánh bằng json để so sánh sâu mảng
            if (json_encode($oldValue) !== json_encode($value)) {
                $changed[$key] = $value;
            }
        }

        return $changed;
    }

    /**
     * Ghi log tạo mới
     */
    public function logCreated()
    {
        $newData = $this->toArrayWithRelations();

        DB::table('action_logs')->insert([
            'log_name' => class_basename($this),
            'description' => class_basename($this) . ' created',
            'subject_type' => get_class($this),
            'subject_id' => $this->id,
            'causer_type' => Auth::check() ? get_class(Auth::user()) : null,
            'causer_id' => Auth::id(),
            'properties' => json_encode([
                'attributes' => $newData,
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Ghi log xóa
     */
    public function logDeleted()
    {
        $oldData = $this->toArrayWithRelations();

        DB::table('action_logs')->insert([
            'log_name' => class_basename($this),
            'description' => class_basename($this) . ' deleted',
            'subject_type' => get_class($this),
            'subject_id' => $this->id,
            'causer_type' => Auth::check() ? get_class(Auth::user()) : null,
            'causer_id' => Auth::id(),
            'properties' => json_encode([
                'old' => $oldData,
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Hàm log thủ công dùng khi log nhiều bảng quan hệ sau update
     */
    public function logUpdated(array $oldData, array $newData)
    {
        $changed = $this->getChangedAttributes($oldData, $newData);

        if (!empty($changed)) {
            $lastVersion = DB::table('action_logs')
                ->where('subject_type', get_class($this))
                ->where('subject_id', $this->id)
                ->count();

            $newVersion = $lastVersion + 1;  // Phiên bản tiếp theo

            DB::table('action_logs')->insert([
                'log_name' => class_basename($this),
                'description' => class_basename($this) . ' updated (relations)',
                'subject_type' => get_class($this),
                'subject_id' => $this->id,
                'causer_type' => Auth::check() ? get_class(Auth::user()) : null,
                'causer_id' => Auth::id(),
                'properties' => json_encode([
                    'old' => $oldData,
                    'changed' => $changed,
                    'version' => $newVersion,
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Boot trait hook event model tự động
     */
    // public static function bootLogsAction()
    // {
    //     static::created(function ($model) {
    //         $model->logCreated();
    //     });

    //     static::updating(function ($model) {
    //         $model->oldData = $model->toArrayWithRelations();
    //     });

    //     static::updated(function ($model) {
    //         $model->logUpdated();
    //     });

    //     static::deleting(function ($model) {
    //         $model->logDeleted();
    //     });
    // }
}
