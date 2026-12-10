<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('provides an accessible mobile navigation control on public pages', function (string $path) {
    $response = $this->get($path)->assertOk();

    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());
    $xpath = new DOMXPath($document);
    $toggle = $xpath->query('//button[@aria-controls="public-navigation"]');
    $navigation = $xpath->query('//nav[@id="public-navigation"]');

    expect($toggle->length)->toBe(1);
    expect($toggle->item(0)->getAttribute('aria-expanded'))->toBe('false');
    expect($toggle->item(0)->getAttribute('aria-label'))->toBe('Buka menu navigasi');
    expect($navigation->length)->toBe(1);
    expect($navigation->item(0)->getAttribute('aria-label'))->toBe('Navigasi utama');
    expect($xpath->query('//nav[@id="public-navigation"]//a')->length)->toBe(7);
    expect($xpath->query('//nav[@id="public-navigation"]//a[@href="'.route('order-requests.create').'"]')->length)->toBe(1);
    expect($xpath->query('//div[contains(@class, "navbar-action")]//a[@href="'.route('order-requests.create').'"]')->length)->toBe(1);
})->with(['/home', '/portofolio', '/bahan', '/permintaan-pesanan']);

it('marks the request form as active in both navbar entry points', function () {
    $response = $this->get(route('order-requests.create'))->assertOk();

    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());
    $xpath = new DOMXPath($document);

    expect($xpath->query('//li[contains(@class, "nav-request-mobile")]//a[@aria-current="page"]')->length)->toBe(1);
    expect($xpath->query('//div[contains(@class, "navbar-action")]//a[@aria-current="page"]')->length)->toBe(1);
});

it('keeps an escaped search value in the labelled portfolio search form', function () {
    $search = '<script>alert("unsafe")</script>';

    $response = $this->get('/portofolio?'.http_build_query(['q' => $search]))
        ->assertOk()
        ->assertDontSee('<script>alert("unsafe")</script>', false);

    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());
    $xpath = new DOMXPath($document);
    $input = $xpath->query('//input[@name="q"]')->item(0);

    expect($input->getAttribute('aria-label'))->toBe('Cari portofolio');
    expect($input->getAttribute('value'))->toBe($search);
});
