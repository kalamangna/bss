<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditObserver
{
    public function created(Model $model): void
    {
        $this->write($model, 'CREATE', null, $model->getAttributes());
    }

    public function updated(Model $model): void
    {
        $changes = $model->getChanges();
        $original = $model->getRawOriginal();

        unset($changes['updated_at']);

        if ($changes === []) {
            return;
        }

        $oldValues = array_intersect_key($original, $changes);
        $newValues = array_intersect_key($changes, $oldValues);

        $this->write($model, 'UPDATE', $oldValues, $newValues);
    }

    public function deleted(Model $model): void
    {
        $this->write($model, 'DELETE', $model->getAttributes(), null);
    }

    private function write(Model $model, string $action, ?array $oldValues, ?array $newValues): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'table_name' => $model->getTable(),
            'record_id' => $model->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
