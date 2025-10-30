<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Setting;
use App\Models\Collection;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Gender;
use App\Models\Product;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer('*', function ($view)
        {
            if (Auth::check()) {
                $userid =  Auth::user()->id;
                $user = User::where('id',$userid)->first();
                if($user->role == 2){
                    $users = User::where('id',$userid)->first();
                    $notification = $users->unreadNotifications;
                    view()->share('notifications', $notification);
                }else{
                }
             }

        });

        $collections = Collection::where('status',1)->where('active',1)->get();
        $categories = Category::orderBy('name')->where('status',1)->where('active',1)->get();
        // $subcategories = Subcategory::orderBy('name')->where('status',1)->get();
        $genders = Gender::where('status',1)->where('active',1)->get();
        view()->share('collections', $collections);
        view()->share('categories', $categories);
        // view()->share('subcategories', $subcategories);
        view()->share('genders', $genders);

        // Share the products globally with all views
        View::share('products', Product::all());
    }
}
