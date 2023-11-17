 $(function () {
       ///user refer
    //    data-json="{{ @json_encode( route('bpms.workflow.task.available.owners', $workflow->id) )}}"
    //    let availableOwnersUrl = JSON.parse($('#users-refer-crm').data('json'));
       console.log('availableOwnersUrl');
       $('select.users-refer').select2({
           ajax: {
               url: availableOwnersUrl,
               dataType: 'json',
               data: function (params) {
                   return {
                       s: params.term,
                   };
               },
               processResults: function (data) {
                   let results = data.data.data.map(item => {
                       return {
                           id: item.id,
                           text: item.display_name,
                       };
                   });
                   console.log(availableOwnersUrl);
                   return {
                       results: results,
                   };
               }
           }
       });
 })