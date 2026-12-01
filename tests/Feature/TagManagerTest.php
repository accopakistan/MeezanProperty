<?php

/*
| Google Tag Manager: only on the live site, tagged with the request's CSP nonce,
| and allowed by the Content-Security-Policy only while it is switched on.
*/

it('loads Google Tag Manager in production with the CSP nonce and allows its hosts', function () {
    app()->detectEnvironment(fn () => 'production');
    config(['meezan.security.csp' => true, 'meezan.seo.gtm_id' => 'GTM-55SCHR32']);

    $response = $this->get('/')->assertOk();
    $csp = $response->headers->get('Content-Security-Policy');
    preg_match("/'nonce-([^']+)'/", $csp, $m);

    $response->assertSee('<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-55SCHR32" nonce="'.$m[1].'"></script>', false)
        ->assertSee("gtag('js', new Date());", false);
    expect($csp)->toContain('https://www.googletagmanager.com')->toContain('https://*.google-analytics.com');
});

it('leaves Google Tag Manager off outside production', function () {
    config(['meezan.security.csp' => true]);

    $response = $this->get('/')->assertOk()->assertDontSee('googletagmanager.com', false);
    expect($response->headers->get('Content-Security-Policy'))->not->toContain('googletagmanager.com');
});
