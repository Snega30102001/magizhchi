<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\HomeComponent;
use App\Http\Livewire\CartComponent;
use App\Http\Livewire\DetailComponent;
use App\Http\Livewire\CheckoutComponent;
use App\Http\Livewire\HeaderComponent;
use App\Http\Livewire\WishlistComponent;
use App\Http\Livewire\ContactComponent;
use App\Http\Livewire\ShopComponent;
use App\Http\Livewire\ProductComponent;
use App\Http\Livewire\AboutComponent;
use App\Http\Livewire\AllProductComponent;
use App\Http\Livewire\TrackingComponent;
use App\Http\Livewire\PrivacyPolicyComponent;
use App\Http\Livewire\ShippingPolicyComponent;
use App\Http\Livewire\TrmsAndConditionComponent;
use App\Http\Livewire\ReturnPolicyComponent;
use App\Http\Livewire\ProfileComponent;
use App\Http\Livewire\OrderHistoryComponent;
use App\Http\Livewire\AddressComponent;
use App\Http\Livewire\AddNewAddressComponent;
use App\Http\Livewire\EditAddressComponent;
use App\Http\Livewire\OrderHistoryDetailsComponent;
use App\Http\Livewire\ErrorPageComponent;
use App\Http\Livewire\MyAccountComponent;
use App\Models\Order;
use Carbon\Carbon;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', HomeComponent::class);
Route::get('shop/{slug}',ShopComponent::class)->name('shop');
Route::get('shop-category/{slug}',ProductComponent::class)->name('shop.category');
Route::get('/cart',CartComponent::class)->name('shop.cart');
Route::get('/product/{slug}',DetailComponent::class)->name('product.detail');
Route::get('/checkout',CheckoutComponent::class)->name('product.checkout');
Route::get('/search',HeaderComponent::class)->name('product.search');
Route::get('/wishlist',WishlistComponent::class)->name('product.wishlist');
Route::get('/contact-us',ContactComponent::class)->name('contact');
Route::get('/about-us',AboutComponent::class)->name('about');
Route::get('/all-products',AllProductComponent::class)->name('products');

Route::get('/privacy-policy',PrivacyPolicyComponent::class)->name('privacy_policy');
Route::get('/shipping-policy',ShippingPolicyComponent::class)->name('shipping_policy');
Route::get('/terms-and-condition',TrmsAndConditionComponent::class)->name('terms_and_condition');
Route::get('/return-policy',ReturnPolicyComponent::class)->name('return_policy');
Route::get('/profile-info',ProfileComponent::class)->name('profile_info');
Route::get('/order-history',OrderHistoryComponent::class)->name('order_history');
Route::get('/order-info/{id}',OrderHistoryDetailsComponent::class)->name('order_detail');
Route::get('/tracking-order',TrackingComponent::class)->name('track_order');
Route::get('/try-later',ErrorPageComponent::class)->name('error.page');

Route::get('my-account',MyAccountComponent::class)->name('my_account');
Route::get('/address',AddressComponent::class)->name('address');
Route::get('/add-new-address',AddNewAddressComponent::class)->name('add_new_address');
Route::get('/edit-address/{id}',EditAddressComponent::class)->name('address.edit');

