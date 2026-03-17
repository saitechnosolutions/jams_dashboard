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
        return view('pages.payments.index', compact('courseId'));
    }

    public function pay(Request $request)
    {

        DB::beginTransaction();

        try {

            $orderId = 'ORD_' . time();

            // ✅ Save payment first
            $payment = StudentPaymentHistory::create([
                // 'order_id' => $orderId,
                // 'user_id' => Auth::id(),
                'student_application_id' => $request->course_id,
                'paid_amount' => $request->amount,
                // 'payment_status' => 'pending'
            ]);



            $data = [
                'merchant_id' => env('CCA_MERCHANT_ID'),
                'order_id' => $orderId,
                'currency' => 'INR',
                'amount' => $request->amount,
                'redirect_url' => route('ccavenue.success'),
                'cancel_url' => route('ccavenue.cancel'),
                'language' => 'EN',
            ];


            $merchant_data = '';
            foreach ($data as $key => $value) {
                $merchant_data .= $key . '=' . urlencode($value) . '&';
            }

            $encrypted_data = $this->encrypt($merchant_data, env('CCA_WORKING_KEY'));

            DB::commit();

            return view('pages.payments.redirect', [
                'encrypted_data' => $encrypted_data,
                'access_code' => env('CCA_ACCESS_CODE')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Payment initiation failed');
        }
}

public function success(Request $request)
{
    $response = $this->decrypt($request->encResp, env('CCA_WORKING_KEY'));

    parse_str($response, $output);

    $payment = StudentPaymentHistory::where('order_id', $output['order_id'])->first();

    if (!$payment) {
        return "Invalid Order";
    }

    // 🔐 Verify amount (IMPORTANT)
    if ($payment->amount != $output['amount']) {
        return "Amount mismatch!";
    }

    if ($output['order_status'] == "Success") {

        $payment->update([
            'transaction_id' => $output['tracking_id'],
            'payment_status' => 'success',
            'response' => json_encode($output)
        ]);

        // 🎯 Grant course access here
        // Example: enroll user

        return redirect('/dashboard')->with('success', 'Payment Successful');

    } else {

        $payment->update([
            'payment_status' => 'failed',
            'response' => json_encode($output)
        ]);

        return redirect('/payment/'.$payment->course_id)
            ->with('error', 'Payment Failed');
    }
}

public function cancel(Request $request)
{
    return redirect('/dashboard')->with('error', 'Payment Cancelled');
}

}
