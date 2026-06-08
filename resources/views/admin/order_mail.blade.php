<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .sec {
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }

        .sec1 {
            margin: 0 100px;
        }
        p {
            color: #535353;
        }

        .heading1 {
            /* background-color: #800000; */
            padding: 15px;
            text-align: center;
            font-size: 30px;
            color: #3f352d;
            letter-spacing: 1px;
            margin: 0 0 40px 0;
        }

        .table-main table, th, td {
            border: 1px solid #e1dfdf;
            border-collapse: collapse;
            padding: 20px;
            text-align: left;
        }

        .table-main, .table-main1 {
            margin: 50px 0;
        }

        .table-no-border table, th {
            border: none;
            border-collapse: collapse;
            padding: 20px;
            text-align: left;
        }

        .tead-head {
            color: #3f352d;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .logo-section {
            text-align: center;
            padding: 10px;
        }
        .logo-section img {
            width: 120px;
            height: auto;
            margin-bottom: 10px;
        }

        /* Media Query */
        @media only screen and (max-width: 600px) {
            .sec1 {
                margin: 0 20px;
            }

            table, th, td {
                padding: 10px;
                font-size: 14px;
            }

            .table-main {
                margin: 20px 0;
            }

            .heading1 {
                font-size: 24px;
                padding: 10px;
            }

            .tead-head {
                font-size: 14px;
                margin-top: 30px;
            }
        }
    </style>
</head>
<body>
    <?php
        $order = App\Models\Order::where('order_id', $contact_data)->first();
    ?>

    <div class="sec">
        <div class="logo-section">
            <img src="https://magizhchi.co.in/public/images/magizhchi.png" alt="Logo">
        </div>
        <div class="heading1">
            <p>Thank you for your Order</p>
        </div>

        <div class="sec1">
            <div class="main-con1">
                <p>Hi {{ $order->name }},</p>

                <p>Thank you for shopping with us! Below are the details of your recent order.</p>

                <h3 class="tead-head">[Order #{{ $order->order_id }}] ({{ $order->created_at->format('d M Y') }})</h3>
            </div>

            <?php
                $orders_info = App\Models\Order::where('order_id', $order->order_id)->get();
                $totalQuantity = $orders_info->sum('quantity');
            ?>

            <div class="table-main">
                <table style="width:100%">
                    <tr>
          
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Size</th>
                        <th>Quantity</th>
                        <th>Price</th>
                    </tr>
                    <?php $subtotal = 0; ?>
                    @foreach($orders_info as $order )
                    <tr>
                  
                        <td>{{ $order->product_title }}</td>
                        <td>{{ $order->sku }}</td>
                        <td>{{ $order->size }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>₹{{ $order->price }}</td>
                        <?php $subtotal += $order->price; ?>
                    </tr>
                    @endforeach
                    <tr>
                        <th colspan="4">Subtotal:</th>
                        <td>₹{{ number_format($subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <th colspan="4">Shipping:</th>
                        <td>
                            ₹{{ number_format($order->shipping_cost, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <th colspan="4">Total:</th>
                        <td>₹{{ number_format($order->total_cost, 2) }}</td>
                    </tr>
                </table>
            </div>

            <div class="table-main1 table-no-border">
                <table style="width:100%">
                    <tr>
                        <th class="tead-head">Billing Address</th>
                        <th class="tead-head">Shipping Address</th>
                    </tr>
                    <tr>
                        <td>{{ $order->billing_address }}, {{ $order->city_name }}, {{ $order->state }}, {{ $order->pincode }} <br> Phone No : {{ $order->phone }}</td>
                        <td>{{ $order->billing_address }}, {{ $order->city_name }}, {{ $order->state }}, {{ $order->pincode }} <br> Phone No : {{ $order->phone }}</td>
                    </tr>
                </table>
            </div>

            <p>If you have any questions, please feel free to contact us at <a href="mailto:magizhchi.swdata@gmail.com">magizhchi.swdata@gmail.com</a>.</p>
        </div>
    </div>
</body>
</html>
