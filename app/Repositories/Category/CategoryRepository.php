<?php

namespace APP\Repositories\Category;

use App\Models\Category;

class CategoryRepository implements CategoryRepositoryInterface {
    public function index() {
        return Category::all();
    }

    public function show($id) {

    }
}
