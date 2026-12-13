<?php

namespace App\Http\Controllers;

use App\Models\kategori_produk;
use App\Models\portfolio;
use App\Services\WhatsappLinkService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, WhatsappLinkService $whatsappLinks): View
    {
        $filterableColumns = ['kategori_id'];
        $searchableColumns = ['nama_portofolio', 'deskripsi_portofolio'];

        $portfolios = portfolio::with('kategori')
            ->latest('portofolio_id')
            ->filter($request, $filterableColumns)
            ->search($request, $searchableColumns)
            ->paginate(8) // 4 kolom x 2 baris = maksimal 8 item per halaman
            ->withQueryString();

        $totalPortfolios = portfolio::count();
        $kategoris = kategori_produk::all();
        $whatsappUrl = $whatsappLinks->url('Halo Comos Project, saya ingin konsultasi pembuatan seragam custom.');

        return view('home.porto', compact('portfolios', 'totalPortfolios', 'kategoris', 'whatsappUrl'));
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
