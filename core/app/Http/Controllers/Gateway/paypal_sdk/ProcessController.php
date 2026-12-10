<?php

namespace App\Http\Controllers\Gateway\paypal_sdk;

use App\Deposit;
use App\GatewayCurrency;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Gateway\PaymentController;
use Illuminate\Support\Facades\Http;

class ProcessController extends Controller
{
    protected static function getAccessToken($clientId, $clientSecret)
    {
        $response = Http::withBasicAuth($clientId, $clientSecret)
            ->asForm()
            ->post('https://api-m.paypal.com/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        return $response->json('access_token');
    }

    /*
     * Paypal Gateway (REST API)
     */
    public static function process($deposit)
    {
        $paypalAcc = json_decode($deposit->gateway_currency()->gateway_parameter);
        $token = self::getAccessToken($paypalAcc->clientId, $paypalAcc->clientSecret);

        $amount = number_format(round($deposit->final_amo, 2), 2, '.', '');
        $currency = (string) $deposit->method_currency;

        $response = Http::withToken($token)
            ->post('https://api-m.paypal.com/v1/payments/payment', [
                'intent' => 'sale',
                'payer' => [
                    'payment_method' => 'paypal',
                ],
                'transactions' => [[
                    'amount' => [
                        'total' => $amount,
                        'currency' => $currency,
                        'details' => [
                            'subtotal' => $amount,
                            'tax' => '0.00',
                            'shipping' => '0.00',
                        ],
                    ],
                    'description' => 'Payment via ' . $deposit->gateway->name,
                    'invoice_number' => $deposit->trx,
                    'item_list' => [
                        'items' => [[
                            'name' => 'Payment via ' . $deposit->gateway->name,
                            'currency' => $currency,
                            'quantity' => 1,
                            'sku' => (string) $deposit->trx,
                            'price' => $amount,
                        ]],
                    ],
                ]],
                'redirect_urls' => [
                    'return_url' => route('ipn.paypal_sdk'),
                    'cancel_url' => route(gatewayRedirectUrl()),
                ],
            ]);

        $approvalUrl = collect($response->json('links', []))
            ->firstWhere('rel', 'approval_url')['href'] ?? route(gatewayRedirectUrl());

        $send['redirect'] = true;
        $send['redirect_url'] = $approvalUrl;

        return json_encode($send);
    }

    public function ipn()
    {
        $paypalAcc = GatewayCurrency::where('gateway_alias', 'paypal_sdk')->latest()->first();
        $paypalAcc = json_decode($paypalAcc->gateway_parameter);
        $token = self::getAccessToken($paypalAcc->clientId, $paypalAcc->clientSecret);

        $paymentId = request('paymentId');
        $payerId = request('PayerID');

        $payment = Http::withToken($token)
            ->get("https://api-m.paypal.com/v1/payments/payment/{$paymentId}")
            ->json();

        $total = $payment['transactions'][0]['amount']['total'] ?? 0;
        $currency = $payment['transactions'][0]['amount']['currency'] ?? 'USD';
        $invoice_number = $payment['transactions'][0]['invoice_number'] ?? null;

        $result = Http::withToken($token)
            ->post("https://api-m.paypal.com/v1/payments/payment/{$paymentId}/execute", [
                'payer_id' => $payerId,
                'transactions' => [[
                    'amount' => [
                        'currency' => $currency,
                        'total' => $total,
                    ],
                ]],
            ])
            ->json();

        $data = Deposit::where('trx', $invoice_number)->orderBy('id', 'desc')->first();
        if (($result['state'] ?? '') === 'approved' && $data && $data->status == '0') {
            PaymentController::userDataUpdate($data->trx);
            $notify[] = ['success', 'Payment Success.'];
        } else {
            $notify[] = ['error', 'Failed to process payment'];
        }

        return redirect()->route(gatewayRedirectUrl())->withNotify($notify);
    }
}
