<?php
/**
 * @author Воробьев Александр
 * @version 1.0.0
 * @package vasoft.template
 * @see https://dev.1c-bitrix.ru/learning/course/index.php?COURSE_ID=43&LESSON_ID=2132&LESSON_PATH=3913.4565.2132
 * Стандартные группы:
 * - BASE    100    Основные параметры
 * - DATA_SOURCE    200    Источник данных
 * - VISUAL    300    Настройки внешнего вида
 * - USER_CONSENT    350    Согласие пользователя
 * - URL_TEMPLATES    400    Шаблоны ссылок
 * - SEF_MODE    500    Управление адресами страниц
 * - AJAX_SETTINGS    550    Управление режимом AJAX
 * - CACHE_SETTINGS    600    Настройки кеширования
 * - ADDITIONAL_SETTINGS    700    Дополнительные настройки
 */
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use \Bitrix\Main\Localization\Loc;

Loc::loadLanguageFile(__FILE__);
/** @todo выполнить конфигурацию */
$arComponentParameters = [
    'GROUPS' => [
        'SAMPLE_GROUP' => [
            'NAME' => Loc::getMessage('COMPONENT_TEMPLATE_GROUP_NAME'),
            'SORT' => 10
        ]
    ],
    'PARAMETERS' => [
        'CACHE_TIME' => [ // При добавлении этого параметра в форме отображается настройка кеширования
            'DEFAULT' => 86400,
        ],
        'SAMPLE_PARAM' => [
            'PARENT' => 'SAMPLE_GROUP',  // если нет - ставится ADDITIONAL_SETTINGS
            'NAME' => Loc::getMessage("COMPONENT_TEMPLATE_PROP_STRING"), // название параметра
            'TYPE' => 'STRING', // тип элемента управления, в котором будет устанавливаться параметр
            'VALUE' => '',
            'REFRESH' => 'N', // перегружать настройки или нет после выбора (N/Y)
            'MULTIPLE' => 'N', // одиночное/множественное значение (N/Y)
            'VALUES' => [], // массив значений для списка (TYPE = LIST)
            'ADDITIONAL_VALUES' => 'Y',// показывать поле для значений, вводимых вручную (Y/N)
            'SIZE' => 1,// число строк для списка (если нужен не выпадающий список),
            'DEFAULT' => 'Default',// значение по умолчанию
            'COLS' => 30//ширина поля в символах
        ],
        'SAMPLE_PARAM_LIST' => [
            'PARENT' => 'SAMPLE_GROUP',  // если нет - ставится ADDITIONAL_SETTINGS
            'NAME' => Loc::getMessage("COMPONENT_TEMPLATE_PROP_LIST"), // название параметра
            'TYPE' => 'LIST', // тип элемента управления, в котором будет устанавливаться параметр
            'VALUE' => '',
            'REFRESH' => 'N', // перегружать настройки или нет после выбора (N/Y)
            'MULTIPLE' => 'N', // одиночное/множественное значение (N/Y)
            'VALUES' => [
                'VAL1' => 'Value 1',
                'VAL2' => 'Value 2',
            ], // массив значений для списка (TYPE = LIST)
            'ADDITIONAL_VALUES' => 'N',// показывать поле для значений, вводимых вручную (Y/N)
            'SIZE' => 1,// число строк для списка (если нужен не выпадающий список),
            'DEFAULT' => 'Default',// значение по умолчанию
            'COLS' => 30//ширина поля в символах
        ],
    ]
];
