<?php
use Bitrix\Main\Loader;
use Bitrix\Sale\Order;

require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

Loader::includeModule("sale");
Loader::includeModule("catalog");

global $USER;
if (!$USER->IsAuthorized()) {
    $USER->Authorize(1); // авторизуем под админом
}

// Создание заказа
$order = Order::create(SITE_ID, $USER->GetID() ?: 1);
$order->setPersonTypeId(1); // тип плательщика (обычно 1 - физ. лицо)
$order->setField('CURRENCY', 'RUB');

// Добавим товар
$basket = \Bitrix\Sale\Basket::create(SITE_ID);
$item = $basket->createItem('catalog', 1); // товар с ID=1 (проверь, что есть такой в каталоге)
$item->setFields([
    'QUANTITY' => 1,
    'PRICE'    => 100,
    'CURRENCY' => 'RUB',
]);
$order->setBasket($basket);

// Сохраняем заказ (тут и сработает событие)
$result = $order->save();

if (!$result->isSuccess()) {
    echo "Ошибки при создании заказа:\n";
    print_r($result->getErrorMessages());
} else {
    echo "Заказ создан, ID: " . $order->getId() . "\n";
}
