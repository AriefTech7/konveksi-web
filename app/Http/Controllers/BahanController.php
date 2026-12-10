<?php

namespace App\Http\Controllers;

use App\Models\katalog_bahan;
use App\Services\WhatsappLinkService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BahanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, WhatsappLinkService $whatsappLinks): View
    {
        $bahans = katalog_bahan::latest('bahan_id')->get();
        $whatsappUrl = $whatsappLinks->url('Halo Comos Project, saya ingin konsultasi pemilihan jenis bahan kain untuk produksi.');

        return view('home.bahan', compact('bahans', 'whatsappUrl'));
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
