<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\admin\UserGroupController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\SubCategoryController;
use App\Http\Controllers\admin\CollectionController;
use App\Http\Controllers\admin\OccassionController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\ContactInquiriesController;
use App\Http\Controllers\admin\CatalogRequestsController;
use App\Models\Product;
use App\Models\Banner;
use Illuminate\Support\Facades\Auth;


Route::get('/',[PageController::class,'home'])->name('home');
Route::get('/about-us',[PageController::class,'about'])->name('about');
Route::get('/men-collection',[FrontController::class,'men_collection'])->name('mens_collection');
Route::get('/women-collection',[PageController::class,'women_collection'])->name('womens_collection');
Route::get('/accessories',[PageController::class,'accessories'])->name('accessories');
Route::get('/blog',[PageController::class,'blog'])->name('blog');
Route::get('/product-detail',[PageController::class,'product_detail'])->name('product-detail');
Route::get('/contact',[PageController::class,'contact'])->name('contact');
Route::get('/error',[FrontController::class,'error'])->name('error');
Route::post('/submit-contact-form', [FrontController::class, 'submitContactForm'])->name('submit.contact.form');
Route::post('/Newsletter', [FrontController::class, 'newsletter'])->name('newsletter');
// User Pages Route ends here




// Dynamic routes start here
Route::get('/shop', [FrontController::class, 'all_productDetails'])->name('all_product.details');
// Route::get('/shop/{slug}', [FrontController::class, 'productDetails'])->name('product.details');
Route::get('/add-to-wishlist/{id}', [WishlistController::class, 'addToWishlist'])->name('add_to_wishlist');
Route::get('/reload-captcha', [FrontController::class, 'reloadCaptcha'])->name('reload-captcha');
Route::post('/filter-products', [FrontController::class, 'filterProducts'])->name('get_filter_product');
// Dynamic routes ends here


// user login/register routes start here
Route::get('/login', [FrontController::class, 'login'])->name('user.login');
Route::post('/login-post', [FrontController::class, 'loginPost'])->name('login.post');
Route::get('/register', [FrontController::class, 'register'])->name('register');
Route::post('/register-post', [FrontController::class, 'registerPost'])->name('register.post');
// user login/register routes ends here


Route::get('/forget-password', [FrontController::class, 'forgetPassword'])->name('forget.password');
Route::post('/forget-password', [FrontController::class, 'forgetPasswordPost'])->name('forget.password.post');
Route::get('/reset-password/{token}', [FrontController::class, 'resetPassword'])->name('reset.password');
Route::post('/reset-password', [FrontController::class, 'resetPasswordPost'])->name('reset.password.post');


// admin login routes
Route::get('/admin', [AuthController::class, 'index'])->name('login');
Route::post('admin-login', [AuthController::class, 'adminLogin'])->name('admin_login');
Route::get('state-by-country/{id}',[UserController::class,'stateByCountry'])->name('stateByCountry');


