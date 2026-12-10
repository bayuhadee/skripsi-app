<?php

namespace Tests\Feature;

use App\Support\Browser;
use Tests\TestCase;

class PeringatanBrowserTest extends TestCase
{
    private const CHROME = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';

    public function test_deteksi_chrome(): void
    {
        $this->assertTrue(Browser::chrome(self::CHROME));
        $this->assertTrue(Browser::chrome('Mozilla/5.0 (Linux; Android 14; SM-A155F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36'));
        $this->assertTrue(Browser::chrome('Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/131.0.6778.73 Mobile/15E148 Safari/604.1'));

        $this->assertFalse(Browser::chrome(null));
        $this->assertFalse(Browser::chrome('Mozilla/5.0 (Macintosh; Intel Mac OS X 14_5) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15'));
        $this->assertFalse(Browser::chrome('Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0'));
        $this->assertFalse(Browser::chrome(self::CHROME.' Edg/131.0.0.0'));
        $this->assertFalse(Browser::chrome('Mozilla/5.0 (Linux; Android 14; SM-A155F) AppleWebKit/537.36 (KHTML, like Gecko) SamsungBrowser/26.0 Chrome/122.0.0.0 Mobile Safari/537.36'));
        $this->assertFalse(Browser::chrome('Mozilla/5.0 (Linux; Android 14; SM-A155F; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/131.0.0.0 Mobile Safari/537.36 WhatsApp/2.24'));
        $this->assertFalse(Browser::chrome('Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 Instagram 350.0'));
    }

    public function test_peringatan_tampil_hanya_jika_bukan_chrome(): void
    {
        $pesan = 'Disarankan menggunakan Google Chrome.';

        $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0')
            ->get('/login')->assertOk()->assertSee($pesan);

        $this->withHeader('User-Agent', self::CHROME)
            ->get('/login')->assertOk()->assertDontSee($pesan);
    }
}
