<?php

namespace App\Traits;

use App\Models\ActivityLog;

trait LogsActivity
{
    // log when something is created
    protected function logCreated($model, $description = null)
    {
        $modelName = class_basename($model);
        $desc = $description ?? "{$modelName} #{$model->id} created";
        
        ActivityLog::log('created', $desc, get_class($model), $model->id, $model->toArray());
    }

    // log when something is updated
    protected function logUpdated($model, $description = null, $changes = [])
    {
        $modelName = class_basename($model);
        $desc = $description ?? "{$modelName} #{$model->id} updated";
        
        ActivityLog::log('updated', $desc, get_class($model), $model->id, $changes);
    }

    // log when something is deleted
    protected function logDeleted($model, $description = null)
    {
        $modelName = class_basename($model);
        $desc = $description ?? "{$modelName} #{$model->id} deleted";
        
        ActivityLog::log('deleted', $desc, get_class($model), $model->id, $model->toArray());
    }

    // log any custom action
    protected function logAction($action, $description, $model = null, $properties = [])
    {
        ActivityLog::log(
            $action,
            $description,
            $model ? get_class($model) : null,
            $model ? $model->id : null,
            $properties
        );
    }
}
