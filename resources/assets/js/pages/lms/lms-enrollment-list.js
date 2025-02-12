const toggleButton = (data) => {
    let tag = $(data.tag).find("input[name='is_active']:checked");
    let id = tag.attr('data-id')
    let isActive = tag.val()
    $(".active-toggle-"+id).prop('checked', isActive == 1);
};

window.toggleButton = toggleButton;
