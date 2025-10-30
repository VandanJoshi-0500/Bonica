<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// HomeController.php
use App\Models\Product;
use App\Models\Banner;
use App\Models\Category;
use App\Models\subcategory;


use App\Models\Setting;
use Cache;
use App\Models\Collection;



class PageController extends Controller
{
    public function __construct()
    {
        $setting = Setting::first();
        if (Cache::has('Categories')) {
            $categories = Cache::get('Categories');
        } else {
            $categories = Category::where('status', 1)->where('active', 1)->orderBy('order_id', 'asc')->get();
            Cache::put('Categories', $categories, now()->addDays(2));
        }
        if (Cache::has('Collections')) {
            $collections = Cache::get('Collections');
        } else {
            $collections = Collection::where('status', 1)->where('active', 1)->orderBy('order_no', 'asc')->get();
            Cache::put('Collections', $collections, now()->addDays(2));
        }
        if (Cache::has('fine_jewelry')) {
            $fine_jewelry = Cache::get('fine_jewelry');
        } else {
            $fine_jewelry = Collection::where('parent', 3)->where('status', 1)->where('active', 1)->orderBy('order_no', 'asc')->get();
            Cache::put('fine_jewelry', $fine_jewelry, now()->addDays(2));
        }
        if (Cache::has('victorian_jewelry')) {
            $victorian_jewelry = Cache::get('victorian_jewelry');
        } else {
            $victorian_jewelry = Collection::where('parent', 4)->where('status', 1)->where('active', 1)->orderBy('order_no', 'asc')->get();
            Cache::put('victorian_jewelry', $victorian_jewelry, now()->addDays(2));
        }











        //{RINGS FINAL}
        if (Cache::has('RingsSubCategories')) {
            $ringsubcategories = Cache::get('RingsSubCategories');
        } else {
            // Fetch category
            $ringsCategory = Category::where('name', 'Rings')->first();
            $ringsubcategories = [];

            // If category exists, fetch subcategories
            if ($ringsCategory) {
                $ringsubcategories = subcategory::where('category_id', $ringsCategory->id)
                    ->where('status', 1)
                    ->orderBy('id','asc')
                    ->get();

                // Store in cache for 2 days
                Cache::put('RingsSubCategories', $ringsubcategories, now()->addDays(2));
            }
        }





        //{EARRINGS FINAL}
        $earringsCategory = Category::where('name', 'earrings')->first();
        $earringsubcategories = subcategory::where('category_id', $earringsCategory ->id)
                ->where('status', 1)
                ->orderBy('id','asc')
                ->get();


        // if (Cache::has('EarringsSubCategories')) {
        //     $earringsubcategories = Cache::get('EarringsSubCategories');
        // } else {
        //     // Fetch category
        //     $earringsCategory = Category::where('name', 'earrings')->first();

        //     $earringsubcategories = [];

        //     // If category exists, fetch subcategories
        //     if ($earringsCategory) {
        //         $earringsubcategories = SubCategory::where('category_id', $earringsCategory ->id)
        //             ->where('status', 1)
        //             ->orderBy('name')
        //             ->get();

        //         // Store in cache for 2 days
        //         Cache::put('EarringsSubCategories', $earringsubcategories, now()->addDays(2));
        //     }
        // }


        //{PENDANT FINAL}
        if (Cache::has('PendantSubCategories')) {
            $pendantsubcategories = Cache::get('PendantSubCategories');
        } else {
            // Fetch category
            $pendantCategory = Category::where('name', 'Pendants')->first();
            $pendantsubcategories = [];

            // If category exists, fetch subcategories
            if ($pendantCategory) {
                $pendantsubcategories = subcategory::where('category_id', $pendantCategory->id)
                    ->where('status', 1)
                    ->orderBy('id','asc')
                    ->get();

                // Store in cache for 2 days
                Cache::put('PendantSubCategories', $pendantsubcategories, now()->addDays(2));
            }
        }



        //{BRACLETS FINAL}
        if (Cache::has('BracletsSubCategories')) {
            $bracletsubcategories = Cache::get('BracletsSubCategories');
        } else {
            // Fetch category
            $bracletsCategory = Category::where('name', 'Bracelets')->first();
            $bracletsubcategories = [];

            // If category exists, fetch subcategories
            if ($bracletsCategory) {
                $bracletsubcategories = subcategory::where('category_id', $bracletsCategory->id)
                    ->where('status', 1)
                    ->orderBy('id','asc')
                    ->get();

                // Store in cache for 2 days
                Cache::put('BracletsSubCategories', $bracletsubcategories, now()->addDays(2));
            }
        }


        //{NECKLACE FINAL}
        if (Cache::has('NecklacesSubCategories')) {
            $necklacesubcategories = Cache::get('NecklacesSubCategories');
        } else {
            // Fetch category
            $necklacesCategory = Category::where('name', 'Necklace Set')->first();
            $necklacesubcategories = [];

            // If category exists, fetch subcategories
            if ($necklacesCategory) {
                $necklacesubcategories = subcategory::where('category_id', $necklacesCategory->id)
                    ->where('status', 1)
                    ->orderBy('id','asc')
                    ->get();

                // Store in cache for 2 days
                Cache::put('NecklacesSubCategories', $necklacesubcategories, now()->addDays(2));
            }
        }


        //{BANGLE FINAL}
        if (Cache::has('BanglesSubCategories')) {
            $banglesubcategories = Cache::get('BanglesSubCategories');
        } else {
            // Fetch category
            $banglesCategory = Category::where('name', 'Bangles')->first();
            $banglesubcategories = [];

            // If category exists, fetch subcategories
            if ($banglesCategory) {
                $banglesubcategories = subcategory::where('category_id', $banglesCategory->id)
                    ->where('status', 1)
                    ->orderBy('name')
                    ->get();

                // Store in cache for 2 days
                Cache::put('BanglesSubCategories', $banglesubcategories, now()->addDays(2));
            }
        }








        foreach ($categories as $key => $category) {
            $categoryData = Category::where('slug', $category->slug)->where('status', 1)->where('active', 1)->first();
            if (isset($categoryData)) {
                $products = Product::where('category_id', $categoryData->id)->where('status', 1)->where('active', 1)->whereNot('thumbnail', '')->orderBy('id', 'desc')->get();

                if (!blank($products)) {
                    $collect = [];
                    foreach ($products as $pr) {
                        if (!in_array($pr->collection, $collect)) {
                            array_push($collect, $pr->collection);
                        }
                    }
                    $cols = [];
                    if (!empty($collect)) {
                        foreach ($collect as $key => $col) {

                            $coll = Collection::where('id', $col)->first();
                            if ($coll) {
                                $cols[$key]['image'] = $coll->image;
                                $cols[$key]['name'] = $coll->name;
                                $cols[$key]['image_type'] = $coll->image_type;
                                $cols[$key]['id'] = $coll->id;
                                $cols[$key]['slug'] = $coll->slug;
                            }
                        }
                    }
                } else {
                    $cols = [];
                }
                $category[$category->slug] = $cols;
            }
        }

        view()->share('setting', $setting);
        view()->share('categories', $categories);
        view()->share('ringsubcategories', $ringsubcategories);
        view()->share('earringsubcategories', $earringsubcategories);
        view()->share('pendantsubcategories', $pendantsubcategories);
        view()->share('bracletsubcategories', $bracletsubcategories);
        view()->share('necklacesubcategories', $necklacesubcategories);
        view()->share('banglesubcategories', $banglesubcategories);
        view()->share('fine_jewelry', $fine_jewelry);
        view()->share('victorian_jewelry', $victorian_jewelry);
    }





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
    