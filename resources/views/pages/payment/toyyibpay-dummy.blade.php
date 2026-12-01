<!DOCTYPE html>
<html>
<head>
    <title>Payment (Demo)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-lg max-w-md w-full overflow-hidden">
            <div class="bg-yellow-100 border-b border-yellow-300 text-yellow-800 text-sm px-6 py-3 text-center">
                <strong>DEMO MODE</strong> &mdash; Simulated payment gateway. No real payment will be made.
            </div>

            <div class="p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-1 text-center">{{ $bill['billName'] }}</h2>
                <p class="text-gray-600 mb-6 text-center">{{ $bill['billDescription'] }}</p>

                <div class="text-center mb-6">
                    <span class="text-gray-500 text-sm">Amount to pay</span>
                    <div class="text-4xl font-bold text-gray-900">RM {{ number_format($bill['billAmount'] / 100, 2) }}</div>
                </div>

                <div class="bg-gray-50 rounded-lg p-4 mb-6 text-sm">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Bill Code:</span>
                        <span class="font-semibold">{{ $billCode }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Name:</span>
                        <span class="font-semibold">{{ $bill['billTo'] }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Email:</span>
                        <span class="font-semibold">{{ $bill['billEmail'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Phone:</span>
                        <span class="font-semibold">{{ $bill['billPhone'] }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('toyyibpay-dummy.pay', $billCode) }}" class="space-y-3">
                    @csrf
                    <button type="submit" name="outcome" value="success"
                        class="w-full bg-green-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-green-700 transition duration-200">
                        Pay Now (Simulate Success)
                    </button>
                    <button type="submit" name="outcome" value="fail"
                        class="w-full bg-white border border-red-500 text-red-600 font-semibold py-3 px-6 rounded-lg hover:bg-red-50 transition duration-200">
                        Simulate Failed Payment
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
