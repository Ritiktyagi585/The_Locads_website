<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EnquiryCaptcha
{
    private const TEST_SITE_KEY = '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI';
    private const TEST_SECRET = '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe';

    public static function siteKey(Request $request): ?string
    {
        return self::keys($request)['site'] ?? null;
    }

    public static function verify(Request $request): bool
    {
        $keys = self::keys($request);
        $token = $request->input('g-recaptcha-response');
        if (!$keys || !is_string($token) || $token === '' || strlen($token) > 8192) {
            return false;
        }

        try {
            $response = Http::asForm()->withoutRedirecting()->connectTimeout(3)->timeout(6)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $keys['secret'],
                    'response' => $token,
                ]);
        } catch (ConnectionException) {
            return false;
        }

        return $response->successful()
            && $response->json('success') === true
            && ($keys['test'] || $response->json('hostname') === $request->getHost());
    }

    private static function keys(Request $request): ?array
    {
        $site = config('services.recaptcha.site_key');
        $secret = config('services.recaptcha.secret_key');

        if ($site && $secret && $site !== self::TEST_SITE_KEY && $secret !== self::TEST_SECRET) {
            return ['site' => $site, 'secret' => $secret, 'test' => false];
        }

        if (config('services.recaptcha.use_test_keys')
            && in_array($request->getHost(), ['localhost', '127.0.0.1', '[::1]'], true)
            && in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true)) {
            return ['site' => self::TEST_SITE_KEY, 'secret' => self::TEST_SECRET, 'test' => true];
        }

        return null;
    }
}
