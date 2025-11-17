<?php
// Пример страницы login.php (скопируйте в корень проекта) для подключения компонента авторизации.
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
$APPLICATION->SetTitle('Login');

$APPLICATION->IncludeComponent('myproject:auth.login', '', [
    // параметры компонента при необходимости
]);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
