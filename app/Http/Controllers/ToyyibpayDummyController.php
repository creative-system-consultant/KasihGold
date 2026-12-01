<?php

namespace App\Http\Controllers;

use App\Services\ToyyibpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Stand-in for the ToyyibPay hosted payment page, used while the
 * ToyyibPay sandbox is unavailable (TOYYIBPAY_DUMMY=true).
 */
class ToyyibpayDummyController extends Controller
{
    public function show(string $billCode)
    {
        $bill = $this->findBill($billCode);

        return view('pages.payment.toyyibpay-dummy', [
            'billCode' => $billCode,
            'bill'     => $bill,
        ]);
    }

    public function pay(Request $request, string $billCode)
    {
        $bill = $this->findBill($billCode);

        $request->validate(['outcome' => 'required|in:success,fail']);

        // ToyyibPay status: 1 = success, 2 = pending, 3 = fail
        $status = $request->input('outcome') === 'success' ? 1 : 3;

        $params = [
            'status'    => $status,
            'status_id' => $status,
            'billcode'  => $billCode,
            'order_id'  => $bill['billExternalReferenceNo'],
            'refno'     => 'DUMMY-' . strtoupper(Str::random(8)),
        ];

        // Simulate ToyyibPay's server-to-server callback by running the
        // controller action registered for the bill's callback URL.
        if (!empty($bill['billCallbackUrl'])) {
            $route = app('router')->getRoutes()->match(
                Request::create($bill['billCallbackUrl'], 'POST')
            );

            $request->merge($params);
            app()->call($route->getActionName());
        }

        ToyyibpayService::forgetDummyBill($billCode);

        // Then send the user to the return URL, as ToyyibPay does.
        $separator = Str::contains($bill['billReturnUrl'], '?') ? '&' : '?';

        return redirect($bill['billReturnUrl'] . $separator . http_build_query([
            'status_id' => $status,
            'billcode'  => $billCode,
            'order_id'  => $bill['billExternalReferenceNo'],
        ]));
    }

    private function findBill(string $billCode): array
    {
        abort_unless(ToyyibpayService::isDummy(), 404);

        $bill = ToyyibpayService::getDummyBill($billCode);

        abort_if(!$bill, 404, 'Bill not found or expired.');
        abort_if($bill['user_id'] != auth()->id(), 403);

        return $bill;
    }
}
