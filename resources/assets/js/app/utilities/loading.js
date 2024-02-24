export const startLoading=(element,className="spinner-left")=>{
    element.addClass(className)
}
export const endLoading=(element,className="spinner-left")=>{
    element.removeClass(className)
}