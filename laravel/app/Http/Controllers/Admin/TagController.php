<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TagRequest;
use App\Models\Tag;
use App\Models\Domain;
use App\Services\Admin\TagService;
use Illuminate\Http\Request;
use App\Models\Video;

class TagController extends Controller
{
    protected $tagService;

    public function __construct(TagService $tagService)
    {
        $this->tagService = $tagService;
    }

    public function index(Request $request)
    {
        $filters = $request->all(
            'keyword',
            'status',
            'dateRange'
        );

        $tags = $this->tagService->list($filters, 10);

        return view('admin.tags.index', [
            'tags' => $tags,
            'filters' => $filters
        ]);
    }

    public function create()
    {
        $domains = Domain::all();
        $videos = Video::all();

        return view('admin.tags.create', [
            'tag' => new Tag(),
            'domains' => $domains,
            'videos' => $videos
        ]);
    }

    public function store(TagRequest $request)
    {
        $this->tagService->create($request->validated());

        return redirect()->route('admin.tags.index')
            ->with('success', 'Tag created successfully.');
    }

    public function edit(Tag $tag)
    {
        $domains = Domain::all();
        $videos = Video::all();
        $tag->load('videos');

        return view('admin.tags.create', [
            'tag' => $tag,
            'domains' => $domains,
            'videos' => $videos
        ]);
    }

    public function update(TagRequest $request, Tag $tag)
    {
        $success = $this->tagService->update($tag, $request->validated());

        return $success
            ? redirect()->route('admin.tags.index')->with('success', 'Domain updated successfully.')
            : redirect()->back()->with('error', 'Failed to update domain.');
    }

    public function destroy(Tag $tag)
    {
        $success = $this->tagService->delete($tag);

        return $success
            ? redirect()->route('admin.tags.index')->with('success', 'Tag deleted successfully.')
            : redirect()->back()->with('error', 'Failed to delete tag.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');
        $success = $this->tagService->bulkDelete($ids);

        return response()->json([
            'data' => $success,
            'message' => 'Delete domains successfully.'
        ]);
    }

    public function changeStatus(Tag $tag, Request $request)
    {
        $tag->update([
            'status' => $request->value ? Tag::ACTIVE : Tag::DISABLE,
        ]);

        return response()->json([
            'changed' => true
        ]);
    }
}
