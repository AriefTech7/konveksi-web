<?php

use App\Filament\Resources\FAQS\FaqResource;
use App\Filament\Resources\FAQS\Pages\CreateFAQ;
use App\Filament\Resources\FAQS\Pages\EditFAQ;
use App\Filament\Resources\FAQS\Pages\ListFAQS;
use App\Models\Faq;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('creates the FAQ schema without a category field', function () {
    expect(Schema::hasTable('faqs'))->toBeTrue()
        ->and(Schema::hasColumn('faqs', 'kategori'))->toBeFalse();
});

it('creates a draft and records the admin who created it', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);

    $faq = Faq::factory()->create();

    expect($faq->is_published)->toBeFalse()
        ->and($faq->sort_order)->toBe(0)
        ->and($faq->published_at)->toBeNull()
        ->and($faq->created_by)->toBe($admin->id)
        ->and($faq->updated_by)->toBe($admin->id);
});

it('publishes and unpublishes with timestamps and the latest editor', function () {
    $creator = User::factory()->create();
    $editor = User::factory()->create();
    $this->actingAs($creator);
    $faq = Faq::factory()->create();
    $this->actingAs($editor);
    $this->travelTo(now()->addDay());

    $faq->update(['is_published' => true, 'pertanyaan' => 'Pertanyaan baru?']);

    expect($faq->fresh()->is_published)->toBeTrue()
        ->and($faq->fresh()->published_at)->not->toBeNull()
        ->and($faq->fresh()->updated_by)->toBe($editor->id);

    $faq->update(['is_published' => false]);

    expect($faq->fresh()->is_published)->toBeFalse()
        ->and($faq->fresh()->published_at)->not->toBeNull();
});

it('shows only active published FAQ in stable order and excludes legacy archived rows', function () {
    $later = Faq::factory()->published()->create(['sort_order' => 3]);
    $first = Faq::factory()->published()->create(['sort_order' => 0]);
    $sameOrder = Faq::factory()->published()->create(['sort_order' => 0]);
    Faq::factory()->create(['sort_order' => 0]);
    $archived = Faq::factory()->published()->create(['sort_order' => 0]);
    $archived->delete();

    expect(Faq::published()->ordered()->pluck('id')->all())
        ->toBe([$first->id, $sameOrder->id, $later->id]);
});

it('permanently deletes FAQ without creating an archived row', function () {
    $faq = Faq::factory()->published()->create();

    $faq->forceDelete();

    expect(Faq::find($faq->id))->toBeNull()
        ->and(Faq::withTrashed()->find($faq->id))->toBeNull();
});

it('allows existing dashboard users without a FAQ permission and denies unauthenticated visitors', function () {
    $user = User::factory()->create();
    $faq = Faq::factory()->create();

    $this->get(FaqResource::getUrl('index'))->assertRedirect();

    expect($user->can('viewAny', Faq::class))->toBeTrue()
        ->and($user->can('create', Faq::class))->toBeTrue()
        ->and($user->can('update', $faq))->toBeTrue()
        ->and($user->can('delete', $faq))->toBeTrue()
        ->and($user->can('forceDelete', $faq))->toBeTrue()
        ->and($user->can('restore', $faq))->toBeFalse();

    $this->actingAs($user)->get(FaqResource::getUrl('index'))->assertOk();
    $this->get('/admin')->assertOk();
});

it('sanitizes dangerous HTML before it is stored and rendered publicly', function () {
    $faq = Faq::factory()->published()->create([
        'jawaban' => '<p onclick="alert(1)">Aman</p><script>alert(1)</script><a href="javascript:alert(1)">link</a><iframe src="https://bad.test"></iframe>',
    ]);

    expect($faq->fresh()->jawaban)->not->toContain('<script', 'onclick', 'javascript:', '<iframe');

    $this->get(route('home'))->assertOk()->assertSee('Aman')->assertDontSee('<script>alert(1)</script>', false);
});

it('allows an admin to create a draft in the resource', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);

    Livewire::test(CreateFAQ::class)
        ->assertSee('Informasi FAQ')
        ->assertSee('Pengaturan FAQ')
        ->fillForm(['pertanyaan' => 'Cara pesan?', 'jawaban' => '<p>Hubungi kami</p>', 'sort_order' => 0, 'is_published' => false])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('faqs', ['pertanyaan' => 'Cara pesan?', 'created_by' => $admin->id, 'is_published' => false]);
});

it('updates an FAQ in the editor without accepting audit fields from the form', function () {
    $creator = User::factory()->create();
    $editor = User::factory()->create();
    $this->actingAs($creator);
    $faq = Faq::factory()->create();
    $this->actingAs($editor);

    Livewire::test(EditFAQ::class, ['record' => $faq->id])
        ->assertSee('Informasi FAQ')
        ->assertSee('Pengaturan FAQ')
        ->fillForm([
            'pertanyaan' => 'Pertanyaan baru?',
            'jawaban' => '<p>Jawaban baru</p>',
            'sort_order' => 8,
            'created_by' => $editor->id,
            'updated_by' => $creator->id,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('faqs', [
        'id' => $faq->id,
        'pertanyaan' => 'Pertanyaan baru?',
        'sort_order' => 8,
        'created_by' => $creator->id,
        'updated_by' => $editor->id,
    ]);
});

it('searches both question and answer and filters active statuses', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);
    $draft = Faq::factory()->create(['pertanyaan' => 'Bagaimana memesan?', 'jawaban' => 'Via chat']);
    $published = Faq::factory()->published()->create(['pertanyaan' => 'Lainnya?', 'jawaban' => 'Pembayaran transfer']);
    $archived = Faq::factory()->create(['pertanyaan' => 'Lama?', 'jawaban' => 'Arsip']);
    $archived->delete();

    Livewire::test(ListFAQS::class)->searchTable('memesan')->assertCanSeeTableRecords([$draft])->assertCanNotSeeTableRecords([$published, $archived]);
    Livewire::test(ListFAQS::class)->searchTable('transfer')->assertCanSeeTableRecords([$published])->assertCanNotSeeTableRecords([$draft]);
    Livewire::test(ListFAQS::class)->filterTable('status', ['status' => 'draft'])->assertCanSeeTableRecords([$draft])->assertCanNotSeeTableRecords([$published, $archived]);
    Livewire::test(ListFAQS::class)->filterTable('status', ['status' => 'published'])->assertCanSeeTableRecords([$published])->assertCanNotSeeTableRecords([$draft, $archived]);
    Livewire::test(ListFAQS::class)->assertCanNotSeeTableRecords([$archived])->assertDontSee('Arsipkan')->assertDontSee('Pulihkan');
});

it('publishes and permanently deletes via authorized dashboard actions', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);
    $faq = Faq::factory()->create();

    Livewire::test(ListFAQS::class)
        ->callAction(TestAction::make('publish')->table($faq))
        ->assertNotified();

    expect($faq->fresh()->is_published)->toBeTrue()
        ->and($faq->fresh()->published_at)->not->toBeNull();

    Livewire::test(ListFAQS::class)
        ->callAction(TestAction::make('delete')->table($faq))
        ->assertNotified();

    expect(Faq::find($faq->id))->toBeNull()
        ->and(Faq::withTrashed()->find($faq->id))->toBeNull();
});
