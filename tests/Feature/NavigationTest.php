<?php

namespace Tests\Feature;

use Tests\TestCase;

class NavigationTest extends TestCase
{
    public function test_de_onderbalk_toont_de_drie_tabs_en_duidt_de_juiste_aan(): void
    {
        foreach (['home' => 'Vandaag', 'scan' => 'Scan', 'voorraad' => 'Voorraad'] as $route => $label) {
            $page = $this->get(route($route));

            $page->assertOk()
                ->assertSeeTextInOrder(['Vandaag', 'Scan', 'Voorraad'])
                ->assertDontSeeText('Koken');

            $html = str($page->getContent());
            $this->assertSame(1, $html->substrCount('aria-current="page"'));
            $activeTab = $html->after('aria-current="page"')->before('</a>');
            $this->assertSame($label, $activeTab->between('<span>', '</span>')->toString());
        }
    }

    public function test_vanuit_een_lege_voorraad_kan_je_naar_scan(): void
    {
        $this->get('/')->assertSeeInOrder(['href="'.route('scan').'"', 'Scan je eerste ticket'], false);
        $this->get('/voorraad')->assertSeeInOrder(['href="'.route('scan').'"', 'Producten toevoegen'], false);
        $this->get('/scan')->assertSeeText('Producten toevoegen')
            ->assertSeeInOrder(['href="'.route('home').'" class="button', 'Terug naar Vandaag'], false);
    }

    public function test_instellingen_is_bereikbaar_via_het_profiel(): void
    {
        $this->get('/')->assertSee('href="'.route('instellingen').'"', false);
        $this->get('/instellingen')->assertOk()
            ->assertSeeText('Instellingen')
            ->assertDontSee('aria-current="page"', false);
    }
}
