<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\Subcategory;
use App\Models\AnotherSubCategory;
use DataTables;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use \Cviebrock\EloquentSluggable\Services\SlugService;
use Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Description;
use Exception;
use App\Models\Size;

class AdminController extends Controller
{
    public function admin(){
        try {
            if(auth()->check() && auth()->user()->role === 'admin'){

               /* $ordersToDelete = Order::where('payment_status', '=', 'PAYMENT_PENDING')
                   ->where('created_at', '<=', now()->subDay()) 
                  ->get();

                $ordersToDeletes = Order::where('payment_status', '=', 'processing')
                    ->where('created_at', '<=', now()->subDay()) 
                    ->get();

                foreach ($ordersToDelete as $order) {
                    $order->delete();
                }        
                
                foreach ($ordersToDeletes as $order) {
                    $order->delete();
                } 
          removed code by uma  */
                $totalproducts =  count(DB::table('products')->get());
                $totalProducts_baby_shop= DB::table('products')->where('category_id', 1)->count();
                $totalProducts_home_decors = DB::table('products')->where('category_id', 2)->count();
                $totalProducts_mom_shop = DB::table('products')->where('category_id', 3)->count();

                $total_in_stock =  count(DB::table('products')->where('stock_status','=','instock')->get());
                $total_outof_stock =  count(DB::table('products')->where('stock_status','=','outofstock')->get());
                $total_order =  count(DB::table('orders')->where('delivery_status','=','processing')->get());
                $total_order_success =  count(DB::table('orders')->where('delivery_status','=','Delivered')->get());
                $data = [$totalproducts,$total_in_stock,$total_outof_stock,$total_order,$total_order_success,$totalProducts_baby_shop,$totalProducts_home_decors,$totalProducts_mom_shop];
                return view('admin.home',['data'=>$data]);
            } else {
                return redirect()->route('login');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while processing your request.');
        }
    }
    
    public function view_category(Request $request){
        try {
            if(auth()->check() && auth()->user()->role === 'admin'){
                $category = Category::all();
                return view('admin.view_category',['category' => $category]);
            } else {
                return redirect()->route('login');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching categories.');
        }
    }

    public function add_category(){
        try {
            if(auth()->check() && auth()->user()->role === 'admin'){
                return view('admin.add_category');
            } else {
                return redirect()->route('login');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while accessing add category page.');
        }
    }

    public function getSlug(Request $request){
        try {
            $slug = SlugService::createSlug(Category::class, 'slug', $request->name);
            return response()->json([
                'status' => true,
                'slug' => $slug
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while generating the slug.'
            ]);
        }
    }

    public function productSlug(Request $request){
        try {
            $slug = SlugService::createSlug(Product::class, 'slug', $request->name);
            return response()->json([
                'status' => true,
                'slug' => $slug
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while generating the product slug.'
            ]);
        }
    }

    public function subcategorySlug(Request $request){
        try {
            $slug = SlugService::createSlug(Subcategory::class, 'slug', $request->name);
            return response()->json([
                'status' => true,
                'slug' => $slug
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while generating the subcategory slug.'
            ]);
        }
    }

    public function updateSlug(Request $request){
        try {
            $slug = SlugService::createSlug(Product::class, 'slug', $request->name);
            return response()->json([
                'status' => true,
                'slug' => $slug
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while updating the slug.'
            ]);
        }
    }

    public function fetchCity(Request $request)
    {
        try {
            $data['brands'] = Subcategory::where("category_id",$request->category_id)->get(["name", "id"]);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'An error occurred while fetching cities.']);
        }
    }

    public function fetchData(Request $request)
    {
        try {
            $data['another_subcategory'] = AnotherSubCategory::where("subcategory_id",$request->brand)->get(["name", "id"]);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => 'An error occurred while fetching data.']);
        }
    }

    public function add_category_store(Request $request){
        try {
            $data = new Category;
            $data->name = $request->name;
            $data->slug = $request->slug;

            if ($request->hasfile('image')) {
                $file = $request->file('image');
                $extenstion = $file->getClientOriginalExtension();
                $filename = Carbon::now()->timestamp . '.' . $extenstion;
                $file->move(public_path('category'), $filename);
                $data->image = $filename;
            }
            $data->save();
            return redirect()->back()->with('message', 'Category Added Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding the category.');
        }
    }

    public function update_category($id){
        try {
            if(auth()->check() && auth()->user()->role === 'admin'){
                $category = Category::find($id);
                return view('admin.update_category',['category' => $category]);
            } else {
                return redirect()->route('login');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while accessing the update category page.');
        }
    }

    public function update_category_confirm($id, Request $request){
        try {
            $category = Category::find($id);
            $category->name = $request->name;
            $category->slug = $request->slug;
            if ($request->hasFile('image')) {
                if ($category->image) {
                    $path = public_path('category/' . $category->image);
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('category'), $filename);
                $category->image = $filename;
            }
            $category->update();
            return redirect()->route('view_category')->with('message', 'Category was updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating the category.');
        }
    }

    public function delete_category($id){
        try {
            $category = Category::find($id);
            if ($category->image) {
                $path = public_path('category/' . $category->image);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $category->delete();
            return redirect()->back()->with('message', 'Category Data Deleted Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while deleting the category.');
        }
    }

    public function add_product(){
        try {
            if(auth()->check() && auth()->user()->role === 'admin'){
                $categories = Category::all();
                return view('admin.add_product',['categories' => $categories]);
            } else {
                return redirect()->route('login');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while accessing add product page.');
        }
    }

    public function store_product(Request $request){
        try {
            $product=new Product;
            $product->sku = $request->sku;
            $product->name=$request->name;
            $product->slug=$request->slug;
            // $product->description=$request->description;
            $product->regular_price=$request->regular_price;
            $product->full_price=$request->full_price;
            $product->stock_status=$request->stock_status;
            $product->discount=$request->discount;
            $product->stock_status=$request->stock_status;
            $product->quantity=$request->quantity;
            $product->category_id=$request->category_id;
            $product->another_subcategory = $request->another_subcategory;
            // $product->sizes=$request->sizes;
            $product->subcategory_id=$request->brand;

            $product->material=$request->material;
            $product->brand=$request->brands;
            $product->colour=$request->colour;

            $product->top_trend=$request->top_trend;

            $product->field=$request->field;
            $product->field1=$request->field1;
            $product->field2=$request->field2;
            $product->field3=$request->field3;
            $product->field4=$request->field4;
            
            $product->weight=$request->weight;
            $product->weight_value=$request->weight_value;

            if ($request->hasFile('image')) {
                $images = [];
                foreach ($request->file('image') as $image) {
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $path = public_path('category/product/' . $filename);
                    $image->move(public_path('category/product'), $filename);
                    $images[] = $filename;
                }
            
                $product->image = json_encode($images);
                $product->save();
            }

            $product->save();

            if ($request->filled('descriptions')) {
                $descriptions = [];
                foreach ($request->descriptions as $description) {
                    $descriptions[] = new Description([
                        'description' => $description,
                        'product_id' => $product->id  // Set the product_id for each description
                    ]);
                }
            
                $product->descriptions()->saveMany($descriptions);
            }  

            // Handle sizes
            if ($request->filled('sizes')) {
                $sizes = [];
                foreach ($request->sizes as $key => $size) {
                    $sizes[] = new Size([
                        'sizes' => $size,  // Assuming the correct attribute name is 'size'
                        'size_quantity' => $request->size_quantity[$key],  // Using the corresponding size quantity
                        'product_id' => $product->id
                    ]);
                }
                $product->sizes()->saveMany($sizes);
            }

            // $sumOfSizeQuantities = Product::find($product->id);
            // $sumOfSizeQuantities = Size::where('product_id', $product->id)->sum('size_quantity');
            // $product->quantity = $sumOfSizeQuantities;
            // $product->save();

            return redirect()->back()->with('message', 'Product Added Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding the product.');
        }
    }

    public function product_show(){
        try {
            if(auth()->check() && auth()->user()->role === 'admin'){
                $product=Product::latest()->get();
                $category=Category::all();
                $subcategory=Subcategory::all();
                return view('admin.product_show',['product'=>$product,'category'=>$category,'subcategory'=>$subcategory]);
            } else {
                return redirect()->route('login');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching products.');
        }
    }

    public function update_product($id){
        try {
            if(auth()->check() && auth()->user()->role === 'admin'){
                $product=Product::find($id);
                $category=Category::all();
                $subcategory=Subcategory::where('category_id',$product->category_id)->get();
                $another_subcategory=AnotherSubCategory::where('subcategory_id',$product->subcategory_id)->get();
                return view('admin.update_product',['another_subcategory'=>$another_subcategory,'product'=>$product,'category'=>$category,'subcategory'=>$subcategory]);
            } else {
                return redirect()->route('login');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while accessing update product page.');
        }
    }

    public function update($id, Request $request){
        try {
            $product = Product::find($id);
            $product->sku = $request->sku;
            $product->name = $request->name;
            $product->slug = $request->slug;
            // $product->description = $request->description;
            $product->regular_price = $request->regular_price;
            $product->full_price = $request->full_price;
            $product->stock_status = $request->stock_status;
            $product->discount = $request->discount;
            $product->quantity = $request->quantity;
            $product->category_id=$request->category_id;
            $product->another_subcategory = $request->another_subcategory;
            // $product->sizes=$request->sizes;
            $product->subcategory_id=$request->brand;
    
            $product->top_trend=$request->top_trend;
            
            $product->field=$request->field;
            $product->field1=$request->field1;
            $product->field2=$request->field2;
            $product->field3=$request->field3;
            $product->field4=$request->field4;
    
            $product->weight=$request->weight;
            $product->weight_value=$request->weight_value;
            
            $product->material=$request->material;
            $product->brand=$request->brands;
            $product->colour=$request->colour;
    
            $product->descriptions()->delete();
    
            if ($request->filled('descriptions')) {
                $descriptions = [];
                foreach ($request->descriptions as $description) {
                    $descriptions[] = new Description([
                        'description' => $description,
                        'product_id' => $product->id
                    ]);
                }
    
                $product->descriptions()->saveMany($descriptions);
            }
    
    
            if ($request->hasFile('image')) {
                $newImages = [];
                
                // Upload new image(s)
                foreach ($request->file('image') as $image) {
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $path = public_path('category/product/' . $filename);
                    $image->move(public_path('category/product/'), $filename);
                    $newImages[] = $filename;
                }
            
                // Get existing images and merge with new images
                $existingImages = json_decode($product->image, true) ?? [];
                $mergedImages = array_merge($existingImages, $newImages);
            
                // Update product image field with the merged images
                $product->image = json_encode($mergedImages);
            }
            $product->update();

            $product->sizes()->delete();

            if ($request->filled('sizes')) {
                $sizes = [];
                foreach ($request->sizes as $key => $size) {
                    $sizes[] = new Size([
                        'sizes' => $size,  // Assuming the correct attribute name is 'size'
                        'size_quantity' => $request->size_quantity[$key],  // Using the corresponding size quantity
                        'product_id' => $product->id
                    ]);
                }
                $product->sizes()->saveMany($sizes);
            }

            // $sumOfSizeQuantities = Product::find($product->id);
            // $sumOfSizeQuantities = Size::where('product_id', $product->id)->sum('size_quantity');
            // $product->quantity = $sumOfSizeQuantities;
            // $product->save();
            
            return redirect('product_show')->with('message', 'Product was updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating the product.');
        }
    }
    public function products_delete($id){
        try {
            $product=Product::find($id);
            if ($product->image) {
                $oldImages = json_decode($product->image, true);
                if (!empty($oldImages)) {
                    foreach ($oldImages as $oldImage) {
                        $path = public_path('category/product/' . $oldImage);
                        if (file_exists($path)) {
                            unlink($path);
                        }
                    }
                }
            }
            $product->delete();
            return redirect()->back()->with('message', 'Product Data Deleted Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while deleting the product.');
        }
    }

    
    public function order_status($slug, Request $request){
        try {
            if(auth()->check() && auth()->user()->role === 'admin'){
                // Define the base query for successful payment orders
                $ordersQuery = Order::whereIn('id', function ($query) {
                                    $query->selectRaw('MIN(id)')
                                        ->from('orders')
                                        ->where('payment_status', 'PAYMENT_SUCCESS')
                                        ->groupBy('order_id');
                                })->latest();

                // Define conditions based on the slug
                switch ($slug) {
                    case 'all-orders':
                        $orders = $ordersQuery->get();
                        break;

                    case 'processing-orders':
                        $orders = $ordersQuery->where(DB::raw('LOWER(delivery_status)'), 'processing')->get();
                        break;

                    case 'in-transit':
                        $orders = $ordersQuery->where(DB::raw('LOWER(delivery_status)'), 'In Transit')->get();
                        break;

                    case 'out-for-delivery-orders':
                        $orders = $ordersQuery->where(DB::raw('LOWER(delivery_status)'), 'Out For Delivery')->get();
                        break;

                    case 'delivered-orders':
                        $orders = $ordersQuery->where(DB::raw('LOWER(delivery_status)'), 'Delivered')->get();
                        break;

                    case 'canceled-orders':
                        $orders = $ordersQuery->where(DB::raw('LOWER(delivery_status)'), 'Order Canceled')->get();
                        break;

                    case 'payment-not-done-orders':
                        $orders = Order::whereIn('id', function ($query) {
                                    $query->selectRaw('MIN(id)')
                                        ->from('orders')
                                        ->where('payment_status', '!=', 'PAYMENT_SUCCESS')
                                        ->groupBy('order_id');
                                })->latest()->get();;
                        break;

                    default:
                        throw new \Exception('Invalid slug provided.');
                }

                return view('admin.order_status', [
                    'order' => $orders
                ]);
            } else {
                return redirect()->route('login');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching orders.');
        }
    }

    public function order_destroy($id)
    {
        try {
            $order=Order::find($id);
            if ($order) {
                $orders= Order::where('order_id',$order->order_id)->get();
                foreach($orders as $order){
                    $order->delivery_status = 'Order Canceled';
                    $order->save();
                }
                return redirect()->back()->with('message', 'Order status updated successfully');
            } else {
                return redirect()->back()->with('error', 'Order not found.');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while deleting the order.');
        }
    }

    public function view_order($id){
        try {
            if(auth()->check() && auth()->user()->role === 'admin'){
                $order = Order::find($id);
                if ($order) {
                    return view('admin.view_order',['order'=>$order]);
                } else {
                    return redirect()->back()->with('error', 'Order not found.');
                }
            } else {
                return redirect()->route('login');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while viewing the order.');
        }
    }

    public function order_status_update($id)
    {
        try {
            $order = Order::find($id);
            if ($order) {
                return response()->json(['data' => $order]);
            } else {
                return response()->json(['error' => 'Order not found'], 404);
            }
        } catch (Exception $e) {
            return response()->json(['error' => 'An error occurred while updating the order status'], 500);
        }
    }

    public function order_status_info($id, Request $request)
    {
        try {
            // Find the order by its id
            $order = Order::find($request->id);
            
            if ($order) {
                // Get all orders with the same order_id
                $orders = Order::where('order_id', $order->order_id)->get();
                
                // Update the delivery status for each order
                foreach ($orders as $singleOrder) {
                    $singleOrder->delivery_status = $request->order_status;
                    $singleOrder->courier = $request->courier;
                    $singleOrder->tracking_id = $request->tracking_id;
                    $singleOrder->save();
                }
                
                return redirect()->back()->with('message', 'Order status updated successfully.');
            } else {
                return redirect()->back()->with('error', 'Order not found.');
            }
        } catch (\Exception $e) {
            // Optionally log the error for debugging
            \Log::error('Order status update failed: ' . $e->getMessage());
            
            return redirect()->back()->with('error', 'An error occurred while updating the order status.');
        }
    }

    public function deleteImage(Request $request)
    {
        try {
            $imageName = $request->image;
            $path = base_path('public/category/product/' . $imageName);
            if (file_exists($path)) {
                unlink($path);
            }

            $product = Product::where('image', 'LIKE', '%"'.$imageName.'"%')->first();
            if ($product) {
                $images = json_decode($product->image, true);
                $updatedImages = array_values(array_diff($images, [$imageName]));
                $product->image = json_encode($updatedImages);
                $product->save();
            }

            return response()->json(['message' => 'Image deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'An error occurred while deleting the image'], 500);
        }
    }

    public function add_brand(){
        try {
            if(auth()->check() && auth()->user()->role === 'admin'){
                $category = Category::all();
                $subcategory = Subcategory::select('subcategories.id','subcategories.name', 'categories.name as category_id')
                            ->leftJoin('categories', 'subcategories.category_id', '=', 'categories.id')
                            ->latest('subcategories.created_at')->get();
                return view('admin.add_brand',['category'=>$category,'subcategory'=>$subcategory]);
            } else {
                return redirect()->route('login');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while accessing the add brand page.');
        }
    }

    public function store_brand(Request $request){
        try {
            $subcategory = new Subcategory;
            $subcategory->name = $request->name;
            $subcategory->slug = $request->slug;
            $subcategory->category_id = $request->category_id;
            $subcategory->save();
            return redirect()->route('add_brand')->with('message', 'Brand was added successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding the brand.');
        }
    }

    public function delete_subcategory($id){
        try {
            $subcategory = Subcategory::find($id);
            if ($subcategory) {
                $subcategory->delete();
                return redirect()->back()->with('message', 'Subcategory deleted successfully');
            } else {
                return redirect()->back()->with('error', 'Subcategory not found.');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while deleting the subcategory.');
        }
    }

    public function zoom($slug, $selectedImage)
    {
        try {
            $product = Product::where('slug', $slug)->first();
            if ($product) {
                $originalImageName = base64_decode($selectedImage);
                return view('layouts.zoom', compact('product', 'originalImageName'));
            } else {
                return redirect()->back()->with('error', 'Product not found.');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while zooming the product image.');
        }
    }

    public function downloadExcel()
    {
        try {
            $data = Order::orderBy('delivery_status', 'desc')
                ->orderBy('id', 'desc')
                ->get();
            $fileName = 'exported_data.csv';
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"$fileName\"",
            ];
            $response = new \Illuminate\Http\Response();
            $response->withHeaders($headers);

            $csvContent = "\xEF\xBB\xBF"; 
            $csvContent .= "Date,Name,Email,Phone,Address,City,State,Pincode,Product Name,Material,Brand,Colour,Quantity,Price,Payment Status,Delivery Status\r\n";
            foreach ($data as $row) {
                $csvContent .=
                    '"' . $row->created_at->format('d m y - g:i A') . '",' .
                    '"' . $row->name . '",' .
                    '"' . $row->email . '",' .
                    '"' . $row->phone . '",' .
                    '"' . $row->billing_address . '",' .
                    '"' . $row->city_name . '",' .
                    '"' . $row->state . '",' .
                    '"' . $row->pincode . '",' .
                    '"' . $row->product_title . '",' .
                    '"' . $row->material . '",' .
                    '"' . $row->brand . '",' .
                    '"' . $row->colour . '",' .
                    $row->quantity . ',' .  
                    '"' . $row->price . '",' .
                    '"' . $row->payment_status . '",' .
                    '"' . $row->delivery_status . "\"\r\n";
            }
            $response->setContent($csvContent);
            return $response;
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while downloading the Excel file.');
        }
    }

    public function downloadExcelProduct(){
        try {
            $data = Product::all();

            $fileName = 'exported_product.csv';
            $baseUrl = 'https://magizhchi.co.in/public';
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"$fileName\"",
            ];
        
            $handle = fopen('php://temp', 'w');
            fputcsv($handle, ["Product Name", "Description", "Total Price", "Discount", "Sales Price", "Stock Status", "Quantity", "Product Image", "Material", "Brand", "Colour", "More Info"]);
        
            foreach ($data as $row) {
                $imageUrls = array_map(function ($image) use ($baseUrl) {
                    return $baseUrl . '/' . $image;
                }, json_decode($row->image));
        
                fputcsv($handle, [
                    $row->name,
                    $row->description,
                    $row->full_price,
                    $row->discount,
                    $row->regular_price,
                    $row->stock_status,
                    $row->quantity,
                    implode(',', $imageUrls),
                    $row->material,
                    $row->brand,
                    $row->colour,
                    $row->field , $row->field1 , $row->field2 , $row->field3 , $row->field4 , $row->field5,
                ]);
            }
        
            fseek($handle, 0);
            $csvContent = stream_get_contents($handle);
            fclose($handle);
        
            $response = new \Illuminate\Http\Response($csvContent, 200, $headers);
        
            return $response;
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while downloading the Excel file.');
        }
    }    

    public function order_info_remove(Request $request)
    {
        try {
            $selectedIds = explode(',', $request->input('selectedIds'));

            if (empty($selectedIds[0])) {
                return redirect()->back()->with('error', 'Select Your Removal Data');
            } else {
                Order::whereIn('id', $selectedIds)->delete();
                return redirect()->back()->with('message', 'Data Deleted Successfully...');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while removing the order info.');
        }
    }

    public function view_subcategory(Request $request){
        try {
            $subcategory = AnotherSubCategory::select('another_sub_categories.id','another_sub_categories.name', 'categories.name as category_id', 'subcategories.name as subcategory_id')
                ->leftJoin('categories', 'another_sub_categories.category_id', '=', 'categories.id')
                ->leftJoin('subcategories', 'another_sub_categories.subcategory_id', '=', 'subcategories.id')
                ->latest('another_sub_categories.created_at')->get();
            $category = Category::latest()->get();
            return view('admin.view_subcategory',compact('subcategory','category'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while viewing subcategories.');
        }
    }

    public function store_subcategory(Request $request){
        try {
            $subcategory = new AnotherSubCategory;
            $subcategory->name = $request->name;
            $subcategory->slug = $request->slug;
            $subcategory->category_id = $request->category_id;
            $subcategory->subcategory_id = $request->subcategory_id;
            $subcategory->save();
            return redirect()->back()->with('message', 'Subcategory Info Added Successfully...');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding the subcategory.');
        }
    }

    public function delete_another_subcategory($id){
        try {
            $subcategory = AnotherSubCategory::find($id);
            if ($subcategory) {
                $subcategory->delete();
                return redirect()->back()->with('message', 'SubCategory Data Deleted Successfully');
            } else {
                return redirect()->back()->with('error', 'Subcategory not found.');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while deleting the subcategory.');
        }
    }
}