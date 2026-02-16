<?php
/**
 * @noinspection AutoloadingIssuesInspection
 */

use Bitrix\Main\Application;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Error;
use Bitrix\Main\Errorable;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\LoaderException;
use Bitrix\Main\SystemException;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/**
 * @todo если нет необходимости в контроллерах убрать имплементацию интерфейсов Controllerable, Errorable
 */
class VasoftTemplate extends CBitrixComponent
    implements Controllerable, Errorable
{
    private const DEFAULT_CACHE_TIME = 86400;
    private const VERSION = '1.1';
    private const CACHE_DIR = '/Vasoft/VasoftComponentTemplate';
    private string $templatePage = 'template';

    /** @todo если нет необходимости в контроллерах */
    /** @var ErrorCollection */
    protected ErrorCollection $errorCollection;


    /**
     * @param $arParams
     * @return array
     * @noinspection ReturnTypeCanBeDeclaredInspection
     * @noinspection PhpMissingReturnTypeInspection
     */
    public function onPrepareComponentParams($arParams)
    {
        /** @todo обработать параметры необходимые для работы компонента */
        $this->errorCollection = new ErrorCollection();
        $arParams['CACHE_TIME'] = (int)($arParams['CACHE_TIME'] ?? self::DEFAULT_CACHE_TIME);
        $arParams['SAMPLE_PARAM'] = $arParams['SAMPLE_PARAM'] ?? '';
        $arParams['SAMPLE_PARAM_LIST'] = $arParams['SAMPLE_PARAM'] && is_array($arParams['SAMPLE_PARAM_LIST'])
            ? $arParams['SAMPLE_PARAM_LIST'] : [];
        return $arParams;
    }

    protected function listKeysSignedParameters()
    {
        /** @todo перечислить имена параметров, которые нужно использовать в аякс-действиях */
        return [
            'SAMPLE_PARAM'
        ];
    }

    private function formatResult(): void
    {
        /** @todo подготовить массив для шаблона */
        $this->arResult = [
            'date' => date('Y-m-d h:i:s'),
            'SAMPLE' => '123'
        ];
    }

    public function executeComponent()
    {
        /** @todo убрать вызовы методов не требующихся по логике пкомпонента */
        try {
            $this->processRequest();
            if (!$this->checkModules()) {
                return;
            }
            if ($this->extractDataFromCache()) {
                $this->prepareData();
                $this->formatResult();
                $this->setResultCacheKeys(['SAMPLE']);
                $this->setTags();
                $this->includeComponentTemplate($this->templatePage);
                $this->putDataToCache();
            }
        } catch (SystemException | LoaderException $e) {
            $this->abortDataCache();
            /** @todo принять решение по поведению в случае ошибок */
            ShowError($e->getMessage());
        }
    }

    public function setTags(): void
    {
        /**
         * @todo выполнить привязку к тегирвоанному кешу на основании данных
         * в качестве примера к кешу инфоблока с ИД = 1
         */
        if (defined('BX_COMP_MANAGED_CACHE')) {
            $taggedCache = Application::getInstance()->getTaggedCache();
            $taggedCache->registerTag('iblock_id_10');
        }
    }


    private function prepareData(): void
    {
        /** @todo подготовка данных для последующего формирования результирующего массива */
    }

    private function processRequest(): void
    {
        /** @todo обработка параметров запроса */
    }

    protected function extractDataFromCache(): bool
    {
        if ($this->arParams['CACHE_TIME'] === 0) {
            return true;
        }
        return $this->startResultCache(
            $this->arParams['CACHE_TIME'],
            $this->getAdditionalCacheId(),
            '/' . $this->getSiteId() . self::CACHE_DIR
        );
    }


    protected function putDataToCache(): void
    {
        $this->endResultCache();
    }

    protected function abortDataCache(): void
    {
        $this->abortResultCache();
    }


    /**
     * @return bool
     * @throws LoaderException
     */
    private function checkModules(): bool
    {
        /**
         * @todo подключить необходимые модули. Вернуть false или выбросить исключение в
         * случае недоступности модуля в зависимости от логики
         */

        return \Bitrix\Main\Loader::includeModule('iblock');
    }

    private function getAdditionalCacheId(): string
    {
        /** @todo обеспечить необходимую уникальность идентификатора кеша */
        return self::VERSION;
    }

    /**
     * @return array
     * @noinspection ReturnTypeCanBeDeclaredInspection
     */
    public function configureActions()
    {
        /**
         * @todo настроить фильтры действий или убрать метод при отсутствии необходимости
         */
        return [
            'test' => [],
            'error' => [
                '-prefilters' => [
                    ActionFilter\Authentication::class,
                ],
            ]
        ];
    }

    /**
     * @return array|Error[]
     * @noinspection ReturnTypeCanBeDeclaredInspection
     * @noinspection PhpMissingReturnTypeInspection
     * @todo убрать метод при отсутствии необходимости
     */
    public function getErrors()
    {
        return $this->errorCollection->toArray();
    }

    /**
     * @param string $code
     * @return Error|null
     * @noinspection ReturnTypeCanBeDeclaredInspection
     * @noinspection PhpMissingReturnTypeInspection
     * @todo убрать метод при отсутствии необходимости
     */
    public function getErrorByCode($code)
    {
        return $this->errorCollection->getErrorByCode($code);
    }

    /**
     * @throws Exception
     * @todo убрать метод
     */
    public function errorAction(): array
    {
        $this->errorCollection[] = new Error('Some error ...');
        return ['params' => $this->arParams];
    }

    /**
     * @throws Exception
     * @todo убрать метод
     */
    public function testAction(int $id): array
    {
        return ['date' => date('Y-m-d H:i:s'), 'sentId' => $id];
    }

}

