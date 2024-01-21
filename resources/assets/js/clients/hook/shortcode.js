$ = window.jQuery || window.$
$(function() {
    let element = document.getElementsByTagName("BODY")[0],
        properties = window.getComputedStyle(element),
        fontFamily = properties.getPropertyValue('font-family'),
        fontSize = properties.getPropertyValue('font-size'),
        fontWeight = properties.getPropertyValue('font-weight'),
        lineHeight = properties.getPropertyValue('line-height'),
        color = properties.getPropertyValue('color'),
        borderRadius = properties.getPropertyValue('border-radius');

    let $head = $("head");
    let $headLinkLast = $head.find("link[rel='stylesheet']:last");
    let linkElement = "<style>" +
        ":root{" +
        "--ls-client-hook--t-text-ff:"+fontFamily+";" +
        "--ls-client-hook--t-text-fs:"+fontSize+";" +
        "--ls-client-hook--t-text-fw:"+fontWeight+";" +
        "--ls-client-hook--t-text-lh:"+lineHeight+";" +
        "--ls-client-hook--t-h2-ff:"+fontFamily+";" +
        "--ls-client-hook--t-h2-fs:calc("+fontSize+"*2.5);" +
        "--ls-client-hook--t-h2-fw:"+fontWeight+";" +
        "--ls-client-hook--t-h2-lh:calc("+lineHeight+"*2);" +
        "}" +
        "</style>";
    if ($headLinkLast.length){
        $headLinkLast.after(linkElement);
    }
    else {
        $head.append(linkElement);
    }
    let lsClientHookShortcode = $('.ls-client-hook-shortcode');
    let lsClientHookShortcodeDataSignal = lsClientHookShortcode.data('signal');


//Save Shortcode Signal for Views Statistics
    $.ajax({
        url: lsClientHookShortcodeDataSignal,
        type: 'POST'
    });
});

import './functions'

