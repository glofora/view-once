<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function browser(string $name): static
    {
        // Laravel's test application reuses the same in-memory session store.
        session()->flush();

        return $this->withCredentials()->withCookie(config('session.cookie'), substr(hash('sha256', $name), 0, 40));
    }

    protected function asParticipant(string $token, string $id): static
    {
        return $this->withSession(['participant_'.hash('sha256', $token) => $id]);
    }
}
