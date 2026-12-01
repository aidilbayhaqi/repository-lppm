<?php

namespace Tests\Unit;

use App\Support\LikePattern;
use PHPUnit\Framework\TestCase;

class LikePatternTest extends TestCase
{
    public function test_wildcards_and_escape_character_are_escaped(): void
    {
        $this->assertSame('100!% data!_desa!!', LikePattern::escape('100% data_desa!'));
    }

    public function test_contains_and_starts_with_wrap_escaped_input(): void
    {
        $this->assertSame('%a!%b%', LikePattern::contains('a%b'));
        $this->assertSame('a!_b%', LikePattern::startsWith('a_b'));
    }
}
