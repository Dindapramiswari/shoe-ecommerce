<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FrontService;
use App\Models\Shoe;
use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\ShoeRepositoryInterface;

class FrontController extends Controller
{
    protected $frontService;
    public function __construct(FrontService $frontService)
    {
        $this->frontService = $frontService;
    }

    public function index()
    {
        $data = $this->frontService->getFrontPageData();
        return view('front.index', $data);    
    }

    public function details(Shoe $shoe) //model binding
    {
       
        return view('front.details', compact('shoe'));
    }
    public function category(Category $category)
    {
        
        return view('front.category', compact( 'category'));
    }
}
