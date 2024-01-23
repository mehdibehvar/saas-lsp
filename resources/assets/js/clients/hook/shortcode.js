$ = window.jQuery || window.$
$(function() {
    let
        elementBody = document.getElementsByTagName("BODY")[0],
        propertiesBody = window.getComputedStyle(elementBody),
        fontFamily = propertiesBody.getPropertyValue('font-family'),
        colorSecondary = propertiesBody.getPropertyValue('color'),
        colorPrimary = propertiesBody.getPropertyValue('--primary')
        // ,
        // fontSize = properties.getPropertyValue('font-size'),
        // fontWeight = properties.getPropertyValue('font-weight'),
        // lineHeight = properties.getPropertyValue('line-height')
    ;
    if (colorPrimary === ''){
        colorPrimary = propertiesBody.getPropertyValue('--primary-100');
        if (colorPrimary === ''){
            colorPrimary = '#1273EB'
        }
    }
    if(colorSecondary === ''){
        colorSecondary = '#08192B'
    }

    let $head = $("head");
    let $headLinkLast = $head.find("link[rel='stylesheet']:last");
    let linkElement = "<style>" +
        ":root{" +
        "--ls-client-hook--t-text-ff:"+fontFamily+";" +
        "--ls-client-hook--color-secondary: "+colorSecondary+";" +
        "--ls-client-hook--color-primary:"+colorPrimary+";" +
        // "--ls-client-hook--t-text-fs:"+fontSize+";" +
        // "--ls-client-hook--t-text-fw:"+fontWeight+";" +
        // "--ls-client-hook--t-text-lh:"+lineHeight+";" +
        // "--ls-client-hook--t-h2-ff:"+fontFamily+";" +
        // "--ls-client-hook--t-h2-fs:calc("+fontSize+"*2.5);" +
        // "--ls-client-hook--t-h2-fw:"+fontWeight+";" +
        // "--ls-client-hook--t-h2-lh:calc("+lineHeight+"*2);" +
        "}" +
        "</style>";
    if ($headLinkLast.length){
        $headLinkLast.after(linkElement);
    }
    else {
        $head.append(linkElement);
    }
});

import './functions'

