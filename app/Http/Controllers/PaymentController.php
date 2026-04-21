<?php

namespace App\Http\Controllers;

use App\Models\StudentPaymentHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    private function encrypt($plainText, $workingKey)
{
    $key = hextobin(md5($workingKey));

    $initVector = pack("C*",
        0x00, 0x01, 0x02, 0x03,
        0x04, 0x05, 0x06, 0x07,
        0x08, 0x09, 0x0a, 0x0b,
        0x0c, 0x0d, 0x0e, 0x0f
    );

    $encryptedText = openssl_encrypt(
        $plainText,
        'AES-128-CBC',
        $key,
        OPENSSL_RAW_DATA,
        $initVector
    );

    return bin2hex($encryptedText);
}

private function decrypt($encryptedText, $key)
{
    $secretKey = md5($key);

    $iv = pack("C*", 0x00,0x01,0x02,0x03,0x04,0x05,0x06,0x07,
        0x08,0x09,0x0a,0x0b,0x0c,0x0d,0x0e,0x0f);

    return openssl_decrypt(hex2bin($encryptedText), 'AES-128-CBC', $secretKey, OPENSSL_RAW_DATA, $iv);
}

     public function index($courseId)
    {
        return view('pages.payments.pay', compact('courseId'));
    }



public function cancel(Request $request)
{
    return redirect('/dashboard')->with('error', 'Payment Cancelled');
}

}
