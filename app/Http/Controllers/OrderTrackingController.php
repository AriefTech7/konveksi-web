<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderProgressService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class OrderTrackingController extends Controller
{
    public function __invoke(Request $request, Order $order, OrderProgressService $progress): Response
    {
        abort_unless(
            $order->status !== 'draft'
                && filled($order->tracking_key)
                && hash_equals($order->tracking_key, (string) $request->query('key', '')),
            404,
        );

        $order->load(['requestPesanan.customer', 'katalog']);
        $snapshot = $progress->snapshot($order);
        $remainingDays = $order->deadline_produksi
            ? (int) now('Asia/Jakarta')->startOfDay()->diffInDays(
                Carbon::parse($order->deadline_produksi->toDateString(), 'Asia/Jakarta')->startOfDay(),
                false,
            )
            : null;

        return response()
            ->view('home.order-tracking', compact('order', 'snapshot', 'remainingDays'))
            ->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Cache-Control', 'private, no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }
}
