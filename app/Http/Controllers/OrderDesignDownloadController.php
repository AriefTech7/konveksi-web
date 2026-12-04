<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RequestPesanan;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class OrderDesignDownloadController extends Controller
{
    public function __invoke(RequestPesanan $requestPesanan): BinaryFileResponse
    {
        Gate::authorize('view', $requestPesanan);

        abort_unless(
            filled($requestPesanan->file_desain)
                && str_starts_with($requestPesanan->file_desain, 'desain-pesanan/')
                && ! str_contains($requestPesanan->file_desain, '..')
                && Storage::disk('local')->exists($requestPesanan->file_desain),
            404,
        );

        return response()->download(Storage::disk('local')->path($requestPesanan->file_desain));
    }

    public function viewOrderDesign(Order $order): BinaryFileResponse
    {
        Gate::authorize('view', $order->requestPesanan);

        $path = $this->orderDesignPath($order);

        return response()->file(Storage::disk('local')->path($path));
    }

    public function downloadOrderDesign(Order $order): BinaryFileResponse
    {
        Gate::authorize('view', $order->requestPesanan);

        $path = $this->orderDesignPath($order);

        return response()->download(Storage::disk('local')->path($path));
    }

    private function orderDesignPath(Order $order): string
    {
        $path = $order->file_desain;

        abort_unless(
            filled($path)
                && str_starts_with($path, 'desain-pesanan/')
                && ! str_contains($path, '..')
                && Storage::disk('local')->exists($path),
            404,
        );

        return $path;
    }
}
