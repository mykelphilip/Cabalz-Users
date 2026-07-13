<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Str;
use App\Services\Payments\PaystackService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class DepositController extends Controller
{
    protected $paystack;

    public function __construct(PaystackService $paystack)
    {
        $this->paystack = $paystack;
    }

    public function process(Request $request)
    {
        Log::info('Deposit process started', [
    'user_id' => auth()->id(),
    'method' => $request->method,
    'amount' => $request->amount,
]);
Log::info('Before validation', $request->all());
        $request->validate([
                'amount' => 'required|numeric|min:250000|max:90000000',
                'method' => 'required',
                'card_gateway' => 'required_if:method,card',
                'crypto_gateway' => 'required_if:method,crypto',
        ]);
Log::info('After validation passed');

    if ($request->method === 'card') {

    return match ($request->card_gateway) {
        'paystack' => $this->handlePaystack($request),
        'stripe'   => $this->handleStripe($request),
        default    => abort(400, 'Invalid card gateway'),
    };
}

        if ($request->method === 'crypto') {

            return match ($request->crypto_gateway) {
                'binance' => $this->handleBinance($request),
                'bybit'   => $this->handleBybit($request),
                'moonpay' => $this->handleMoonpay($request),
                default   => abort(400, 'Invalid crypto gateway'),
            };
        }

        abort(400, 'Invalid payment method');

    }
// EXCHANGE CONVERTER FOR PAYSTACK 
        private function convertUsdToNgn($usd)
    {
        $rate = 1500; // replace with API later
        return $usd * $rate;
    }

    // THIS FUNCTION HANDLES ALL PAYSTACK PAYMENT. 
    private function handlePaystack(Request $request)
{
    $reference = 'TX_' . Str::uuid();

    $usdAmount = $request->amount;

    // convert USD → NGN
    $nairaAmount = $this->convertUsdToNgn($usdAmount);

    // Paystack uses kobo (multiply by 100)
    $paystackAmount = $nairaAmount * 10;

    $transaction = Transaction::create([
        'user_id' => auth()->id(),
        'reference' => $reference,
        'amount' => $usdAmount,
        'status' => 'pending',
        'type' => 'credit',
        'description' => 'deposit',
    ]);

    try {
        $response = $this->paystack->initialize(
            $paystackAmount,
            auth()->user()->email,
            $reference
        );

        if (!isset($response['data']['authorization_url'])) {
            throw new \Exception('Payment initialization failed');
        }

        return redirect($response['data']['authorization_url']);

        } catch (\Exception $e) {

            $transaction->update(['status' => 'failed']);

            Log::error('Deposit failed', [
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Payment failed');
        }
    }

    // THIS HANDLES THE STRIPE PAYMENT 
private function handleStripe(Request $request)
{
    $reference = 'TX_' . Str::uuid();
    $amount = $request->amount;

    Log::info('Stripe deposit initialized', [
        'reference' => $reference,
        'user_id' => auth()->id(),
        'amount' => $amount,
    ]);

    $transaction = Transaction::create([
        'user_id' => auth()->id(),
        'reference' => $reference,
        'amount' => $amount,
        'status' => 'pending',
        'type' => 'credit',
        'description' => 'deposit (stripe)'
    ]);

    try {
        $secret = config('services.stripe.secret');

        Log::info('Stripe config check', [
            'has_secret' => !empty($secret),
            'env' => app()->environment(),
        ]);

        \Stripe\Stripe::setApiKey($secret);

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Wallet Funding',
                    ],
                    'unit_amount' => $amount * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'metadata' => [
                'reference' => $reference,
                'user_id' => auth()->id(),
            ],
            'success_url' => route('deposit'),
            'cancel_url' => route('deposit'),
        ]);

        Log::info('Stripe session created', [
            'reference' => $reference,
            'session_id' => $session->id,
        ]);

        return redirect($session->url);

    } catch (\Throwable $e) {

        $transaction->update(['status' => 'failed']);

        Log::error('Stripe initialization failed', [
            'reference' => $reference,
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return back()->with('error', 'Stripe error');
    }
}

// CRYPTO PAYMENT GATEWAY
private function handleBinance(Request $request)
{
    return back()->with('info', 'Binance Pay coming soon');
}

private function handleBybit(Request $request)
{
    return back()->with('info', 'Bybit Pay coming soon');
}

private function handleMoonpay(Request $request)
{
    return back()->with('info', 'MoonPay coming soon');
}

//THIS CALL BACK TRANSACTION (IF IT'S SUCCESS OR FAIL)
public function callback(Request $request)
{
    $reference = $request->query('reference');
            Log::info('Paystack callback hit', [
                'reference' => $reference
            ]);
    try {
        $paystack = app(\App\Services\Payments\PaystackService::class);
        $response = $paystack->verify($reference);

        $data = $response['data'];

        if ($data['status'] !== 'success') {
            return redirect()->route('deposit')->with('error', 'Payment failed');
        }

        $transaction = Transaction::where('reference', $reference)->first();

        if (!$transaction) {
            return redirect()->route('deposit')->with('error', 'Transaction not found');
        }
            Log::error('Deposit callback error', [
            'reference' => $reference,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
                // Prevent double credit
        if ($transaction->status === 'success') {
            return redirect()->route('deposit')->with('success', 'Already processed');
        }

        DB::transaction(function () use ($transaction) {

    $user = $transaction->user()->lockForUpdate()->first();

    if (!$user) {
        throw new \Exception('User not linked');
    }

    if ($transaction->status !== 'success') {

        $transaction->update([
            'status' => 'success'
        ]);

        $user->increment('balance', $transaction->amount);
    }
});

        return redirect()->route('dashboard')->with('success', 'Deposit successful');

    } catch (\Exception $e) {

        \Log::error('Deposit callback error', [
            'reference' => $reference,
            'error' => $e->getMessage()
        ]);

        return redirect()->route('deposit')->with('error', 'Payment verification failed');
    }
}


//THIS IS MY PAYSTACK WEBHOOK 
    public function webhook(Request $request)
    {
        Log::info('Webhook received', [
            'payload' => $request->all()
        ]);

        // Verify signature
        $signature = $request->header('x-paystack-signature');

        $computed = hash_hmac(
            'sha512',
            $request->getContent(),
            config('services.paystack.secret')
        );

        if ($signature !== $computed) {
            Log::warning('Invalid webhook signature');
            abort(403, 'Invalid signature');
        }

        $payload = $request->all();

        if ($payload['event'] !== 'charge.success') {
            Log::info('Webhook ignored (not success event)', [
                'event' => $payload['event']
            ]);

            return response()->json(['status' => 'ignored']);
        }

        $reference = $payload['data']['reference'];

        Log::info('Processing successful payment', [
            'reference' => $reference
        ]);

        $transaction = Transaction::where('reference', $reference)->first();

        if (!$transaction) {
            Log::error('Transaction not found', [
                'reference' => $reference
            ]);

            return response()->json(['status' => 'not found']);
        }

        if ($transaction->status === 'success') {
            Log::warning('Duplicate webhook detected', [
                'reference' => $reference
            ]);

            return response()->json(['status' => 'already processed']);
        }

            try {
    DB::transaction(function () use ($transaction) {

        $user = $transaction->user()->lockForUpdate()->firstOrFail();

        if ($transaction->status === 'success') {
            return;
        }

        $transaction->update([
            'status' => 'success'
        ]);

        $user->increment('balance', $transaction->amount);
    });

} catch (\Throwable $e) {
    Log::error('Stripe DB failure', [
        'error' => $e->getMessage(),
        'reference' => $transaction->reference
    ]);

    return response()->json(['status' => 'error'], 500);
}
 
        return response()->json(['status' => 'success']);
                   
    }


    // THIS IS STRIPE WEBHOOK 
    public function stripeWebhook(Request $request)
{
    Log::info('Stripe webhook received');

    $payload = $request->getContent();
    $sigHeader = $request->header('Stripe-Signature');
    $secret = config('services.stripe.webhook_secret');

    try {
        $event = \Stripe\Webhook::constructEvent(
            $payload,
            $sigHeader,
            $secret
        );

        Log::info('Stripe event verified', [
            'type' => $event->type,
        ]);

    } catch (\UnexpectedValueException $e) {
        Log::error('Invalid Stripe payload');
        return response()->json(['error' => 'Invalid payload'], 400);

    } catch (\Stripe\Exception\SignatureVerificationException $e) {
        Log::error('Invalid Stripe signature');
        return response()->json(['error' => 'Invalid signature'], 400);
    }

    if ($event->type !== 'checkout.session.completed') {
        Log::info('Stripe event ignored', [
            'type' => $event->type
        ]);
        return response()->json(['status' => 'ignored']);
    }

    $session = $event->data->object;
    $reference = data_get($session, 'metadata.reference');

    Log::info('Stripe session processing', [
        'reference' => $reference,
        'payment_status' => $session->payment_status,
    ]);

    if (!$reference) {
        Log::error('Missing reference in Stripe session');
        return response()->json(['status' => 'error']);
    }

    if ($session->payment_status !== 'paid') {
        Log::warning('Stripe payment not completed', [
            'reference' => $reference
        ]);
        return response()->json(['status' => 'not paid']);
    }

    $transaction = Transaction::where('reference', $reference)->first();

    if (!$transaction) {
        Log::error('Transaction not found', ['reference' => $reference]);
        return response()->json(['status' => 'not found']);
    }

    if ($transaction->status === 'success') {
        Log::warning('Duplicate Stripe webhook', [
            'reference' => $reference
        ]);
        return response()->json(['status' => 'already processed']);
    }

    try {
        DB::transaction(function () use ($transaction) {

            $user = $transaction->user()->lockForUpdate()->firstOrFail();

            $transaction->update([
                'status' => 'success'
            ]);

            $user->increment('balance', $transaction->amount);
        });

        Log::info('Stripe payment completed', [
            'reference' => $reference
        ]);

    } catch (\Throwable $e) {

        Log::error('Stripe DB transaction failed', [
            'reference' => $reference,
            'error' => $e->getMessage(),
        ]);

        return response()->json(['status' => 'error'], 500);
    }

    return response()->json(['status' => 'success']);
}
}