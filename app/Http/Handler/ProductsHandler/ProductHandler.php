<?php

namespace App\Http\Handler\ProductsHandler;

use App\Helpers\UploadHelper;
use App\Repositories\ProductRepository;
use Illuminate\Http\UploadedFile;

class ProductHandler
{
    protected $productRepo;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepo = $productRepository;
    }

    public function handleCreateProduct(array $data)
    {
        $data['published'] = $data['published'] ?? false;
        
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = UploadHelper::uploadImage($data['image'], 'product');
        }

        return $this->productRepo->store($data);
    }

    public function handleUpdateProduct(mixed $id, array $data)
    {
        $product = $this->productRepo->getById($id);

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            if ($product->image) {
                UploadHelper::deleteFile($product->image);
            }
            $data['image'] = UploadHelper::uploadImage($data['image'], 'product');
        }

        $this->productRepo->update($id, $data);
        return $this->productRepo->getById($id);
    }

    public function handleDeleteProduct(mixed $id)
    {
        $product = $this->productRepo->getById($id);

        if ($product->image) {
            UploadHelper::deleteFile($product->image);
        }

        return $this->productRepo->delete($id);
    }

    public function handleForceDeleteProduct(mixed $id)
    {
        $product = $this->productRepo->getById($id);

        if ($product->image) {
            UploadHelper::deleteFile($product->image);
        }

        return $this->productRepo->forceDelete($id);
    }

    public function handleProductStats()
    {
        $totalProduct = $this->productRepo->getAll();
        $publishedProduct = $this->productRepo->getWithFilters(['published' => true]);
        $draftProduct = $this->productRepo->getWithFilters(['published' => false]);
        $trashProduct = $this->productRepo->getTrashed(999);

        return [
            'total_product' => $totalProduct->count(),
            'published' => $publishedProduct->count(),
            'draft' => $draftProduct->count(),
            'trashed' => $trashProduct->total()
        ];
    }
}
