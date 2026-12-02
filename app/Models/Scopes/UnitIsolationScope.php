<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

/**
 * Enforces tenant isolation for reports and complaints.
 * Admins are global; unit staff see their unit and records explicitly assigned to them;
 * citizens see only records attached to their account. Guest tracking uses a secret token
 * and deliberately runs without an authenticated user.
 */
class UnitIsolationScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = Auth::user();

        // Public submission and secret-token tracking run as guests.
        if (! $user) {
            return;
        }

        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'citizen') {
            $builder->where($model->qualifyColumn('user_id'), $user->id);
            return;
        }

        if (in_array($user->role, ['department_head', 'staff'], true)) {
            $hasAssignedColumn = ! ($model instanceof \App\Models\LetterRequest);
            $builder->where(function (Builder $query) use ($user, $model, $hasAssignedColumn) {
                if ($user->department_id) {
                    $query->where($model->qualifyColumn('department_id'), $user->department_id);
                    if ($hasAssignedColumn) {
                        $query->orWhere($model->qualifyColumn('assigned_to'), $user->id);
                    }
                } elseif ($hasAssignedColumn) {
                    $query->where($model->qualifyColumn('assigned_to'), $user->id);
                } else {
                    $query->whereRaw('1 = 0');
                }
            });
            return;
        }

        // Unknown/unsupported roles must not inherit global visibility.
        $builder->whereRaw('1 = 0');
    }
}
