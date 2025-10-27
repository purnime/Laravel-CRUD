<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Repositories\Products\ProductRepositoryInterface;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    // Display all products
    public function index()
    {
        $products = $this->productRepository->all();
        $activeProduct = $this->productRepository->allActive();
        $categories = Category::where('status', 'active')->get();

        return view('products.index', compact('products', 'categories'));
    }

    // Store new product //
    public function store(Request $request)
    {
        $data = $request->only(['name', 'qty', 'description', 'category_id', 'status']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->productRepository->handleImageUpload($request->file('image'));
        }

        $this->productRepository->create($data);

        return redirect()->back();
    }

    // Update existing product //
    public function update(Request $request, $id)
    {
        $data = $request->only(['name', 'qty', 'description', 'category_id', 'status']);

        if ($request->hasFile('image')) {
            $oldImage = $this->productRepository->find($id)->image;
            $data['image'] = $this->productRepository->handleImageUpload($request->file('image'), $oldImage);
        }

        $this->productRepository->update($id, $data);

        return redirect()->back();
    }


    public function destroy($id)
    {
        $this->productRepository->delete($id);
        return redirect()->back();
    }

    public function updateStatus(Request $request, $id)
    {
        $product = $this->productRepository->find($id);
        $product->update(['status' => $request->status]);

        return response()->json(['success' => true, 'status' => $request->status]);
    }


    public function filterByStatus($status)
    {
        $products = $this->productRepository->all()
            ->filter(fn($p) => $p->status->value === $status);

        $html = '';
        foreach ($products as $product) {
            $html .= view('products.product_row', ['product' => $product])->render();
        }

        return $html;
    }
}
