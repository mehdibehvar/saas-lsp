import Sortable from 'sortablejs';
import { post } from '@assets/js/app/utilities/httpClient/httpClient';
import { toastSuccessMessage } from '../utilities/v3-successHandler';
import { toastErrorMessages } from '../utilities/v3-errorHandler';
const handleSort = async (evt) => {
  const itemEl = evt.item; // dragged HTMLElement
  evt.to; // target list
  evt.from; // previous list
  evt.oldIndex; // element's old index within old parent
  evt.newIndex; // element's new index within new parent
  const route = evt.from.dataset.route;
  if (route) {
    try {
      const response = await post(route, {
        id: itemEl.dataset.id,
        newIndex: evt.newIndex,
        oldIndex: evt.oldIndex,
      });
      if (response.status === true) {
        toastSuccessMessage(response);
      } else {
        toastErrorMessages(response);
      }
    } catch (error) {
      log.error(error);
    }
  }else{
    console.error('data-route is not defined',evt.from);
  }
};
export const initSortable = () => {
  const sortableElements = $('.sortable-items');
  if (sortableElements) {
    sortableElements.each((i, el) => {
      new Sortable.create(el, {
        onEnd: (evt) => handleSort(evt),
      });
    });
    return; 
  }
};
