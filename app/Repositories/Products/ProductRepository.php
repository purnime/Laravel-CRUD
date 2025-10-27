<?php

namespace App\Repositories\Products;

use App\Models\Product;
use App\Enums\MainStatusEnum;
use Illuminate\Support\Facades\Storage;

class ProductRepository implements ProductRepositoryInterface
{
    protected $model;

    public function __construct(Product $product)
    {
        $this->model = $product;
    }

    public function all()
    {
        return $this->model->with('category')->get();
    }

    public function allActive()
    {
        return $this->model
            ->with('category')
            ->where('status', MainStatusEnum::ACTIVE)
            ->get();
    }

    public function allInactive()
    {
        return $this->model
            ->with('category')
            ->where('status', MainStatusEnum::INACTIVE)
            ->get();
    }

    public function getGroupedByStatus()
    {
        return [
            'active' => $this->allActive(),
            'inactive' => $this->allInactive()
        ];
    }

    public function find($id)
    {
        return $this->model->with('category')->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $product = $this->find($id);
        $product->update($data);
        return $product;
    }

    public function delete($id)
    {
        $product = $this->find($id);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        return $product->delete();
    }

    public function handleImageUpload($image, $oldImage = null)
    {
        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }
        $uniqueName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        return $image->storeAs('products', $uniqueName, 'public');
    }
}
