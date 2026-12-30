<?php

namespace App\Http\Controllers;

use App\Services\WhatsappLinkService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class InfoController extends Controller
{
    public function index(WhatsappLinkService $whatsappLinks): View
    {
        $whatsappUrl = $whatsappLinks->url('Halo Comos Project, saya ingin konsultasi pemesanan seragam custom.');
        $shippingWhatsappUrl = $whatsappLinks->url('Halo Comos Project, saya berdomisili di luar kota dan ingin bertanya tentang ongkir serta pemesanan.');

        return view('home.info', compact('whatsappUrl', 'shippingWhatsappUrl'));
    }

    /**
     * Show the form for creating a new resource.
     */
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
