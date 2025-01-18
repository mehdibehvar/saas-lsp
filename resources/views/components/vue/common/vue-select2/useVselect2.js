import { ref } from 'vue';

export const useVSelect2 = () => {
  const optionsList = ref([]);

  const vSelect2Templates = {
    default:{
        selection: undefined,
        template: undefined,

    },
    withIcon: {
      selection: (result) => { 
               
        if (!result.id) return result.text; // Ensure placeholder works
        return `
          <div class='select2-selection with-icon'>
               <img
          src="${result.icon?.url}"
          alt=""
          style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;"
        />
            <span class='title'>${result.text}</span>
          </div>`;
      },
      template: (result) => {
        if (!result.id) return result.text; // Ensure placeholder works
        return `
          <div class='select2-template with-icon'>
         <img
          src="${result.icon?.url}"
          alt=""
          style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;"
        />            <span class='title'>${result.text}</span>
          </div>`;
      },
    },
  };

  const proccessResult = (data, dataPath) => {
    optionsList.value = dataPath
      ? data[dataPath]
      : data.data.terms
        ? data.data.terms
        : data.data.data.data;
     const results={
        results: optionsList.value.map((item) => ({
          id: item.id,
          text: item.title,
          icon: item.icon_multi_color ? item.icon_multi_color : null,
        })),
      }
      
    return results;
  };

  return {
    proccessResult,
    optionsList,
    vSelect2Templates,
  };
};
