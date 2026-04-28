<?php

namespace App\Services;

use App\Models\Voucher;

class VoucherService
{
    /**
     * Get paginated vouchers
     *
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getPaginatedVouchers($perPage = 10, $search = null, $insuranceId = null)
    {

        return Voucher::query()
            ->select(['id', 'insurance_id', 'name', 'type', 'value', 'max_discount', 'start_date', 'end_date', 'created_at', 'updated_at'])
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->when($insuranceId, function ($query, $insuranceId) {
                return $query->where('insurance_id', $insuranceId);
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }
}
