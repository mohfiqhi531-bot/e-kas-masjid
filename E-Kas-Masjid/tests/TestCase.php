<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Teruskan cookie sesi dari respons sebelumnya ke request berikutnya.
     * Test client Laravel tidak otomatis menyimpan cookie respons.
     */
    protected function persistSession(\Illuminate\Testing\TestResponse $response): static
    {
        foreach ($response->headers->getCookies() as $cookie) {
            if ($cookie->getName() === config('session.cookie')) {
                $this->withUnencryptedCookie($cookie->getName(), $cookie->getValue());
            }
        }

        return $this;
    }
}
