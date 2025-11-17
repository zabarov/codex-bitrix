<?php
// Скопируйте этот файл в ваш проект как: local/phpunit/bootstrap.php

declare(strict_types=1);

$docRoot = realpath(__DIR__ . '/../../..');
if ($docRoot === false) {
    throw new RuntimeException('Cannot resolve DOCUMENT_ROOT for Bitrix.');
}
$_SERVER['DOCUMENT_ROOT'] = $docRoot;

// Подключаем ядро Bitrix
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

// Подключите автозагрузчики своих модулей/классов при необходимости.
