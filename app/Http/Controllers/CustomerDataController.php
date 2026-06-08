<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\View;

class CustomerDataController extends Controller
{
    public function handleRequest(Request $request)
    {
        $merchantData = '';
        $workingKey = 'AVWT83KF73CK62TWKC'; // Shared by CCAVENUES
        $accessCode = '2144CA8A31F48B23A6F52AD692DC2295'; // Shared by CCAVENUES

        foreach ($request->except('_token') as $key => $value) {
            $merchantData .= $key . '=' . urlencode($value) . '&';
        }

        $encryptedData = $this->encrypt($merchantData, $workingKey); // Method for encrypting the data.

        return redirect()->away('https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction')
            ->with('encryptedData', $encryptedData)
            ->with('accessCode', $accessCode);
    }

    public function handleResponse(Request $request)
    {
        $workingKey = 'AVWT83KF73CK62TWKC'; // Working Key should be provided here.
        $encryptedResponse = $request->input('encResp'); // This is the response sent by the CCAvenue Server
        $decryptedString = $this->decrypt($encryptedResponse, $workingKey); // Crypto Decryption used as per the specified working key.
        $orderStatus = "";
        $decryptValues = explode('&', $decryptedString);
        $dataSize = sizeof($decryptValues);

        for ($i = 0; $i < $dataSize; $i++) {
            $information = explode('=', $decryptValues[$i]);
            if ($i == 3) {
                $orderStatus = $information[1];
            }
        }

        if ($orderStatus === "Success") {
            $message = "Thank you for shopping with us. Your credit card has been charged and your transaction is successful. We will be shipping your order to you soon.";
        } else if ($orderStatus === "Aborted") {
            $message = "Thank you for shopping with us. We will keep you posted regarding the status of your order through e-mail";
        } else if ($orderStatus === "Failure") {
            $message = "Thank you for shopping with us. However, the transaction has been declined.";
        } else {
            $message = "Security Error. Illegal access detected";
        }

        $response = [];

        foreach ($decryptValues as $value) {
            $information = explode('=', $value);
            $response[$information[0]] = urldecode($information[1]);
        }

        return view('ccavResponseHandler', compact('message', 'response'));
    }

    private function encrypt($plainText, $key)
    {
        $key = $this->hexToBin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $openMode = openssl_encrypt($plainText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        $encryptedText = bin2hex($openMode);
        return $encryptedText;
    }

    private function decrypt($encryptedText, $key)
    {
        $key = $this->hexToBin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $encryptedText = $this->hexToBin($encryptedText);
        $decryptedText = openssl_decrypt($encryptedText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        return $decryptedText;
    }

    private function hexToBin($hexString)
    {
        $length = strlen($hexString);
        $binString = "";
        $count = 0;
        
        while ($count < $length) {
            $subString = substr($hexString, $count, 2);
            $packedString = pack("H*", $subString);
            
            if ($count == 0) {
                $binString = $packedString;
            } else {
                $binString .= $packedString;
            }
            
            $count += 2;
        }
        
        return $binString;
    }
}
