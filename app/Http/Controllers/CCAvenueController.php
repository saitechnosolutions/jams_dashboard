<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\CcAvenueHelper;

class CcAvenueController extends Controller
{
    public function pay(Request $request)
    {
        $data = [
            'merchant_id' => env('CCA_MERCHANT_ID'),
            'order_id' => rand(100000,999999),
            'currency' => 'INR',
            'amount' => 20,
            'redirect_url' => env('CCA_REDIRECT_URL'),
            'cancel_url' => env('CCA_CANCEL_URL'),
            'language' => 'EN',
            'billing_name' => 'Charli',
            'billing_email' => 'test@test.com',
            'billing_tel' => '9876543210',
        ];

        $merchantData = '';
        foreach ($data as $key => $value) {
            $merchantData .= $key . '=' . $value . '&';
        }

        $encryptedData = CcAvenueHelper::encrypt(
            $merchantData,
            env('CCA_WORKING_KEY')
        );

        return view('pages.payments.redirect', [
            'encRequest' => $encryptedData,
            'access_code' => env('CCA_ACCESS_CODE'),
            'ccav_url' => env('CCA_URL')
        ]);
    }

    public function response(Request $request)
    {
        $encResponse = $request->input('encResp');

        $response = CcAvenueHelper::decrypt(
            $encResponse,
            env('CCA_WORKING_KEY')
        );

        parse_str($response, $result);

        return response()->json($result);
    }
}