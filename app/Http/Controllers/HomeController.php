<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\katalog;
use App\Models\katalog_bahan;
use App\Models\kategori_produk;
use App\Models\whatsapp_settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $produks = kategori_produk::take(10)->get();
        $faqs = Faq::published()->ordered()->get();
        $whatsapp = whatsapp_settings::current();
        $katalog = katalog::query()->orderBy('nama_katalog')->get();
        $katalogBahan = katalog_bahan::query()
            ->where('status_ketersediaan', '!=', 'tidak_tersedia')
            ->orderBy('nama_bahan')
            ->get();
        $whatsappUrl = null;

        if ($whatsapp?->is_active && $whatsapp->phone_number) {
            $default_message = urlencode($whatsapp->default_message ?? '');
            $whatsappUrl = "https://wa.me/{$whatsapp->phone_number}?text={$default_message}";
        }

        return view('home.home', compact('produks', 'faqs', 'whatsappUrl', 'katalog', 'katalogBahan'));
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