// only view pages on admin login
Route::middleware(['auth'])->group(function () {
    // Admin Logout
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

    //Dashboard
    Route::get('admin/dashboard',  [AdminController::class,'dashboard'])->name('admin.dashboard');

    //Admin Profile
    Route::get('admin/profile/edit-profile', [AdminController::class, 'edit_profile'])->name('admin.edit.profile');
    Route::post('admin/save-profile', [ProfileController::class, 'save_profile'])->name('save.profile');
    Route::get('admin/profile/view-profile', [AdminController::class, 'view_profile'])->name('admin.view.profile');
    Route::post('change-password', [ProfileController::class,'change_password'])->name('admin.change.password');

    //Admin Setting
    Route::get('admin/settings', [SettingController::class, 'settings'])->name('admin.settings');
    Route::get('admin/general-settings', [SettingController::class, 'settings'])->name('admin.general_setting');
    Route::post('admin/save-general-setting', [SettingController::class, 'save_general_setting'])->name('save_general_settings');
    Route::get('admin/company-settings', [SettingController::class, 'company_settings'])->name('admin.company_settings');
    Route::post('admin/save-company-setting', [SettingController::class, 'save_company_setting'])->name('save_company_settings');
    Route::get('admin/email-settings', [SettingController::class, 'email_settings'])->name('admin.email_setting');
    Route::post('admin/save-email-setting', [SettingController::class, 'save_email_setting'])->name('save_email_settings');

    //Logs
    Route::get('admin/logs', [AdminController::class, 'logs'])->name('admin.logs');


    // Customer Section Routes
    //Manage Customers
    Route::get('admin/customer', [UserController::class, 'users'])->name('admin.users');
    Route::get('admin/add-customer', [UserController::class, 'addUser'])->name('admin.add.user');
    Route::post('admin/add-customer-data', [UserController::class, 'addUserData'])->name('admin.add.user.data');
    Route::get('admin/edit-customer/{id}', [UserController::class, 'editUser'])->name('admin.edit.user');
    Route::post('admin/update-customer', [UserController::class, 'updateUser'])->name('admin.update.users');
    Route::get('delete/customer/{id}',[UserController::class,'deleteUser'])->name('delete.user');

    //Manage Customers Group
    Route::get('admin/customer-groups', [UserGroupController::class, 'userGroups'])->name('admin.user.groups');
    Route::get('admin/add-customer-groups', [UserGroupController::class, 'addUserGroup'])->name('admin.add.group');
    Route::post('admin/add-customergroup-data', [UserGroupController::class, 'addUserGroupData'])->name('admin.add.usergroup.data');
    Route::get('delete/customer-group/{id}',[UserGroupController::class,'deleteGroup'])->name('delete.group');
    Route::get('admin/edit-customer-group/{id}', [UserGroupController::class, 'editGroup'])->name('admin.edit.group');
    Route::post('admin/update-customer-group', [UserGroupController::class, 'updateGroup'])->name('admin.update.user');


    // Wishlist
    // Route::get('admin/wishlist', [WishlistsController::class, 'wishlists'])->name('admin.wishlists');
    // Route::get('admin/view-wishlist/{id}', [WishlistsController::class, 'wishlistView'])->name('admin.view_wishlist');


    // Catalog Section Routes
    //Products
    Route::get('admin/products', [ProductController::class, 'products'])->name('admin.products');
    Route::get('admin/add-product', [ProductController::class, 'addProduct'])->name('admin.add_product');
    Route::post('admin/add-product-data', [ProductController::class, 'addProductData'])->name('admin.add.product.data');
    Route::get('admin/edit-product/{id}',[ProductController::class,'editProduct'])->name('admin.edit_product');
    Route::post('admin/update-product', [ProductController::class, 'updateProduct'])->name('admin.update.product');
    Route::get('delete/product/{id}',[ProductController::class,'deleteProduct'])->name('delete.product');
    Route::POST('bulk-product-import', [ProductController::class, 'importExcel'])->name('bulk-product-import');

    //Categories
    Route::get('admin/categories', [CategoryController::class, 'categories'])->name('admin.categories');
    Route::post('admin/add_category_data', [CategoryController::class, 'addCategoryData'])->name('admin.add_category_data');
    Route::get('admin/edit-category/{id}',[CategoryController::class,'editCategory'])->name('admin.edit_category');
    Route::post('admin/update-category', [CategoryController::class, 'updateCategory'])->name('admin.edit.category');
    Route::get('delete/category/{id}',[CategoryController::class,'deleteCategory'])->name('delete.category');

    // Sub_Categories Routes
    Route::get('admin/subcategories', [SubCategoryController::class, 'subcategory'])->name('admin.subcategory');
    Route::get('admin/addsubcategories', [SubCategoryController::class, 'addsubcategory'])->name('admin.add.subcategory');
    Route::post('admin/addsubcategorydata', [SubCategoryController::class, 'addsubcategorydata'])->name('admin.add.subcategorydata');
    Route::get('delete/subcategory/{id}',[SubCategoryController::class,'deletesubcategory'])->name('delete.subcategory');
    Route::get('admin/edit-subcategory/{id}', [SubCategoryController::class, 'editSubcategory'])->name('admin.edit.subcategory');
    Route::post('admin/update-subcategory/{id}', [SubCategoryController::class, 'updateSubcategory'])->name('admin.update.subcategory');
    Route::get('/admin/get-subcategories/{category_id}', [SubCategoryController::class, 'getSubcategories'])->name('admin.get.subcategories');

    // Collection
    Route::get('admin/collections', [CollectionController::class, 'collections'])->name('admin.collections');
    Route::get('admin/add-collection', [CollectionController::class, 'addCollection'])->name('admin.add.collection');
    Route::post('admin/add-collection-data', [CollectionController::class, 'addCollectionData'])->name('admin.add.collection.data');
    Route::get('admin/edit-collection/{id}', [CollectionController::class, 'editCollection'])->name('admin.edit.collection');
    Route::post('admin/update-collection', [CollectionController::class, 'updateCollection'])->name('admin.update.collection');
    Route::get('delete/collection/{id}',[CollectionController::class,'deleteCollection'])->name('delete.collection');

    // Occasssion
    Route::get('admin/occassion', [OccassionController::class, 'occassion'])->name('admin.occassion');
    Route::get('admin/add-occassion', [OccassionController::class, 'addOccassion'])->name('admin.add.occassion');
    Route::post('admin/add-occassion-data', [OccassionController::class, 'addOccassionData'])->name('admin.add.occassion.data');
    Route::get('admin/edit-occassion/{id}', [OccassionController::class, 'editOccassion'])->name('admin.edit.occassion');
    Route::post('admin/update-occassion', [OccassionController::class, 'updateOccassion'])->name('admin.update.occassion');
    Route::get('delete/occassion/{id}',[OccassionController::class,'deleteOccassion'])->name('delete.occassion');

    //Banner
    Route::get('admin/banners', [BannerController::class, 'banners'])->name('admin.banners');
    Route::get('admin/add-banner', [BannerController::class, 'addBanner'])->name('admin.add.banner');
    Route::post('admin/add-banner-data', [BannerController::class, 'addBannerData'])->name('admin.add.banner.data');
    Route::get('admin/edit-banner/{id}', [BannerController::class, 'editBanner'])->name('admin.edit_banner');
    Route::get('delete/banner/{id}', [BannerController::class, 'deleteBanner'])->name('delete.banner');
    Route::post('admin/update-banner', [BannerController::class, 'editBannerData'])->name('admin.update.banner');

    //Contact Inquiries
    Route::get('admin/contact-inquiries', [ContactInquiriesController::class, 'contactInquiries'])->name('admin.contact.inquiries');
    Route::get('admin/view-contact-inquiry/{id}', [ContactInquiriesController::class, 'contactInquiriesView'])->name('admin.view.contact.inquiries');

    //Catalog Requests
    Route::get('admin/catalog-requests', [CatalogRequestsController::class, 'catalogRequests'])->name('admin.catalog.requests');
    Route::get('admin/catalog-request-detail/{id}', [CatalogRequestsController::class, 'catalogRequestsView'])->name('admin.view.catalog.requests');

});



Route::get('/{category}/{slug}', [FrontController::class, 'productDetails'])->name('product.details');
// Route::get('/{slug}', [FrontController::class, 'viewcategory'])->name('viewcategory');

// Category + subcategory routes (put these LAST)
Route::get('/{category_slug}/{subcategory_slug}', [FrontController::class, 'viewsubcategory'])->name('viewsubcategory');
Route::get('/{slug}', [FrontController::class, 'viewcategory'])->name('viewcategory');





Route::get('/clear-all-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    return 'All caches cleared successfully!';
});
