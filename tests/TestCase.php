<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LogicException;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = $this->app['db']->connection();

        if ($connection->getName() !== 'sqlite'
            || $connection->getDriverName() !== 'sqlite'
            || $connection->getDatabaseName() !== ':memory:') {
            throw new LogicException('Les tests nécessitent une base SQLite en mémoire.');
        }
    }

    protected function migrateDatabases(): void
    {
        $this->artisan('migrate', ['--database' => 'sqlite', '--no-interaction' => true])
            ->assertSuccessful();
    }
}
