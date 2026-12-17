<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../functions.php';

final class DoubleMaxTest extends TestCase
{
    public function testReturnsFirstKeyForMaximumValue(): void
    {
        self::assertSame(['m' => 8, 'i' => 'second'], doublemax([
            'first' => 3,
            'second' => 8,
            'third' => 8,
        ]));
    }

    public function testRejectsNonArrayInput(): void
    {
        self::assertNull(doublemax('not an array'));
    }
}
