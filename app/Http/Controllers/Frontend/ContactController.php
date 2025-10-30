<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Contact;


use App\Models\Setting;
use Cache;
use App\Models\Collection;

class ContactController extends Controller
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
                $ringsubcategories = SubCategory::where('category_id', $ringsCategory->id)
                    ->where('status', 1)
                    ->orderBy('id','asc')
                    ->get();

                // Store in cache for 2 days
                Cache::put('RingsSubCategories', $ringsubcategories, now()->addDays(2));
            }
        }





        //{EARRINGS FINAL}
        $earringsCategory = Category::where('name', 'earrings')->first();
        $earringsubcategories = SubCategory::where('category_id', $earringsCategory ->id)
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
                $pendantsubcategories = SubCategory::where('category_id', $pendantCategory->id)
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
                $bracletsubcategories = SubCategory::where('category_id', $bracletsCategory->id)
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
                $necklacesubcategories = SubCategory::where('category_id', $necklacesCategory->id)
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
                $banglesubcategories = SubCategory::where('category_id', $banglesCategory->id)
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



    public function store(Request $request)
    {
        // Validate the form data
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
            'number' => 'required|string|unique:contacts,number',
        ]);

        // Save the data into the database
        Contact::create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastName,
            'email' => $request->email,
            'message' => $request->message,
            'number' => $request->number ?? null,
        ]);

        return back()->with('success', 'Your message has been sent successfully!');
    }
}

