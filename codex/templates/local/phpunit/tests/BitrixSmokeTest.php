<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Smoke-тест для проверки базовой инициализации Bitrix.
 */
final class BitrixSmokeTest extends TestCase
{
    /**
     * Проверяем, что Bitrix-пролог был подключён в bootstrap.
     *
     * @return void
     */
    public function testBitrixPrologIncluded(): void
    {
        $this->assertTrue(
            defined('B_PROLOG_INCLUDED'),
            'Константа B_PROLOG_INCLUDED не определена — проверь local/phpunit/bootstrap.php'
        );
    }
}