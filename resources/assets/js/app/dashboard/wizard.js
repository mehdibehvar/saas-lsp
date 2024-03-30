$(function(){
    $(document).on("click",".wizard-btn", function(){
        let wizard = $(this).closest('.wizard');
        let content = wizard.find('> .contents > .content');
        let jump = $(this).data('jump');
        let steps = wizard.find('.steps');
        let stepsCount = steps.find('.step').length;
        let activeStep = steps.find('.active');
        let stepIndex = activeStep.index();
        let btnNext = wizard.find($('.wizard-btn[data-jump=next]'));
        let btnPrev = wizard.find($('.wizard-btn[data-jump=prev]'));
        activeStep.removeClass('active');
        if(jump === 'next' && stepIndex >= 0){
            stepIndex++;
            activeStep.addClass('passed')
        }else if(jump === 'prev' && stepIndex > 0){
            stepIndex--;
            activeStep.removeClass('passed')
        }
        steps.find('.step').eq(stepIndex).addClass('active').removeClass('passed');
        content.find('> *').removeClass('active');
        content.find('> *').eq(stepIndex).addClass('active');
        if(stepsCount-1 === stepIndex){
            btnNext.prop('disabled', true);
        }else{
            btnNext.prop('disabled', false);
        }
        if(stepIndex === 0){
            btnPrev.prop('disabled', true);
        }else{
            btnPrev.prop('disabled', false);
        }
    });
    $(document).on("click",".wizard .steps .step", function(){
        let step = $(this);
        let wizard = step.closest('.wizard');
        let stepIndex = step.index();
        let steps = wizard.find('.steps');
        let content = wizard.find('> .contents > .content');
        let btnNext = wizard.find($('.wizard-btn[data-jump=next]'));
        let btnPrev = wizard.find($('.wizard-btn[data-jump=prev]'));

        steps.find('.step').removeClass('active').removeClass('passed')
        step.addClass('active');
        step.prevAll().addClass('passed');
        content.find('> *').removeClass('active');
        content.find('> *').eq(stepIndex).addClass('active');
        if(step.is(':first-child')){
            btnPrev.prop('disabled', true);
        }else{
            btnPrev.prop('disabled', false);
        }
        if(step.is(':last-child')){
            btnNext.prop('disabled', true);
        }else{
            btnNext.prop('disabled', false);
        }
    });
})
