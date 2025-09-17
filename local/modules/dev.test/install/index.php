<?

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Config\Option;
use Bitrix\Main\EventManager;
use Bitrix\Main\Application;
use Bitrix\Main\IO\Directory;
use Bitrix\Main\Loader;
use Bitrix\Highloadblock as HL;
use Bitrix\Main\Entity;
Loc::loadMessages(__FILE__);

class dev_test extends CModule {
    public function __construct() {

        if (file_exists(__DIR__ . "/version.php")) {

            $arModuleVersion = array();

            include_once(__DIR__ . "/version.php");

            $this->MODULE_ID = str_replace("_", ".", get_class($this));
            $this->MODULE_VERSION = $arModuleVersion["VERSION"];
            $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
            $this->MODULE_NAME = Loc::getMessage("CORE_MODULE");
            $this->MODULE_DESCRIPTION = Loc::getMessage("CORE_DESCRIPTION");
            $this->PARTNER_NAME = Loc::getMessage("CORE_PARTNER_NAME");
            $this->PARTNER_URI = Loc::getMessage("CORE_PARTNER_URI");
        }

    }


    public function DoInstall()
    {
        RegisterModule($this->MODULE_ID);
        $this->InstallEvents();
        $this->InstallDB();

    }

    public function DoUninstall()
    {
        $this->UnInstallEvents();
        $this->UnInstallDB();
        UnRegisterModule($this->MODULE_ID);
    }

    public function InstallFiles() {
        return false;
    }

    public function UnInstallFiles(){
        return false;
    }

    public function InstallDB()
    {
        Loader::includeModule('highloadblock');

        $result = HL\HighloadBlockTable::add([
            'NAME'       => 'OrdersLog',
            'TABLE_NAME' => 'orders_log',
        ]);

        if ($result->isSuccess()) {
            $hlId = $result->getId();

            $userTypeEntity = new CUserTypeEntity();

            // ID заказа
            $userTypeEntity->Add([
                'ENTITY_ID' => 'HLBLOCK_' . $hlId,
                'FIELD_NAME' => 'UF_ORDER_ID',
                'USER_TYPE_ID' => 'integer',
                'MANDATORY' => 'Y',
                'EDIT_FORM_LABEL' => ['ru' => 'ID заказа'],
                'LIST_COLUMN_LABEL' => ['ru' => 'ID заказа'],
            ]);

            // Действие
            $userTypeEntity->Add([
                'ENTITY_ID' => 'HLBLOCK_' . $hlId,
                'FIELD_NAME' => 'UF_ACTION',
                'USER_TYPE_ID' => 'string',
                'MANDATORY' => 'Y',
                'EDIT_FORM_LABEL' => ['ru' => 'Действие'],
                'LIST_COLUMN_LABEL' => ['ru' => 'Действие'],
            ]);

            // Дата
            $userTypeEntity->Add([
                'ENTITY_ID' => 'HLBLOCK_' . $hlId,
                'FIELD_NAME' => 'UF_DATE',
                'USER_TYPE_ID' => 'datetime',
                'MANDATORY' => 'Y',
                'EDIT_FORM_LABEL' => ['ru' => 'Дата'],
                'LIST_COLUMN_LABEL' => ['ru' => 'Дата'],
            ]);
        }
    }


    public function UnInstallDB()
    {
        Loader::includeModule('highloadblock');
        $res = HL\HighloadBlockTable::getList(['filter' => ['=NAME' => 'OrdersLog']]);
        if ($hlblock = $res->fetch()) {
            HL\HighloadBlockTable::delete($hlblock['ID']);
        }
    }


    public function InstallEvents()
    {
        RegisterModuleDependences(
            'sale',
            'OnSaleOrderSaved',
            $this->MODULE_ID,
            '\Dev\Test\EventHandlers\OrderHandler',
            'onOrderAdd'
        );
    }

    public function UnInstallEvents()
    {
        UnRegisterModuleDependences(
            'sale',
            'OnSaleOrderSaved',
            $this->MODULE_ID,
            '\Dev\Test\EventHandlers\OrderHandler',
            'onOrderAdd'
        );
    }

}