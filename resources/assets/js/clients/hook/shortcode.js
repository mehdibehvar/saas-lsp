var element = document.getElementsByTagName("BODY")[0],
    style = window.getComputedStyle(element),
    fontFamily = style.getPropertyValue('font-family'),
    fontSize = style.getPropertyValue('font-size'),
    fontWeight = style.getPropertyValue('font-weight'),
    color = style.getPropertyValue('color'),
    borderRadius = style.getPropertyValue('border-radius');
console.log('fontFamily:'+fontFamily)
console.log('fontSize:'+fontSize)
console.log('fontWeight:'+fontWeight)
console.log('color:'+color)
console.log('borderRadius:'+borderRadius)