Route::get('/dashboard', function () {
    if(auth()->user()->role==='admin'){
        return redirect()->route('admin.home');
    }else{
        return redirect()->route('my_account')->with('message', 'Login Successfully');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::get('subCategorySlug',[App\Http\Controllers\AdminController::class,'subCategorySlug'])->name('subCategorySlug');

Route::get('admin',[App\Http\Controllers\AdminController::class,'admin'])->name('admin.home');
Route::get('updateSlug',[App\Http\Controllers\AdminController::class,'updateSlug'])->name('update.slug');
Route::get('productSlug',[App\Http\Controllers\AdminController::class,'productSlug'])->name('product.slug');
Route::get('add_category/getSlug',[App\Http\Controllers\AdminController::class,'getSlug'])->name('category.slug');
Route::post('add_category_store',[App\Http\Controllers\AdminController::class,'add_category_store'])->name('add_category_store');
Route::get('view_category',[App\Http\Controllers\AdminController::class,'view_category'])->name('view_category');
Route::get('add_category',[App\Http\Controllers\AdminController::class,'add_category'])->name('add_category');
Route::get('delete_category/{id}',[App\Http\Controllers\AdminController::class,'delete_category']);
Route::get('add_product',[App\Http\Controllers\AdminController::class,'add_product'])->name('add_product');
Route::post('store_product',[App\Http\Controllers\AdminController::class,'store_product'])->name('store_product');
Route::get('product_show',[App\Http\Controllers\AdminController::class,'product_show'])->name('product_show');
Route::get('update_product/{id}',[App\Http\Controllers\AdminController::class,'update_product']);
Route::get('update_category/{id}',[App\Http\Controllers\AdminController::class,'update_category']);
Route::post('update_product_confirm/{id}',[App\Http\Controllers\AdminController::class,'update']);
Route::post('update_category_confirm/{id}',[App\Http\Controllers\AdminController::class,'update_category_confirm']);
Route::get('products_delete/{id}',[App\Http\Controllers\AdminController::class,'products_delete']);
Route::post('/delete-image', [App\Http\Controllers\AdminController::class,'deleteImage'])->name('delete_image');

Route::get('add_brand',[App\Http\Controllers\AdminController::class,'add_brand'])->name('add_brand');
Route::post('store_brand',[App\Http\Controllers\AdminController::class,'store_brand'])->name('store_brand');
Route::get('delete_subcategory/{id}',[App\Http\Controllers\AdminController::class,'delete_subcategory']);

Route::get('view_subcategory',[App\Http\Controllers\AdminController::class,'view_subcategory'])->name('view_subcategory');
Route::post('store_subcategory',[App\Http\Controllers\AdminController::class,'store_subcategory'])->name('store_subcategory');
Route::get('delete_another_subcategory/{id}',[App\Http\Controllers\AdminController::class,'delete_another_subcategory']);


Route::get('order_status/{slug}',[App\Http\Controllers\AdminController::class,'order_status'])->name('order_status');
Route::get('order_status/order_destroy/{id}',[App\Http\Controllers\AdminController::class,'order_destroy']);
Route::get('view_order/{id}',[App\Http\Controllers\AdminController::class,'view_order'])->name('view_order');
Route::get('order_status_update/{id}',[App\Http\Controllers\AdminController::class,'order_status_update'])->name('order_status_update');
Route::get('order_status/order_destroy/{id}',[App\Http\Controllers\AdminController::class,'order_destroy']);
Route::put('order_status_info/{id}',[App\Http\Controllers\AdminController::class,'order_status_info'])->name('order_status_info');

Route::get('/zoom/{slug}/{selectedImage}',[App\Http\Controllers\AdminController::class,'zoom'])->name('zoom');

Route::post('api/fetch-cities', [App\Http\Controllers\AdminController::class, 'fetchCity']);
Route::post('api/fetch-data', [App\Http\Controllers\AdminController::class, 'fetchData']);

Route::get('/download-excel', [App\Http\Controllers\AdminController::class,'downloadExcel'])->name('downloadExcel');
Route::get('/download-excel-product', [App\Http\Controllers\AdminController::class,'downloadExcelProduct'])->name('downloadExcelproduct');
Route::get('/order_info_remove', [App\Http\Controllers\AdminController::class,'order_info_remove'])->name('order_info_remove');

Route::get('/phonepe',[App\Http\Controllers\PaymentController::class,'phonepe'])->name('phonepe');
Route::any('/phonepe-response',[App\Http\Controllers\PaymentController::class,'response'])->name('response');   
Route::get('/success_message',[App\Http\Controllers\PaymentController::class,'success_message'])->name('success_message');


Route::post('/user_login',[App\Http\Controllers\UserController::class,'user_login'])->name('user_login');
Route::post('/user_register',[App\Http\Controllers\UserController::class,'user_register'])->name('user_register');
Route::post('/profile',[App\Http\Controllers\UserController::class,'profile'])->name('profile');


Route::post('/otp/verify', [App\Http\Controllers\UserController::class, 'verifiedOtp'])->name('otp.verify');
Route::get('/verification/{id}', [App\Http\Controllers\UserController::class, 'verification'])->name('verification');
Route::get('/otp/resend', [App\Http\Controllers\UserController::class, 'resendOtp'])->name('otp.resend');


Route::resource('cart_info', 'App\Http\Controllers\CartController')->names('cart_info');


require __DIR__.'/auth.php';
