$(function() {
    let
        elementBody = document.getElementsByTagName("BODY")[0],
        propertiesBody = window.getComputedStyle(elementBody),
        fontFamily = propertiesBody.getPropertyValue('font-family'),
        colorSecondary = propertiesBody.getPropertyValue('color'),
        colorPrimary = propertiesBody.getPropertyValue('--primary')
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
        "}" +
        "</style>";
    if ($headLinkLast.length){
        $headLinkLast.after(linkElement);
    }
    else {
        $head.append(linkElement);
    }
})
