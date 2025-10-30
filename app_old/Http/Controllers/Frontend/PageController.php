<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// HomeController.php
use App\Models\Product;
use App\Models\Banner;
use App\Models\Category;
use App\Models\SubCategory;



class PageController extends Controller
{
    public function home()
    {
        $mainbanner1 = Banner::where('active', 1)->where('order_no', 1)->first();
        $mainbanner2 = Banner::where('active', 1)->where('order_no', 2)->first();
        $mainbanner3 = Banner::where('active', 1)->where('order_no', 3)->first();
        $mainbanner4 = Banner::where('active', 1)->where('order_no', 4)->first();
        $secondarybanner = Banner::where('active', 1)->where('order_no', 5)->first();
        $latestProducts = Product::latest()->take(8)->get();




        // Step 1: Get the ID of the "Rings" category
        $ringsCategory = Category::where('name', 'Rings')->first();
        $ringsubcategories = [];
        if ($ringsCategory) {
            $ringsubcategories = SubCategory::where('category_id', $ringsCategory->id)
            ->where('status', 1)
            ->orderBy('id','asc')
            ->get();
        }

        $earringsCategory = Category::where('name', 'Earrings')->first();
        $earringsubcategories = [];
        if ($earringsCategory) {
            $earringsubcategories = SubCategory::where('category_id', $earringsCategory->id)
                ->where('status', 1)
                ->orderBy('id','asc')
                ->get();
        }

        $pendantsCategory = Category::where('name', 'Pendants')->first();
        $pendantsubcategories = [];
        if ($pendantsCategory) {
            $pendantsubcategories = SubCategory::where('category_id', $pendantsCategory->id)
                ->where('status', 1)
                ->orderBy('id','asc')
                ->get();
        }

        $bracletsCategory = Category::where('name', 'Bracelets')->first();
        $bracletsubcategories = [];
        if ($bracletsCategory) {
            $bracletsubcategories = SubCategory::where('category_id', $bracletsCategory->id)
                ->where('status', 1)
                ->orderBy('id','asc')
                ->get();
        }

        $necklacesCategory = Category::where('name', 'Necklace Set')->first();
        $necklacesubcategories = [];
        if ($necklacesCategory) {
            $necklacesubcategories = SubCategory::where('category_id', $necklacesCategory->id)
                ->where('status', 1)
                ->orderBy('id','asc')
                ->get();
        }

        $banglesCategory = Category::where('name', 'Bangles')->first();
        $banglesubcategories = [];
        if ($banglesCategory) {
            $banglesubcategories = SubCategory::where('category_id', $banglesCategory->id)
                ->where('status', 1)
                ->orderBy('id','asc')
                ->get();
        }


        return view('frontend.pages.home', compact('latestProducts', 'mainbanner1', 'mainbanner2', 'mainbanner3', 'mainbanner4', 'secondarybanner', 'ringsubcategories','earringsubcategories','pendantsubcategories','bracletsubcategories','necklacesubcategories','banglesubcategories'));
    }
    public function about()
    {
        $aboutbreadcrumbimage = Banner::where('active', 1)->where('order_no', 7)->first();
        return view('frontend.pages.about', compact('aboutbreadcrumbimage'));
    }
    public function blog()
    {
        $blogbreadcrumbimage = Banner::where('active', 1)->where('order_no', 8)->first();
        return view('frontend.pages.blog', compact('blogbreadcrumbimage'));
    }

    public function contact()
    {
        $contactbreadcrumbimage = Banner::where('active', 1)->where('order_no', 9)->first();
        return view('frontend.pages.contact', compact('contactbreadcrumbimage'));
    }

    public function product_detail()
    {
        return view('frontend.pages.product-detail');
    }



    public function accessories()
    {
        return view('frontend.pages.accessories');
    }
}
