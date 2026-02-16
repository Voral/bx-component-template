(function (window) {
    // @todo реализовать логику необходимую только для данного шаблона компонента или удалить файл
    'use strict';
    let VasoftComponentTemplate = BX.namespace('VasoftComponentTemplate');
    VasoftComponentTemplate.responseLog = document.getElementById('response');
    VasoftComponentTemplate.log = function (title, data) {
        VasoftComponentTemplate.responseLog.innerHTML += title + '\n';
        VasoftComponentTemplate.responseLog.innerHTML += JSON.stringify(data, null, 2);
    }
    VasoftComponentTemplate.init = function (options) {
        BX.ajax.runComponentAction(options.componentName, 'test', {
            mode: 'class',
            signedParameters: options.signedParameters,
            data: {id: 10}
        }).then(function (response) {
            VasoftComponentTemplate.log('OK', response.data);
        }).catch(function (response) {
            VasoftComponentTemplate.log('Authorized?', response.data);
        });
        BX.ajax.runComponentAction(options.componentName, 'error', {
            mode: 'class',
            signedParameters: options.signedParameters,
            data: {id: 10}
        }).catch(function (response) {
            VasoftComponentTemplate.log('Error', response.data);
        });
    }
})(window);