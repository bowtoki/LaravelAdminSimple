<?php

namespace App\Services\Admin;

use App\Concern\ModelFilterTrait;
use App\Models\Tag;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class TagService
{
    use ModelFilterTrait;

    /**
     * List tags with filters, pagination
     */
   public function list(array $conditions = [], ?int $limit = 10)
    {
        $searchable = [
            'keyword' => function ($query, $keyword) {
                $query->where('name', 'like', '%' . $keyword . '%');
            },
            'domain_id' => function ($query, $value) {
                $query->where('domain_id', $value);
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

        $sortable = ['id', 'name', 'domain_id', 'created_at'];

        $query = Tag::with(['domain', 'videos']);

        return $this->filterModels($query, $searchable, $sortable, ['id', 'DESC'], $conditions, $limit)
                    ->withQueryString();
    }

    public function create(array $data): ?Tag
    {
        $tag = Tag::create([
            'name' => $data['name'],
            'domain_id' => $data['domain_id'] ?? null,
        ]);
        if (!empty($data['video_ids'])) {
            $tag->videos()->sync($data['video_ids']);
        }
        return $tag;
    }

    public function update($data, $input)
    {
        DB::beginTransaction();
        try {
            $data->update([
                'name' => $input['name'],
                'domain_id' => $input['domain_id'] ?? null,
            ]);
            $data->videos()->sync($input['video_ids'] ?? []);
            DB::commit();
            return $data;
        } catch (Exception $e) {
            DB::rollback();
            return null;
        }
    }

    public function delete($tag)
    {
        return $tag->delete();
    }

    public function bulkDelete($ids)
    {
        $tags = Tag::whereIn('id', $ids)->get();

        foreach ($tags as $tag) {
            $tag->delete();
        }

        return $tag;
    }
}
