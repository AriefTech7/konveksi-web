<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class OrderWorkflowAudit extends Model
{
    protected $fillable = ['request_id', 'order_id', 'actor_id', 'action', 'reason', 'before', 'after'];

    protected function casts(): array
    {
        return ['before' => 'array', 'after' => 'array'];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            'quote_issued' => 'Membuat penawaran',
            'quote_delivery_recorded' => 'Mencatat pengiriman WhatsApp',
            'quote_approved' => 'Mencatat persetujuan pelanggan',
            'payment_verified' => 'Memverifikasi pembayaran',
            'payment_corrected' => 'Mengoreksi pembayaran',
            'payment_voided' => 'Membatalkan pembayaran',
            'payment_restored' => 'Memulihkan pembayaran',
            'order_converted' => 'Mengonfirmasi order setelah DP 30%',
            'cancelled' => 'Membatalkan permintaan atau order',
            'refund_decided' => 'Mencatat keputusan refund',
            default => 'Memperbarui data',
        };
    }

    /** @return array<int, array{label: string, before: string, after: string}> */
    public function displayChanges(): array
    {
        $fields = [
            'version' => 'Versi penawaran',
            'status' => 'Status',
            'product_name' => 'Produk',
            'material_name' => 'Bahan',
            'jumlah_pesanan' => 'Jumlah',
            'ukuran' => 'Rincian ukuran',
            'deskripsi_kebutuhan' => 'Spesifikasi',
            'total_harga' => 'Harga kesepakatan',
            'deadline_produksi' => 'Deadline produksi',
            'expires_at' => 'Batas persetujuan',
            'approval_reference' => 'Referensi persetujuan',
            'phone_number' => 'Nomor tujuan',
            'sent_at' => 'Waktu pengiriman dicatat',
            'nominal' => 'Nominal pembayaran',
            'paid' => 'Pembayaran terkumpul',
            'tanggal_transaksi' => 'Tanggal pembayaran',
            'metode_pembayaran' => 'Metode pembayaran',
            'referensi' => 'Referensi pembayaran',
            'refund_decision' => 'Keputusan refund',
            'refund_amount' => 'Nominal refund',
            'refund_note' => 'Catatan refund',
        ];
        $changes = [];
        foreach ($fields as $field => $label) {
            $before = $this->displayValue($field, $this->before);
            $after = $this->displayValue($field, $this->after);
            if ($before !== $after) {
                $changes[] = ['label' => $label, 'before' => $before, 'after' => $after];
            }
        }

        return $changes;
    }

    /** @param array<string, mixed>|null $snapshot */
    private function displayValue(string $field, ?array $snapshot): string
    {
        $value = data_get($snapshot, $field) ?? data_get($snapshot, 'snapshot.'.$field) ?? data_get($snapshot, 'order.'.$field);
        if ($value === null || $value === '') {
            return 'Belum ada';
        }
        if (in_array($field, ['total_harga', 'nominal', 'paid', 'refund_amount'], true)) {
            return 'Rp '.number_format((int) $value, 0, ',', '.');
        }
        if (is_array($value)) {
            return collect($value)->map(fn ($count, $size): string => $size.': '.$count)->implode(', ');
        }
        if (in_array($field, ['deadline_produksi', 'tanggal_transaksi', 'expires_at', 'sent_at'], true)) {
            return Carbon::parse($value)->translatedFormat(in_array($field, ['expires_at', 'sent_at'], true) ? 'd M Y H:i' : 'd M Y');
        }
        if (! in_array($field, ['status', 'refund_decision', 'metode_pembayaran'], true)) {
            return (string) $value;
        }

        return match ((string) $value) {
            'pending' => $field === 'refund_decision' ? 'Menunggu keputusan' : 'Menunggu persetujuan',
            'approved' => 'Pelanggan menyetujui',
            'superseded' => 'Diganti revisi',
            'cancelled', 'dibatalkan' => 'Dibatalkan',
            'menunggu_dp' => 'Menunggu DP 30%',
            'dikonversi' => 'Menjadi order terkonfirmasi',
            'menunggu_pembayaran' => 'Menunggu pembayaran',
            'produksi' => 'Dalam produksi',
            'selesai' => 'Selesai',
            'draft' => 'Draft',
            'not_applicable' => 'Belum ada pembayaran',
            'refund' => 'Refund disepakati',
            'no_refund' => 'Tanpa refund sesuai kesepakatan',
            'transfer' => 'Transfer',
            'tunai' => 'Tunai',
            'lainnya' => 'Lainnya',
            default => (string) $value,
        };
    }
}
