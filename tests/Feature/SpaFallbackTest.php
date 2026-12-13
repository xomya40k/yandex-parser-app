<?php

namespace Tests\Feature;

use Tests\TestCase;

class SpaFallbackTest extends TestCase
{
    public function test_spa_entrypoint_includes_description_and_h1(): void
    {
        $this->withoutVite();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewIs('app');
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('Сервис сбора отзывов с Яндекс Карт', false);
        $response->assertSee('<h1>Yandex Parser — сбор отзывов с Яндекс Карт</h1>', false);
        $response->assertSee('favicon.png', false);
        $response->assertSee('apple-touch-icon.png', false);
    }

    public function test_login_route_serves_spa(): void
    {
        $this->withoutVite();

        $this->get('/login')->assertOk()->assertViewIs('app');
    }

    public function test_unknown_paths_return_custom_404_page(): void
    {
        $this->withoutVite();

        $response = $this->get('/this-page-does-not-exist');

        $response->assertNotFound();
        $response->assertSee('<h1 class="text-2xl font-semibold">Страница не найдена</h1>', false);
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('favicon.png', false);
    }
}
