<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ToyyibpayService
{
    public static function isDummy(): bool
    {
        return (bool) config('toyyibpay.dummy');
    }

    /**
     * Create a bill and return its bill code.
     * In dummy mode, the bill is only kept in cache for the dummy payment screen.
     */
    public static function createBill(array $option): string
    {
        if (self::isDummy()) {
            $billCode = 'DUMMY' . strtoupper(Str::random(10));

            Cache::put(self::cacheKey($billCode), [
                'user_id'                 => auth()->id(),
                'billName'                => $option['billName'] ?? '',
                'billDescription'         => $option['billDescription'] ?? '',
                'billAmount'              => $option['billAmount'] ?? 0, // in cents
                'billReturnUrl'           => $option['billReturnUrl'] ?? route('home'),
                'billCallbackUrl'         => $option['billCallbackUrl'] ?? null,
                'billExternalReferenceNo' => $option['billExternalReferenceNo'] ?? '',
                'billTo'                  => $option['billTo'] ?? '',
                'billEmail'               => $option['billEmail'] ?? '',
                'billPhone'               => $option['billPhone'] ?? '',
            ], now()->addHours(2));

            return $billCode;
        }

        $response = Http::asForm()->post(rtrim(config('toyyibpay.url'), '/') . '/index.php/api/createBill', $option);

        return $response[0]['BillCode'];
    }

    public static function paymentUrl(string $billCode): string
    {
        if (self::isDummy()) {
            return route('toyyibpay-dummy', $billCode);
        }

        return rtrim(config('toyyibpay.url'), '/') . '/' . $billCode;
    }

    public static function getDummyBill(string $billCode): ?array
    {
        return Cache::get(self::cacheKey($billCode));
    }

    public static function forgetDummyBill(string $billCode): void
    {
        Cache::forget(self::cacheKey($billCode));
    }

    private static function cacheKey(string $billCode): string
    {
        return 'toyyibpay_dummy_' . $billCode;
    }
}
