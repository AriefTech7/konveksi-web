<?php

namespace App\Http\Controllers;

use App\Models\katalog;
use App\Models\katalog_bahan;
use App\Services\WhatsappLinkService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PublicOrderRequestFormController extends Controller
{
    public function __invoke(Request $request, WhatsappLinkService $whatsappLinks): View
    {
        $katalog = katalog::query()->orderBy('nama_katalog')->get();
        $katalogBahan = katalog_bahan::query()
            ->where('status_ketersediaan', '!=', 'tidak_tersedia')
            ->orderBy('nama_bahan')
            ->get();
        $requestedBahanId = filter_var($request->query('bahan_id'), FILTER_VALIDATE_INT);
        $selectedBahanId = $requestedBahanId === false
            ? null
            : $katalogBahan->firstWhere('bahan_id', $requestedBahanId)?->bahan_id;
        $orderReference = $request->session()->get('order_reference');
        $orderWhatsappUrl = $request->session()->get('order_submitted') && is_string($orderReference)
            ? $whatsappLinks->url("Halo Comos Project, saya ingin menanyakan permintaan {$orderReference}.")
            : null;

        return view('home.permintaan-pesanan', compact('katalog', 'katalogBahan', 'selectedBahanId', 'orderWhatsappUrl'));
    }
}
