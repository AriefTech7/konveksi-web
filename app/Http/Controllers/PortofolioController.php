<?php

namespace App\Http\Controllers;

use App\Models\portfolio;
use App\Models\kategori_produk;
use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = portfolio::with('kategori')->latest('portofolio_id');

        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_portofolio', 'LIKE', '%' . $keyword . '%')
                  ->orWhere('deskripsi_portofolio', 'LIKE', '%' . $keyword . '%')
                  ->orWhereHas('kategori', function ($rel) use ($keyword) {
                      $rel->where('nama_kategori', 'LIKE', '%' . $keyword . '%');
                  });
            });
        }

        $portfolios = $query->get();
        $kategoris = kategori_produk::all();

        return view('home.porto', compact('portfolios', 'kategoris'));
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
