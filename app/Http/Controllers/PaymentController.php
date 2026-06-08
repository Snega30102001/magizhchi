<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Ixudra\Curl\Facades\Curl;
use App\Models\Order;
use App\Models\Product;
use App\Models\Cart;
use App\Models\User;
use App\Models\Address;
use Illuminate\Support\Facades\Mail;
use App\Mail\MailService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Gloudemans\Shoppingcart\Facades\Cart as ShoppingCart;
use Auth;
use Session;
use App\Services\MetaCapiService;

class PaymentController extends Controller
{
    public function phonepe(Request $request)
    {
        try {
            $rules = [
                'order_id' => ['required', 'string', 'max:255', 'unique:orders'],
            ];

            $totalAmount = (float) number_format(floatval(str_replace(',', '', $request->amount)), 2, '.', '');

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                Log::warning('PhonePe init validation failed', [
                    'errors' => $validator->errors()->toArray(),
                    'payload_keys' => array_keys($request->all()),
                ]);
                return redirect()->back()->with('error', 'There was a problem processing your order. Please try again.');
            }

            // Get cart items
            $cartItems = Auth::check()
                ? Product::leftJoin('carts', 'carts.products_id', '=', 'products.id')
                    ->select('products.*', 'carts.user_id', 'carts.price', 'carts.products_id', 'carts.size', 'carts.qty')
                    ->where('carts.user_id', Auth::user()->id)
                    ->latest()
                    ->get()
                : ShoppingCart::instance('cart')->content();

            // Get address
            $activeAddress = Auth::check()
                ? Address::where('user_id', Auth::user()->id)->where('is_updated', '1')->first()
                : null;

            if (!$activeAddress && Auth::check()) {
                Log::warning('PhonePe init blocked: missing address', ['user_id' => Auth::id()]);
                return redirect()->back()->with('error', 'Order cannot be placed without adding an address');
            }

            Log::info('PhonePe init started', [
                'order_id' => $request->order_id,
                'amount' => $totalAmount,
                'user_id' => Auth::check() ? Auth::id() : null,
                'cart_count' => is_countable($cartItems) ? count($cartItems) : null,
            ]);

            // Save orders
            foreach ($cartItems as $item) {
                $order = new Order;
                $order->shipping_cost = $request->shipping_cost;
                $order->user_id = Auth::check() ? Auth::user()->id : null;
                $order->name = Auth::check() ? $activeAddress->name : $request->name;
                $order->billing_address = Auth::check() ? $activeAddress->address : $request->address;
                $order->email = Auth::check() ? Auth::user()->email : $request->email;
                $order->phone = (Auth::check() ? $activeAddress->phoneno : $request->phoneno) . '-' . (Auth::check() ? $activeAddress->alt_phoneno : $request->alt_phoneno);
                $order->pincode = Auth::check() ? $activeAddress->pincode : $request->pincode;
                $order->state = Auth::check() ? $activeAddress->state : $request->state;
                $order->city_name = (Auth::check() ? $activeAddress->town : $request->town) . '-' . (Auth::check() ? $activeAddress->city : $request->city);
                $order->order_id = $request->order_id;

                 // IMAGE STORAGE FIX (store JSON array like old controller)
                // Resolve product image from multiple possible cart structures
$productImage = data_get($item,'model.image')
            ?? data_get($item,'options.image')
            ?? data_get($item,'image')
            ?? null;

// fallback: fetch from product table if cart item has no image
if(!$productImage){

    $productId = data_get($item,'products_id')
            ?? data_get($item,'model.id')
            ?? data_get($item,'id')
            ?? null;

    if($productId){

        $product = Product::select('id','image')->find($productId);

        if($product && $product->image){
            $productImage = $product->image;
        }

    }
}

// ensure DB always gets an image value
if($productImage){

    if(is_string($productImage) && str_starts_with(trim($productImage),'[')){

        $order->image = $productImage;

    }else{

        $order->image = json_encode([$productImage]);

    }

}else{

    // absolute fallback (never allow null image)
    $order->image = json_encode(["no-image.png"]);

    Log::warning('Order image fallback used',[
        'order_id'=>$request->order_id,
        'product'=>data_get($item,'name') ?? data_get($item,'model.name')
    ]);
}
                // SAFE ACCESS (prevents fatal errors)
                $order->product_title = data_get($item, 'model.name') ?? data_get($item, 'name');
                $order->size          = data_get($item, 'options.size') ?? data_get($item, 'size');
                $order->price         = data_get($item, 'price');
                $order->quantity      = data_get($item, 'qty');
                $order->colour        = data_get($item, 'model.colour') ?? data_get($item, 'colour');
                $order->brand         = data_get($item, 'model.brand') ?? data_get($item, 'brand');
                $order->material      = data_get($item, 'model.material') ?? data_get($item, 'material');
                $order->sku           = data_get($item, 'model.sku') ?? data_get($item, 'sku');

                $order->total_cost = $totalAmount;
                $order->payment_status = 'processing';
                $order->delivery_status = 'processing';

                if ((float) $order->price == 0) {
                    Log::error('PhonePe init failed: zero price item', [
                        'order_id' => $request->order_id,
                        'product_title' => $order->product_title,
                        'sku' => $order->sku,
                    ]);
                    return redirect()->back()->with('error', 'There was a problem processing your order. Please try again.');
                }

                $order->save();
            }

            // Prepare data for PhonePe
            $data = array(
                'merchantId' => 'M22WL203QTYKB',
                'merchantTransactionId' => uniqid(),
                'merchantUserId' => uniqid(),
                'amount' => $totalAmount * 100,
                'redirectUrl' => route('response'),
                'redirectMode' => 'POST',
                'callbackUrl' => route('response'),
                'mobileNumber' => '8903915857',
                'paymentInstrument' => array('type' => 'PAY_PAGE'),
            );

            // Update order with transaction ID
            $rowsUpdated = Order::where('order_id', $request->order_id)
                ->update(['transaction_id' => $data['merchantTransactionId']]);

            // store for fallback
            Session::put('phonepe_merchant_txn_id', $data['merchantTransactionId']);
            Session::put('phonepe_order_id', $request->order_id);

            Log::info('PhonePe transaction_id stored', [
                'order_id' => $request->order_id,
                'merchantTransactionId' => $data['merchantTransactionId'],
                'rows_updated' => $rowsUpdated
            ]);

            // Generate signature
            $encode = base64_encode(json_encode($data));
            $saltKey = '933ef893-4167-4edc-8b2a-3ae8cc47d591';
            $saltIndex = 1;

            $string = $encode . '/pg/v1/pay' . $saltKey;
            $sha256 = hash('sha256', $string);
            $finalXHeader = $sha256 . '###' . $saltIndex;

            $response = Curl::to('https://api.phonepe.com/apis/hermes/pg/v1/pay')
                ->withHeader('Content-Type:application/json')
                ->withHeader('X-VERIFY:' . $finalXHeader)
                ->withData(json_encode(['request' => $encode]))
                ->post();

            $rData = json_decode($response);

            // Log summary (avoid storing sensitive UPI/UTR in logs)
            Log::info('PhonePe PAY response summary', [
                'merchantTransactionId' => $data['merchantTransactionId'],
                'code' => data_get($rData, 'code'),
                'success' => data_get($rData, 'success'),
            ]);

            // Save cart content in session
            Session::put('cart_content', ShoppingCart::instance('cart')->content());

            $redirectUrl = data_get($rData, 'data.instrumentResponse.redirectInfo.url');
            if (!$redirectUrl) {
                Log::error('PhonePe PAY missing redirect url', ['code' => data_get($rData, 'code')]);
                return redirect()->back()->with('error', 'Unable to initiate payment. Please try again.');
            }

            return redirect()->to($redirectUrl);
        } catch (\Exception $e) {
            Log::error('Payment processing failed: ' . $e->getMessage(), [
                'trace' => mb_substr($e->getTraceAsString(), 0, 2000),
            ]);
            return redirect()->back()->with('error', 'An error occurred while processing your request.');
        }
    }

    public function response(Request $request)
    {
        Log::info('PhonePe redirect/callback payload', [
            'method' => $request->method(),
            'ip' => $request->ip(),
            'keys' => array_keys($request->all()),
            'raw' => [
                'merchantId' => $request->input('merchantId'),
                'merchantOrderId' => $request->input('merchantOrderId'),
                'merchantTransactionId' => $request->input('merchantTransactionId'),
                'transactionId' => $request->input('transactionId'),
                'code' => $request->input('code'),
                'has_response' => $request->filled('response'),
            ],
        ]);

        // Decode base64 "response"
        $decoded = null;
        if ($request->filled('response')) {
            $decodedJson = base64_decode((string)$request->input('response'), true);
            if ($decodedJson !== false) {
                $decoded = json_decode($decodedJson, true);
                Log::info('PhonePe decoded response summary', [
                    'decoded_code' => $decoded['code'] ?? null,
                    'merchantId' => data_get($decoded, 'data.merchantId'),
                    'merchantTransactionId' => data_get($decoded, 'data.merchantTransactionId'),
                    'transactionId' => data_get($decoded, 'data.transactionId'),
                ]);
            } else {
                Log::warning('PhonePe response base64 decode failed');
            }
        }

        $merchantId = data_get($decoded, 'data.merchantId')
            ?? $request->input('merchantId')
            ?? 'M22WL203QTYKB';

        $merchantTransactionId = data_get($decoded, 'data.merchantTransactionId')
            ?? $request->input('merchantTransactionId')
            ?? $request->input('merchantOrderId')
            ?? $request->input('transactionId')
            ?? Session::get('phonepe_merchant_txn_id');

        $incomingCode = data_get($decoded, 'code') ?? $request->input('code');

        if (!$merchantTransactionId) {
            Log::error('PhonePe callback missing transaction id (after decode)');
            return redirect('/')->with('error', 'Payment callback missing transaction id.');
        }

        $orders = Order::where('transaction_id', $merchantTransactionId)->get();

        if ($orders->isEmpty()) {
            $possibleOrderId = $request->input('merchantOrderId') ?? Session::get('phonepe_order_id');
            if ($possibleOrderId) {
                $orders = Order::where('order_id', $possibleOrderId)->get();
                Log::warning('PhonePe lookup fallback by order_id', [
                    'possibleOrderId' => $possibleOrderId,
                    'found_rows' => $orders->count(),
                ]);
            }
        }

        if ($orders->isEmpty()) {
            Log::error('Order not found for PhonePe response', [
                'merchantTransactionId' => $merchantTransactionId,
                'merchantId' => $merchantId,
                'incomingCode' => $incomingCode,
            ]);
            return redirect('/')->with('error', 'Order not found.');
        }

        // Idempotency
        if ($orders->first()->payment_status === 'PAYMENT_SUCCESS') {
            Log::info('PhonePe callback repeated - already success', [
                'merchantTransactionId' => $merchantTransactionId
            ]);
            return redirect('success_message')
            ->with('message', 'Your order has been take successfully.')
            ->with('order_total',  $orders->first()->total_cost);
        }

        // Update from incoming code first
        if ($incomingCode) {
            foreach ($orders as $o) {
                $o->payment_status = $incomingCode;
                $o->save();
            }
        }

        $order_mail_info = $orders->first();

        // Status API
        $saltKey = '933ef893-4167-4edc-8b2a-3ae8cc47d591';
        $saltIndex = 1;

        $path = '/pg/v1/status/' . $merchantId . '/' . $merchantTransactionId;
        $finalXHeader = hash('sha256', $path . $saltKey) . '###' . $saltIndex;

        $statusRaw = Curl::to('https://api.phonepe.com/apis/hermes' . $path)
            ->withHeader('Content-Type:application/json')
            ->withHeader('accept:application/json')
            ->withHeader('X-VERIFY:' . $finalXHeader)
            ->withHeader('X-MERCHANT-ID:' . $merchantId)
            ->get();

        $status = json_decode((string)$statusRaw, true);

        Log::info('PhonePe STATUS response summary', [
            'merchantTransactionId' => $merchantTransactionId,
            'code' => $status['code'] ?? null,
            'state' => data_get($status, 'data.state'),
        ]);

        $finalCode = $status['code'] ?? $incomingCode ?? 'processing';
        $state = data_get($status, 'data.state');
        $isSuccess = ($finalCode === 'PAYMENT_SUCCESS') || in_array($state, ['COMPLETED', 'SUCCESS'], true);

        foreach ($orders as $o) {
            $o->payment_status = $finalCode;
            $o->save();
        }
        
        

        if ($isSuccess) {
            if ($orders->first()->delivery_status === 'completed') {
                  return redirect('success_message');
                    }

            foreach ($orders as $o) {
                     $o->delivery_status = 'completed';
                    $o->save();
                    }
                    
               // META CAPI PURCHASE EVENT
            try {

                     $order = $orders->first();

                    MetaCapiService::purchase(  
                    $order->id,
                    $order->total_cost,
                    $order->email,
                    trim(explode('-', $order->phone)[0])
                     );

                 } catch (\Exception $e) {

                   Log::error('Meta CAPI Purchase failed: '.$e->getMessage());

                }
            
            
            try {
                $user = User::where('email', $order_mail_info->email)->first();

                if ($user) {
                    if (empty($user->name)) {
                        $user->update(['name' => $order_mail_info->name]);
                    }
                    Auth::login($user);
                } else {
                    $user = User::create(['email' => $order_mail_info->email, 'name' => $order_mail_info->name]);
                    Auth::login($user);
                }
            } catch (\Exception $e) {
                Log::error('User login/create failed after payment success: ' . $e->getMessage());
            }

            $contact_data = $order_mail_info->order_id;

            try {
                Mail::to($order_mail_info->email)->send(new MailService($contact_data));
            } catch (\Exception $e) {
                Log::error('Customer email failed: ' . $e->getMessage());
            }

            $adminEmail = env('MAIL_ADMIN_TO', 'support@magizhchi.co.in');
            try {
                Mail::to($adminEmail)->send(new MailService($contact_data));
            } catch (\Exception $e) {
                Log::error('Admin email failed: ' . $e->getMessage());
            }

            try {
                $cartItems = Session::has('cart_content')
                    ? Session::get('cart_content', [])
                    : (Auth::check() ? Cart::where('user_id', Auth::user()->id)->get() : []);

                foreach ($cartItems as $item) {
                    $productId = data_get($item, 'products_id')
                        ?? data_get($item, 'id')
                        ?? data_get($item, 'model.id');

                    $sizeValue = data_get($item, 'size') ?? data_get($item, 'options.size');
                    $qtyValue  = (int)(data_get($item, 'qty') ?? 0);

                    if (!$productId || !$sizeValue || $qtyValue <= 0) {
                        continue;
                    }

                    $product = Product::where('id', $productId)->first();
                    if (!$product || !$product->sizes) {
                        continue;
                    }

                    $selectedSize = $product->sizes->firstWhere('sizes', $sizeValue);

                    if ($selectedSize) {
                        $availableQuantity = $selectedSize->quantity - $qtyValue;

                        if ($availableQuantity >= 0) {
                            $selectedSize->update(['quantity' => $availableQuantity]);
                        } else {
                            Log::warning('Not enough stock for product ID: ' . $productId);
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error('Stock update failed after payment success: ' . $e->getMessage());
            }

            ShoppingCart::instance('cart')->destroy();
            Session::forget('cart_content');
            Session::forget('phonepe_merchant_txn_id');
            Session::forget('phonepe_order_id');

            return redirect('success_message')
            ->with('message', 'Your order has been take successfully.')
            ->with('order_total',  $orders->first()->total_cost);
        }

        try {
            $contact_data = $order_mail_info->order_id;
            $adminEmail = env('MAIL_ADMIN_TO', 'support@magizhchi.co.in');
            Mail::to($adminEmail)->send(new MailService($contact_data));
        } catch (\Exception $e) {
            Log::warning('Failure mail send failed: ' . $e->getMessage());
        }

        return redirect('/')->with('error', 'Payment failed or has been cancelled.');
    }

    public function success_message()
    {
        return view('layouts.success_message');
    }
}
