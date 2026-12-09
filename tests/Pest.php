<?php

declare(strict_types=1);

use Foxws\Terminal\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(TestCase::class)->in(__DIR__);

uses(RefreshDatabase::class)->in('Feature');
