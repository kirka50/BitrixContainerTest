<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

use Bitrix\Highloadblock as HL;
use Bitrix\Main\Loader;

Loader::includeModule('highloadblock');

$hlBlock = HL\HighloadBlockTable::getList([
    'filter' => ['=NAME' => 'OrdersLog']
])->fetch();

if ($hlBlock) {
    $entity = HL\HighloadBlockTable::compileEntity($hlBlock);
    $entityClass = $entity->getDataClass();

    $records = $entityClass::getList([
        'select' => ['UF_ACTION', 'CNT'],
        'runtime' => [
            new \Bitrix\Main\Entity\ExpressionField('CNT', 'COUNT(*)')
        ],
        'group' => ['UF_ACTION']
    ]);

    echo "Статистика действий:\n";
    echo "====================\n";
    while ($record = $records->fetch()) {
        echo "{$record['UF_ACTION']}: {$record['CNT']} записей\n";
    }
} else {
    echo "HL-блок OrdersLog не найден!\n";
}