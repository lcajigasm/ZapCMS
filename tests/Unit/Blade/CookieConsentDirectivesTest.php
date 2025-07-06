<?php

declare(strict_types=1);

namespace Tests\Unit\Blade;

use App\Providers\CookieConsentServiceProvider;
use App\Services\CookieConsentService;
use Illuminate\Support\Facades\Blade;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class CookieConsentDirectivesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Registrar las directivas de Blade
        (new CookieConsentServiceProvider($this->app))->boot();
    }

    public function test_analytics_script_directive_renders_content_when_analytics_allowed(): void
    {
        $this->mock(CookieConsentService::class, function (MockInterface $mock) {
            $mock->shouldReceive('allowsAnalytics')
                 ->once()
                 ->andReturn(true);
        });

        $template = '@analyticsScript <div>Contenido Analítico</div> @endAnalyticsScript';
        $expected = '<div>Contenido Analítico</div>';
        
        $this->assertEquals($expected, $this->renderBlade($template));
    }

    public function test_analytics_script_directive_hides_content_when_analytics_not_allowed(): void
    {
        $this->mock(CookieConsentService::class, function (MockInterface $mock) {
            $mock->shouldReceive('allowsAnalytics')
                 ->once()
                 ->andReturn(false);
        });

        $template = '@analyticsScript <div>Contenido Analítico</div> @endAnalyticsScript';
        $expected = '';
        
        $this->assertEquals($expected, $this->renderBlade($template));
    }

    public function test_marketing_script_directive_renders_content_when_marketing_allowed(): void
    {
        $this->mock(CookieConsentService::class, function (MockInterface $mock) {
            $mock->shouldReceive('allowsMarketing')
                 ->once()
                 ->andReturn(true);
        });

        $template = '@marketingScript <div>Contenido Marketing</div> @endMarketingScript';
        $expected = '<div>Contenido Marketing</div>';
        
        $this->assertEquals($expected, $this->renderBlade($template));
    }

    public function test_marketing_script_directive_hides_content_when_marketing_not_allowed(): void
    {
        $this->mock(CookieConsentService::class, function (MockInterface $mock) {
            $mock->shouldReceive('allowsMarketing')
                 ->once()
                 ->andReturn(false);
        });

        $template = '@marketingScript <div>Contenido Marketing</div> @endMarketingScript';
        $expected = '';
        
        $this->assertEquals($expected, $this->renderBlade($template));
    }

    public function test_cookie_consent_status_directive_renders_correct_script(): void
    {
        $expectedScript = '<script>window.test = true;</script>';
        
        $this->mock(CookieConsentService::class, function (MockInterface $mock) use ($expectedScript) {
            $mock->shouldReceive('getConsentScript')
                 ->once()
                 ->andReturn($expectedScript);
        });

        $template = '@cookieConsentStatus';
        
        $this->assertEquals($expectedScript, $this->renderBlade($template));
    }

    /**
     * Renderiza una plantilla Blade
     *
     * @param string $template
     * @return string
     */
    protected function renderBlade(string $template): string
    {
        return trim(Blade::render($template));
    }
}
