<?php

namespace App\Services\Admin;

use App\Concern\ModelFilterTrait;
use App\Models\Domain;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DomainService
{
    use ModelFilterTrait;


    public function list(array $conditions = [], ?int $limit = 10)
    {
        $searchable = [
            'keyword' => function ($query, $keyword) {
                $query->where('url', 'like', '%' . $keyword . '%');
            },
            'status' => function ($query, $value) {
                $query->where('status', $value);
            },
            'dateRange'  => function ($query, $value) {
                [$startDate, $endDate] = getDataDateRangePicker($value);

                if ($startDate && $endDate) {
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                }
            },
        ];

        $sortable = ['id', 'url', 'created_at'];

        $query = Domain::query();

        return $this->filterModels($query, $searchable, $sortable, ['id', 'DESC'], $conditions, $limit);
    }

    public function create(array $data): bool
    {
        try {
            Domain::create([
                'url' => $data['url'] ?? null,
                'status' => $data['status'] ?? 1,
            ]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }


    public function update($data, $inputs)
    {
        DB::beginTransaction();
        try {
            $data->update([
                'url' => $inputs['url'],
                'updated_at' => now(),
            ]);
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollback();
            return false;
        }
    }

    public function delete($domain)
    {
        return $domain->delete();
    }


    public function bulkDelete($data)
    {
        return Domain::whereIn('id', $data)->delete();
    }
}
