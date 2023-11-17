 $(function () {
       ///user refer
       let availableOwnersUrl = JSON.parse($('#users-refer-crm').data('json'));
       console.log(availableOwnersUrl);
       $('.users-refer').select2({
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