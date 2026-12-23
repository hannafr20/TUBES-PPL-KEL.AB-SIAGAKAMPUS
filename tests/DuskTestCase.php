<?php

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Illuminate\Support\Collection;
use Laravel\Dusk\TestCase as BaseTestCase;
use PHPUnit\Framework\Attributes\BeforeClass;

abstract class DuskTestCase extends BaseTestCase
{
    private const CHROMEDRIVER_HOST = '127.0.0.1';

    private const CHROMEDRIVER_PORT = 9515;

    private static bool $shutdownRegistered = false;

    /**
     * Prepare for Dusk test execution.
     */
    #[BeforeClass]
    public static function prepare(): void
    {
        if (! static::runningInSail()) {
            static::ensureChromeDriverRunning();
        }
    }

    protected static function ensureChromeDriverRunning(): void
    {
        if (! static::$chromeProcess || ! static::$chromeProcess->isRunning()) {
            static::$chromeProcess = static::buildChromeProcess(['--port='.self::CHROMEDRIVER_PORT]);
            static::$chromeProcess->start();

            if (! self::$shutdownRegistered) {
                self::$shutdownRegistered = true;
                register_shutdown_function(static function (): void {
                    static::stopChromeDriver();
                });
            }
        }

        static::waitForChromeDriver();
    }

    protected static function waitForChromeDriver(): void
    {
        for ($attempt = 0; $attempt < 50; $attempt++) {
            $socket = @fsockopen(self::CHROMEDRIVER_HOST, self::CHROMEDRIVER_PORT, $errno, $errstr, 0.2);

            if ($socket !== false) {
                fclose($socket);

                return;
            }

            usleep(100_000);
        }
    }

    /**
     * Create the RemoteWebDriver instance.
     */
    protected function driver(): RemoteWebDriver
    {
        if (! static::runningInSail()) {
            static::ensureChromeDriverRunning();
        }

        $options = (new ChromeOptions)->addArguments(collect([
            $this->shouldStartMaximized() ? '--start-maximized' : '--window-size=1920,1080',
            '--disable-search-engine-choice-screen',
            '--disable-smooth-scrolling',
        ])->unless($this->hasHeadlessDisabled(), function (Collection $items) {
            return $items->merge([
                '--disable-gpu',
                '--headless=new',
            ]);
        })->all());

        $capabilities = DesiredCapabilities::chrome()
            ->setCapability(ChromeOptions::CAPABILITY, $options)
            ->setCapability('pageLoadStrategy', 'eager');

        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? env('DUSK_DRIVER_URL') ?? 'http://'.self::CHROMEDRIVER_HOST.':'.self::CHROMEDRIVER_PORT,
            $capabilities
        );
    }
}
