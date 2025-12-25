<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Services\Checkout\CheckoutService;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Models\Order;

class PaypalController extends Controller
{
    static $return_url = "/success-transaction";
    static $cancel_url = "/cancel-transaction";
    protected $checkoutService;

    public function __construct(CheckoutService $checkoutService){
        $this->checkoutService = $checkoutService;
    }

    /**
     * Convert VND to USD
     * @param float $vndAmount
     * @return float
     */
    private function convertVNDtoUSD($vndAmount)
    {
        // Lấy tỷ giá từ API
        $exchangeRate = $this->getExchangeRate();
        
        // Chuyển đổi và làm tròn đến 2 chữ số thập phân
        $usdAmount = round($vndAmount / $exchangeRate, 2);
        
        // Đảm bảo số tiền tối thiểu là 0.01 USD
        return max($usdAmount, 0.01);
    }

    /**
     * Get exchange rate from API
     * @return float
     */
    private function getExchangeRate()
    {
        try {
            // Sử dụng API tỷ giá miễn phí
            $url = 'https://api.exchangerate-api.com/v4/latest/USD';
            
            $response = file_get_contents($url);
            $data = json_decode($response, true);
            
            if ($data && isset($data['rates']['VND'])) {
                // Cache tỷ giá trong 1 giờ để tránh gọi API quá nhiều
                \Cache::put('usd_vnd_rate', $data['rates']['VND'], 3600);
                return $data['rates']['VND'];
            }
        } catch (\Exception $e) {
            // Log lỗi nếu có
            \Log::error('Exchange rate API error: ' . $e->getMessage());
        }
        
        // Fallback: sử dụng tỷ giá cache hoặc tỷ giá cố định
        $cachedRate = \Cache::get('usd_vnd_rate');
        if ($cachedRate) {
            return $cachedRate;
        }
        
        // Tỷ giá cố định dự phòng
        return 25000;
    }

    /**
     * process transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function processTransaction(Request $request)
    {
        $order = session()->get('order');

        // Chuyển đổi tiền từ VND sang USD
        $usdAmount = $this->convertVNDtoUSD($order->total_price);

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();
        
        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => env('APP_URL') . self::$return_url . '/' . $order->id,
                "cancel_url" => env('APP_URL') . self::$cancel_url . '/' . $order->id,
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => number_format($usdAmount, 2, '.', ''),
                    ]
                ]
            ]
        ]);
        if (isset($response['id']) && $response['id'] != null) {

            // redirect to approve href
            foreach ($response['links'] as $links) {    
                if ($links['rel'] == 'approve') {
                    return redirect()->away($links['href']);
                }
            }

            return redirect()
                ->to('/checkout')
                ->with('error', 'Đã xảy ra lỗi.');

        } else {
            Order::find($order->id)->delete();
            return redirect()
                ->to('/checkout')
                ->with('error', $response['message'] ?? 'Đã xảy ra lỗi. Vui lòng thử lại!');
        }
    }

    /**
     * success transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function successTransaction(Request $request, $order_id)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        $response = $provider->capturePaymentOrder($request['token']);

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            //Add order detail
            $this->checkoutService->addOrderDetail($order_id);
            //Send mail
            $this->checkoutService->sendMail(Order::find($order_id));

            return redirect('/checkout/noti')->with('notification', 'Đơn hàng đã được thanh toán thành công. Vui lòng kiểm tra email của bạn!' );;
        } else {
            Order::find($order_id)->delete();
            return redirect('checkout')->with('error', 'Đã xảy ra lỗi. Vui lòng thử lại!');
        }
    }

    /**
     * cancel transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function cancelTransaction(Request $request, $order_id)
    {
        Order::find($order_id)->delete();
        return redirect('checkout')->with('error', 'Bạn đã hủy giao dịch.');
            
    }
}
