<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePublicOrderRequest;
use App\Models\customer;
use App\Models\RequestPesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PublicOrderRequestController extends Controller
{
    public function __invoke(StorePublicOrderRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $designPath = $request->file('file_desain')?->store('desain-pesanan', 'local');

        try {
            $order = DB::transaction(function () use ($data, $designPath): RequestPesanan {
                $phoneNumber = preg_replace('/\D/', '', $data['nomor_whatsapp']);
                $phoneNumber = str_starts_with($phoneNumber, '0') ? '62'.substr($phoneNumber, 1) : $phoneNumber;

                $customer = customer::create([
                    'nama_customer' => $data['nama_customer'],
                    'nomor_whatsapp' => $phoneNumber,
                    'alamat' => $data['alamat'] ?? null,
                    'kota' => $data['kota'] ?? null,
                ]);

                return RequestPesanan::create([
                    'customer_id' => $customer->getKey(),
                    'katalog_id' => $data['katalog_id'],
                    'bahan_id' => $data['bahan_id'] ?? null,
                    'jumlah_pesanan' => $data['jumlah_pesanan'],
                    'ukuran_detail' => $data['ukuran_detail'] ?? null,
                    'teknik_custom' => $data['teknik_custom'] ?? null,
                    'deskripsi_kebutuhan' => $data['deskripsi_kebutuhan'] ?? null,
                    'deadline_kebutuhan' => $data['deadline_kebutuhan'] ?? null,
                    'file_desain' => $designPath,
                ]);
            });
        } catch (Throwable $exception) {
            if ($designPath) {
                Storage::disk('local')->delete($designPath);
            }

            throw $exception;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Permintaan pesanan berhasil dikirim.',
                'request_id' => $order->getKey(),
            ], 201);
        }

        return redirect()->route('home')->with('order_submitted', true);
    }
}
