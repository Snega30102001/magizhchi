<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MetaCapiService
{
    public static function purchase($orderId,$value,$email,$phone)
    {
        $pixelId = env('META_PIXEL_ID');
        $token = env('META_ACCESS_TOKEN');

        $url = "https://graph.facebook.com/v18.0/".$pixelId."/events?access_token=".$token;

        $payload = [
            "data"=>[
                [
                    "event_name"=>"Purchase",
                    "event_time"=>time(),
                    "event_id"=>"order_".$orderId,
                    "action_source"=>"website",
                    "event_source_url"=>url()->current(),

                   "user_data" => [

                        "em" => hash('sha256', strtolower(trim($email))),

                        "ph" => hash('sha256', preg_replace('/[^0-9]/','',$phone)),

                        "client_ip_address" => request()->ip(),

                        "client_user_agent" => request()->header('User-Agent'),

                        "fbc" => request()->cookie('_fbc'),

                        "fbp" => request()->cookie('_fbp')

                        ],

                    "custom_data" => [

                        "currency" => "INR",

                        "value" => $value,

                        "content_type" => "product",

                        "content_ids" => [$orderId]

                        ]
                ]
            ]
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json'
            ])->post($url,$payload);
        Log::info('Meta CAPI response', [
            'status'=>$response->status(),
            'body'=>$response->body()
            ]);
    }
}