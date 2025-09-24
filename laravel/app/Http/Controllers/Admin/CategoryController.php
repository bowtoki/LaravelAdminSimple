<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Services\Admin\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index(Request $request)
    {
        $filters = $request->all(
            'keyword',
            'status',
            'dateRange'
        );
        $categories = $this->categoryService->list($filters, 10);

        return view('admin.categories.index', [
            'categories' => $categories,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return view('admin.categories.create', [
            'category' => new Category()
        ]);
    }

    public function store(CategoryRequest $request)
    {
        $flag = $this->categoryService->create($request);

        if($flag) {
            return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
        }else{
            return redirect()->route('admin.categories.index')->with('error', 'Failed to create category.');
        }
    }

    public function edit(Category $category)
    {
        return view('admin.categories.create', [
            'category' => $category,
        ]);
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $flag = $this->categoryService->update($category, $request);
        if($flag) {
            return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
        }else{
            return redirect()->route('admin.categories.index')->with('error', 'Failed to update category.');
        }
    }

    public function destroy(Category $category)
    {
        $flag = $this->categoryService->delete($category);
        if($flag) {
            return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
        }else{
            return redirect()->back()->with('error', 'Failed to delete category.');
        }
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');
        $success = $this->categoryService->bulkDelete($ids);

        return response()->json([
            'data' => $success,
            'message' => 'Delete categoy successfully.'
        ]);
    }

    public function changeStatus(Category $category, Request $request)
    {
        $category->update([
            'status' => $request->value ? Category::ACTIVE : Category::DISABLE,
        ]);

        return response()->json([
            'changed' => true
        ]);
    }

    public function checkChild(Request $request) {
        $ids = json_decode($request->input('ids'));
        $ids = is_array($ids) ? $ids : (array) trim($ids, "[]");
        $videos = Category::whereIn('id', $ids)->whereHas('videos')->get();
        $response = [];
        if($videos) {
            $response = [
                'data' => $videos,
                'message' => 'Get data success',
            ];
        }else{
            $response = [
                'data' => [],
                'message' => 'No data found'
            ];
        }
        return response()->json($response, 200);
    }
}
