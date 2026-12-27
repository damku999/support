<?php

declare(strict_types=1);

namespace Webmonks\Support\Tests;

use Orchestra\Testbench\TestCase;
use Webmonks\Support\Database\PrefixedModel;
use Webmonks\Support\Middleware\VerifyJsonRequest;
use Webmonks\Support\Routing\RouteRegistrar;

class SupportTest extends TestCase
{
    public function test_prefixed_model_adds_its_prefix_to_the_table(): void
    {
        $model = new class extends PrefixedModel {
            protected $table = 'invoices';
        };

        $this->assertSame('invoices', $model->getTable());
        $this->assertSame('shop_invoices', $model->setPrefix('shop_')->getTable());
        $this->assertSame('invoices', $model->setPrefix(null)->getTable());
    }

    public function test_only_json_requests_pass_the_middleware(): void
    {
        $this->app['router']->post('orders', function () {
            return 'saved';
        })->middleware(VerifyJsonRequest::class);

        $this->postJson('orders')->assertOk();
        $this->post('orders')->assertStatus(400)->assertJson(['message' => 'Request must be JSON']);
    }

    public function test_route_registrar_adds_grouped_routes(): void
    {
        $registrar = new class extends RouteRegistrar {
            public function map(): void
            {
                $this->prefix('reports')->name('reports.')->group(function () {
                    $this->get('/', function () {
                        return 'reports';
                    })->name('index');
                });
            }
        };
        $registrar->map();
        $this->app['router']->getRoutes()->refreshNameLookups();

        $this->get('reports')->assertOk()->assertSee('reports');
        $this->assertStringEndsWith('/reports', route('reports.index'));
    }

    public function test_laravel_version_helper(): void
    {
        $this->assertSame($this->app->version(), laravel_version());
        $this->assertTrue(laravel_version((string) (int) $this->app->version()));
        $this->assertFalse(laravel_version('1.'));
    }
}
