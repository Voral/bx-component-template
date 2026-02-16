<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 * @var VasoftTemplate $component
 * @var CBitrixComponentTemplate $this
 * @var string $templateName
 * @var string $componentPath
 * @var string $templateFolder
 */

const VAS = true;

$this->setFrameMode(true);
/** @todo оформить шаблон */
?>
<h2>template.php</h2>
<pre>
    <?php print_r($arResult) ?>
</pre>
Text here...
<script type="text/javascript">
    BX.ready(function () {
        BX.VasoftComponentTemplate.init({
            signedParameters: '<?= $this->getComponent()->getSignedParameters() ?>',
            componentName: '<?= $this->getComponent()->getName() ?>'
        });
    })
</script>
<pre id="response">

</pre>