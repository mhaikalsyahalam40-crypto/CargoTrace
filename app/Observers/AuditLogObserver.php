<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogObserver
{
    /**
     * Record model creation.
     */
    public function created(Model $model): void
    {
        $this->writeLog(
            action: 'created',
            model: $model,
            oldValues: null,
            newValues: $model->getAttributes()
        );
    }

    /**
     * Record model updates.
     */
    public function updated(Model $model): void
    {
        $changes = $model->getChanges();

        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $oldValues = [];

        foreach (array_keys($changes) as $key) {
            $oldValues[$key] = $model->getOriginal($key);
        }

        $this->writeLog(
            action: 'updated',
            model: $model,
            oldValues: $oldValues,
            newValues: array_intersect_key(
                $changes,
                $oldValues
            )
        );
    }

    /**
     * Record model deletion.
     */
    public function deleted(Model $model): void
    {
        $this->writeLog(
            action: 'deleted',
            model: $model,
            oldValues: $model->getOriginal(),
            newValues: null
        );
    }

    /**
     * Save audit log record.
     */
    private function writeLog(
        string $action,
        Model $model,
        ?array $oldValues,
        ?array $newValues
    ): void {
        $sensitiveKeys = ['password', 'remember_token'];
        if (is_array($oldValues)) {
            $oldValues = array_diff_key($oldValues, array_flip($sensitiveKeys));
        }
        if (is_array($newValues)) {
            $newValues = array_diff_key($newValues, array_flip($sensitiveKeys));
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'entity_type' => get_class($model),
            'entity_id' => $model->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => app()->runningInConsole()
                ? null
                : request()->ip(),
            'user_agent' => app()->runningInConsole()
                ? null
                : request()->userAgent(),
        ]);
    }
}
