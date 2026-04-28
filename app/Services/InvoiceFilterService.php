<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class InvoiceFilterService
{
    /**
     * Apply invoice filters to a query builder.
     *
     * @param Builder $query
     * @param array $params
     * @return Builder
     */
    public function apply(Builder $query, array $params): Builder
    {
        if (!empty($params['status'])) {
            $query->where('status', $params['status']);
        }

        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', '%' . $search . '%')
                    ->orWhere('patient_name', 'like', '%' . $search . '%');
            });
        }

        if (!empty($params['period'])) {
            if ($params['period'] == 'yesterday') {
                $query->whereDate('created_at', now()->yesterday());
            } elseif ($params['period'] == 'today' || $params['period'] == 'now') {
                $query->whereDate('created_at', now());
            }
        }

        if (!empty($params['start_date'])) {
            $query->whereDate('created_at', '>=', $params['start_date']);
        }

        if (!empty($params['end_date'])) {
            $query->whereDate('created_at', '<=', $params['end_date']);
        }

        return $query;
    }
}
