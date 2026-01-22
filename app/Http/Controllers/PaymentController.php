<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Ecpay\Sdk\Factories\Factory;
use Ecpay\Sdk\Services\UrlService;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function pay($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Don't pay again if already paid
        if($order->status !== 'pending') {
            return redirect()->route('home')->with('error', '此訂單狀態無法進行付款');
        }

        try {
            $factory = new Factory([
                'hashKey' => config('ecpay.HashKey'),
                'hashIv' => config('ecpay.HashIV'),
            ]);

            $autoSubmitFormService = $factory->create('AutoSubmitFormWithCmvService');

            $input = [
                'MerchantID' => config('ecpay.MerchantID'),
                'MerchantTradeNo' => 'K123' . time() . $order->id, // Unique trade no
                'MerchantTradeDate' => date('Y/m/d H:i:s'),
                'PaymentType' => 'aio',
                'TotalAmount' => (int) $order->total_amount,
                'TradeDesc' => 'K123Shopping Order #' . $order->id,
                'ItemName' => 'Shopping Order ' . $order->id, // Simplified item name
                'ReturnURL' => config('ecpay.ReturnURL'),
                'ClientBackURL' => config('ecpay.ClientBackURL'),
                'OrderResultURL' => config('ecpay.OrderResultURL'),
                'ChoosePayment' => 'ALL',
                'EncryptType' => 1,
                'CustomField1' => (string) $order->id, // Store Order ID for callback
            ];

            $actionUrl = config('ecpay.ServiceURL');
            
            echo $autoSubmitFormService->generate($input, $actionUrl);

        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', '金流串接發生錯誤: ' . $e->getMessage());
        }
    }

    public function callback(Request $request)
    {
        // Handle server-to-server notification
        // Note: ECPay posts data to this URL
        
        try {
            $factory = new Factory([
                'hashKey' => config('ecpay.HashKey'),
                'hashIv' => config('ecpay.HashIV'),
            ]);
            
            $checkoutResponse = $factory->create('CheckOutFeedbackService');
            $data = $checkoutResponse->get($request->all());

            // Check if payment was successful (RtnCode == 1)
            if ($data['RtnCode'] == '1') {
                $orderId = $data['CustomField1'];
                $order = Order::find($orderId);
                
                if ($order && $order->status === 'pending') {
                    $order->update(['status' => 'paid']);
                    // Ideally log this transaction
                }
                return '1|OK';
            } else {
                return '0|Fail';
            }

        } catch (\Exception $e) {
            return '0|' . $e->getMessage();
        }
    }

    public function result(Request $request)
    {
        // Client redirect after payment
        // ECPay sends data here too if OrderResultURL is set
        // But usually we just show "Thank you" page
        
        // We can verify signature here too but for simple flow:
        if ($request->RtnCode == 1) {
             return redirect()->route('home')->with('success', '付款成功！感謝您的購買。');
        } else {
             return redirect()->route('home')->with('error', '付款失敗或取消。');
        }
    }
}
