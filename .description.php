<?php
/**
 * @author Воробьев Александр
 * @version 1.0.0
 * @package vasoft.template
 * @see https://dev.1c-bitrix.ru/learning/course/index.php?COURSE_ID=43&LESSON_ID=2828&LESSON_PATH=3913.4565.2828
 * Стандартные группы первого уровня палитры компонентов
 *  - content - контент
 *  - service - сервисы
 *  - communication - общение
 *  - e-store - магазин
 *  - utility - служебные
 *  Если ключ "PATH" не задан, то компонент не будет присутствовать в визуальном редакторе;
 */

use Bitrix\Main\Localization\Loc;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);
/** @todo выполнить конфигурацию */
$arComponentDescription = [
    "NAME" => Loc::getMessage("COMPONENT_TEMPLATE_NAME"),
    "DESCRIPTION" => Loc::getMessage("COMPONENT_TEMPLATE_DESCRIPTION"),
    'ICON' => '',
    "SORT" => 20,
    "CACHE_PATH" => "Y",
    "PATH" => [
        "ID" => "vasoft_template",
        'NAME' => Loc::getMessage("COMPONENT_TEMPLATE_PALETTE_GROUP"),
        "CHILD" => [
            "ID" => "SecondLevelExample",
            "NAME" => 'SecondLevelExample'
        ]
    ],
    "COMPLEX" => "N",
];
