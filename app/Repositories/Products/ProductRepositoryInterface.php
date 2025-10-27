<?php

namespace App\Repositories\Products;

interface ProductRepositoryInterface
{
    public function all();
    public function allActive();
    public function find($id);
    public function create(array $data);
    public function update($id,array $data);
    public function delete($id);
    public function handleImageUpload($image);
}
