<?php

namespace App\Http\Controllers;

use APP\Repositories\Category\CategoryRepository;
use APP\Repositories\Category\CategoryRepositoryInterface;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    private $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function index() {
        return $this->categoryRepository->index();
    }

    public function show($id) {

    }
}
