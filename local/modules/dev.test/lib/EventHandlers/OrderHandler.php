<?php
namespace Dev\Test\EventHandlers;

use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Loader;
use Bitrix\Sale\Order;

class OrderHandler
{
    public static function onOrderAdd(Order $obOrder)
    {
        if (!$obOrder) {
            return;
        }

        $orderId = $obOrder->getId();

        Loader::includeModule("highloadblock");
        $hlblock = HighloadBlockTable::getList(['filter' => ['=NAME' => 'OrdersLog']])->fetch();
        if (!$hlblock) {
            return;
        }

        $entity = HighloadBlockTable::compileEntity($hlblock);
        $entityClass = $entity->getDataClass();

        $entityClass::add([
            'UF_ORDER_ID' => $orderId,
            'UF_ACTION'   => 'CREATE',
            'UF_DATE'     => new \Bitrix\Main\Type\DateTime(),
        ]);
    }
}
