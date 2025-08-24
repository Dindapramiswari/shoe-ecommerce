<?php

namespace App\Services;

use App\Models\Shoe;
use App\Models\Category;
use App\Repositories\Contracts\ShoeRepositoryInterface;
use App\Repositories\Contracts\CategoryRepositoryInterface;

class FrontService
{
    protected $shoeRepository;
    protected $categoryRepository;

    public function __construct(
        ShoeRepositoryInterface $shoeRepository,
        CategoryRepositoryInterface $categoryRepository
    ) {
        $this->shoeRepository = $shoeRepository;
        $this->categoryRepository = $categoryRepository;
    }

    // data untuk halaman depan
    public function getFrontPageData(): array
    {
       $shoes = $this->shoeRepository->getAllNewShoes();
        $categories = $this->categoryRepository->getAllCategories();


        return compact('shoes', 'categories');
    }

    // data untuk halaman detail sepatu
    public function getShoeDetails(Shoe $shoe): array
    {
        return compact('shoe');
    }

    // data untuk halaman kategori
    public function getCategoryData(Category $category): array
    {
        // misal ambil sepatu yang masuk kategori ini
        $shoes = $this->shoeRepository->getByCategory($category->id);

        return compact('category', 'shoes');
    }
}
