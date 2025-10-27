<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Enums\MainStatusEnum;
use App\Repositories\Categories\CategoryRepositoryInterface;
use Exception;

class CategoryController extends Controller
{
    protected $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function index()
    {
        $categories = $this->categoryRepository->all();
        return view('categories.index', compact('categories'));
    }

    public function store(CategoryRequest $request)
    {
        try {
            $data = $request->only(['name']);
            $data['status'] = MainStatusEnum::from(strtolower($request->status));
            $this->categoryRepository->create($data);
            return redirect()->back()->with('success', 'Category added.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(CategoryRequest $request, $id)
    {
        try {
            $data = $request->only(['name']);
            $data['status'] = MainStatusEnum::from(strtolower($request->status));
            $this->categoryRepository->update($id, $data);
            return redirect()->back()->with('success', 'Category updated.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->categoryRepository->delete($id);
            return redirect()->back()->with('success', 'Category deleted.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function toggleStatus($id)
    {
        try {
            $category = $this->categoryRepository->find($id);
            $newStatus = $category->status->value === 'active' ? 'inactive' : 'active';

            $category->update(['status' => $newStatus]);

            // Automatically update products when category is inactive
            if ($newStatus === 'inactive') {
                $category->products()->update(['status' => 'inactive']);
            }

            return response()->json([
                'success' => true,
                'status' => $newStatus,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
