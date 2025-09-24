<?php

namespace App\Services\Admin;

use App\Concern\ModelFilterTrait;
use App\Models\Category;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CategoryService
{
    use ModelFilterTrait;

    public function list($conditions = [], $limit = null)
    {
        $searchable = [
            'keyword' => function ($query, $keyword) {
                $query->where('name', 'like', '%' . $keyword . '%');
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

        $sortable = ['id', 'name'];

        $query = Category::query()->where('user_id', Auth::user()->id);

        return $this->filterModels($query, $searchable, $sortable, ['id', 'DESC'], $conditions, $limit);
    }

    public function create($request)
    {
        DB::beginTransaction();
        try {
            $payload = $request->only(['name', 'description', 'status']);
            $payload['user_id'] = auth()->user()->id ?? 1;
            Category::create($payload);
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            return false;
        }
    }

    public function update($category, $request)
    {
        DB::beginTransaction();
        try {
            $payload = $request->only(['name', 'description', 'status']);
            $payload['updated_at'] = now();
            $category->update($payload);
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            return false;
        }
    }

    public function bulkDelete($data)
    {
        return Category::whereIn('id', $data)->delete();
    }

    public function delete($categories)
    {
        return $categories->delete();
    }
}
