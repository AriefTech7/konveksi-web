<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\kategori_produk;
use App\Services\WhatsappLinkService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(WhatsappLinkService $whatsappLinks): View
    {
        $produks = kategori_produk::take(10)->get();
        $faqs = Faq::published()->ordered()->get();
        $whatsappUrl = $whatsappLinks->url();
        $trackingWhatsappUrl = $whatsappLinks->url(
            "Halo Comos Project, saya ingin meminta tautan tracking pesanan saya.\n"
            ."Nama pemesan: [isi nama]\n"
            .'Nomor order (ORD-...) atau referensi permintaan (REQ-...): [isi nomor]'
        );

        return view('home.home', compact('produks', 'faqs', 'whatsappUrl', 'trackingWhatsappUrl'));
    }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
