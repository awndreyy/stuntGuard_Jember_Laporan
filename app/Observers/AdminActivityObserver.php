<?php

namespace App\Observers;

use App\Services\AdminLogService;
use Illuminate\Database\Eloquent\Model;

class AdminActivityObserver
{
    public function created(Model $model): void
    {
        $type = class_basename($model);
        $label = $this->resolveLabel($model);

        AdminLogService::record(
            action: 'create',
            targetType: $type,
            targetId: $model->getKey(),
            description: "Menambahkan data {$type}: {$label}",
            newValues: $model->getAttributes()
        );
    }

    public function updated(Model $model): void
    {
        $changes = $model->getChanges();
        unset($changes['updated_at'], $changes['remember_token']);

        if (empty($changes)) {
            return;
        }

        $oldValues = [];
        foreach (array_keys($changes) as $key) {
            $oldValues[$key] = $model->getOriginal($key);
        }

        $type = class_basename($model);
        $label = $this->resolveLabel($model);

        AdminLogService::record(
            action: 'update',
            targetType: $type,
            targetId: $model->getKey(),
            description: "Memperbarui data {$type}: {$label}",
            oldValues: $oldValues,
            newValues: $changes
        );
    }

    public function deleted(Model $model): void
    {
        $type = class_basename($model);
        $label = $this->resolveLabel($model);

        AdminLogService::record(
            action: 'delete',
            targetType: $type,
            targetId: $model->getKey(),
            description: "Menghapus data {$type}: {$label}",
            oldValues: $model->getOriginal()
        );
    }

    private function resolveLabel(Model $model): string
    {
        $candidateKeys = [
            'nama_balita',
            'nama',
            'nama_resep',
            'judul',
            'name',
            'email',
        ];

        foreach ($candidateKeys as $key) {
            if (! empty($model->getAttribute($key))) {
                return (string) $model->getAttribute($key);
            }
        }

        return '#' . $model->getKey();
    }
}