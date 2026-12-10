<?php

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Illuminate\Support\Collection;
use Laravel\Dusk\TestCase as BaseTestCase;
use PHPUnit\Framework\Attributes\AfterClass;
use PHPUnit\Framework\Attributes\BeforeClass;
use Symfony\Component\Process\Process;

abstract class DuskTestCase extends BaseTestCase
{
    protected static ?Process $appServerProcess = null;

    /**
     * Prepare for Dusk test execution.
     */
    #[BeforeClass]
    public static function prepare(): void
    {
        if (! static::runningInSail()) {
            static::ensureAppServerRunning();
            static::startChromeDriver(['--port=9515']);
        }
    }

    #[AfterClass]
    public static function stopAppServer(): void
    {
        if (static::$appServerProcess !== null) {
            static::$appServerProcess->stop(2);
            static::$appServerProcess = null;
        }
    }

    protected static function ensureAppServerRunning(): void
    {
        $url = $_ENV['APP_URL'] ?? env('APP_URL', 'http://127.0.0.1:8000');
        $host = parse_url($url, PHP_URL_HOST) ?: '127.0.0.1';
        $port = (int) (parse_url($url, PHP_URL_PORT) ?: 80);

        if ($port === 80 && in_array($host, ['localhost', '127.0.0.1'], true)) {
            $host = '127.0.0.1';
            $port = 8000;
        }

        $koneksi = @fsockopen($host, $port, $errno, $errstr, 0.3);
        if (is_resource($koneksi)) {
            fclose($koneksi);

            return;
        }

        $proses = new Process(
            [PHP_BINARY, 'artisan', 'serve', "--host={$host}", "--port={$port}"],
            dirname(__DIR__)
        );
        $proses->start();
        static::$appServerProcess = $proses;

        $batas = microtime(true) + 8.0;
        while (microtime(true) < $batas) {
            $cek = @fsockopen($host, $port, $errno, $errstr, 0.2);
            if (is_resource($cek)) {
                fclose($cek);

                return;
            }
            usleep(150_000);
        }
    }

    protected function baseUrl(): string
    {
        $url = parent::baseUrl();
        $host = parse_url($url, PHP_URL_HOST) ?: '127.0.0.1';
        $port = parse_url($url, PHP_URL_PORT);

        if ($port === null && in_array($host, ['localhost', '127.0.0.1'], true)) {
            return 'http://127.0.0.1:8000';
        }

        return $url;
    }

    /**
     * Create the RemoteWebDriver instance.
     */
    protected function driver(): RemoteWebDriver
    {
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

        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? env('DUSK_DRIVER_URL') ?? 'http://localhost:9515',
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
    }
}
