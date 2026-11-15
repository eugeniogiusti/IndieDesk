<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * For models that belong to a Project (which is soft-deletable).
 *
 * When a project is moved to the trash its children stay in the database,
 * so global lists must exclude them, otherwise $item->project is null.
 */
trait BelongsToActiveProject
{
    /**
     * Only records whose project is not soft-deleted.
     */
    public function scopeWithActiveProject(Builder $query): Builder
    {
        return $query->whereHas('project');
    }
}
