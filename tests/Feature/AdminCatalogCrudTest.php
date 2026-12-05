<?php

use App\Filament\Resources\Customers\Pages\ListCustomers;
use App\Filament\Resources\KatalogBahans\Pages\ListKatalogBahans;
use App\Filament\Resources\Katalogs\Pages\ListKatalogs;
use App\Filament\Resources\Kategoris\Pages\ListKategoris;
use App\Filament\Resources\Portfolios\Pages\ListPortfolios;
use App\Models\customer;
use App\Models\katalog;
use App\Models\katalog_bahan;
use App\Models\kategori_produk;
use App\Models\portfolio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function catalogTestImage(bool $replacement = false): UploadedFile
{
    return UploadedFile::fake()->createWithContent(
        'produk.png',
        base64_decode($replacement
            ? 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/9ZkAAAAASUVORK5CYII='
            : 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQIHWP4z8DwHwAFgAI/ScL8WQAAAABJRU5ErkJggg=='),
    );
}

it('creates and edits admin catalog records with image uploads', function (string $page, string $model, array $attributes, string $nameField, ?string $imageField, string $directory) {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
    if (in_array($model, [katalog::class, portfolio::class], true)) {
        $category = kategori_produk::query()->create(['nama_kategori' => 'Kategori Relasi']);
        $attributes['kategori_id'] = $category->getKey();
    }
    if ($imageField !== null) {
        $attributes[$imageField] = catalogTestImage();
    }

    Livewire::test($page)
        ->callAction('create', data: $attributes)
        ->assertHasNoActionErrors();

    $record = $model::query()->where($nameField, $attributes[$nameField])->firstOrFail();
    Livewire::test($page)->assertCanSeeTableRecords([$record]);
    if ($model === portfolio::class) {
        Livewire::test($page)->assertSee('Kategori Relasi');
    }
    if ($model === katalog::class || $model === portfolio::class) {
        expect($record->kategori_id)->toBe($category->getKey());
    }

    if ($imageField !== null) {
        expect($record->{$imageField})->toStartWith($directory.'/');
        Storage::disk('public')->assertExists($record->{$imageField});
        Livewire::test($page)->assertSee('/storage/'.$record->{$imageField}, false);
    }

    $updated = [$nameField => 'Diperbarui '.fake()->unique()->word()];
    if ($imageField !== null) {
        $updated[$imageField] = [catalogTestImage(replacement: true)];
    }

    Livewire::test($page)->mountTableAction('edit', $record)
        ->fillForm($updated)->callMountedAction()->assertHasNoActionErrors();

    expect($record->fresh()->{$nameField})->toBe($updated[$nameField]);
    if ($imageField !== null) {
        expect($record->fresh()->{$imageField})->not->toBe($record->{$imageField});
        Storage::disk('public')->assertExists($record->fresh()->{$imageField});
    }
})->with([
    'pelanggan' => [ListCustomers::class, customer::class, [
        'nama_customer' => 'Pelanggan Uji', 'nomor_whatsapp' => '628123456789', 'alamat' => 'Jl. Mawar',
    ], 'nama_customer', null, ''],
    'kategori' => [ListKategoris::class, kategori_produk::class, [
        'nama_kategori' => 'Kaos Uji', 'deskripsi_kategori' => 'Deskripsi kategori',
    ], 'nama_kategori', 'gambar_kategori', 'kategori'],
    'katalog' => [ListKatalogs::class, katalog::class, [
        'nama_katalog' => 'Produk Uji', 'deskripsi' => 'Deskripsi produk', 'harga' => 75000,
        'minimum_order' => 12, 'estimasi_produk' => 7,
    ], 'nama_katalog', 'gambar_katalog', 'katalog'],
    'bahan' => [ListKatalogBahans::class, katalog_bahan::class, [
        'nama_bahan' => 'Bahan Uji', 'kualitas_bahan' => 'Premium',
        'deskripsi' => 'Deskripsi bahan', 'status_ketersediaan' => 'tersedia',
    ], 'nama_bahan', 'gambar_bahan', 'katalog_bahan'],
    'portofolio' => [ListPortfolios::class, portfolio::class, [
        'nama_portofolio' => 'Portofolio Uji', 'deskripsi_portofolio' => 'Deskripsi portofolio',
    ], 'nama_portofolio', 'gambar_portofolio', 'portofolio'],
]);

it('rejects missing required customer details without saving a customer', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(ListCustomers::class)
        ->callAction('create', data: ['nama_customer' => '', 'nomor_whatsapp' => ''])
        ->assertHasActionErrors(['nama_customer' => 'required', 'nomor_whatsapp' => 'required']);

    expect(customer::query()->count())->toBe(0);
});

it('rejects non-image uploads without saving a record', function (string $page, string $model, array $attributes, string $imageField) {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
    if (in_array($model, [katalog::class, portfolio::class], true)) {
        $category = kategori_produk::query()->create(['nama_kategori' => 'Kategori Relasi']);
        $attributes['kategori_id'] = $category->getKey();
    }
    $attributes[$imageField] = UploadedFile::fake()->createWithContent('script.php', '<?php echo "bad";');

    Livewire::test($page)
        ->callAction('create', data: $attributes)
        ->assertHasActionErrors([$imageField]);

    expect($model::query()->count())->toBe(0);
})->with([
    'kategori' => [ListKategoris::class, kategori_produk::class, [
        'nama_kategori' => 'Kaos Uji', 'deskripsi_kategori' => 'Deskripsi kategori',
    ], 'gambar_kategori'],
    'katalog' => [ListKatalogs::class, katalog::class, [
        'nama_katalog' => 'Produk Uji', 'deskripsi' => 'Deskripsi produk', 'harga' => 75000,
        'minimum_order' => 12, 'estimasi_produk' => 7,
    ], 'gambar_katalog'],
    'bahan' => [ListKatalogBahans::class, katalog_bahan::class, [
        'nama_bahan' => 'Bahan Uji', 'kualitas_bahan' => 'Premium',
        'deskripsi' => 'Deskripsi bahan', 'status_ketersediaan' => 'tersedia',
    ], 'gambar_bahan'],
    'portofolio' => [ListPortfolios::class, portfolio::class, [
        'nama_portofolio' => 'Portofolio Uji', 'deskripsi_portofolio' => 'Deskripsi portofolio',
    ], 'gambar_portofolio'],
]);
