<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) { return; }

use Bitrix\Main\Loader;

class PortfolioEquipmentCatalogComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        $this->arResult = ['ITEMS' => [], 'ERROR' => ''];
        $id = (int) ($this->arParams['IBLOCK_ID'] ?? 0);
        if ($id < 1 || !Loader::includeModule('iblock')) {
            $this->arResult['ERROR'] = 'Укажите ID инфоблока и проверьте наличие модуля iblock.';
        } else {
            $rows = CIBlockElement::GetList(
                ['ID' => 'ASC'],
                ['IBLOCK_ID' => $id, 'ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y', 'CHECK_PERMISSIONS' => 'Y', 'MIN_PERMISSION' => 'R'],
                false, ['nTopCount' => 20], ['ID', 'NAME']
            );
            while ($row = $rows->Fetch()) {
                $this->arResult['ITEMS'][] = ['ID' => (int) $row['ID'], 'NAME' => (string) $row['NAME']];
            }
        }
        $this->includeComponentTemplate();
    }
}
