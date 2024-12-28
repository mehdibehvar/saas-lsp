import Sortable from 'sortablejs';
import { post } from '@assets/js/app/utilities/httpClient/httpClient';
import { toastSuccessMessage } from '../utilities/v3-successHandler';
import { toastErrorMessages } from '../utilities/v3-errorHandler';

const handleSort = async (evt) => {
  const itemEl = evt.item; // dragged HTMLElement
  const route = itemEl.dataset.route;

  if (route) {
    try {
      // Get the new index based on dataset.order
      const newIndex = Array.from(evt.to.children).indexOf(itemEl) + 1;

      const response = await post(route, {
        id: itemEl.dataset.id,
        newIndex: newIndex,
        oldIndex: parseInt(itemEl.dataset.order, 10),
      });

      if (response.status === true) {
        toastSuccessMessage(response);
      } else {
        toastErrorMessages(response);
      }

      // Update the dataset.order for the moved item
      itemEl.dataset.order = newIndex;

      // Update the displayed order in the span with class item-order
      const orderSpan = itemEl.querySelector('.item-order');
      if (orderSpan) {
        orderSpan.textContent = newIndex;
      }

      // Adjust the order of all items between the old and new positions
      const startIndex = Math.min(evt.oldIndex, newIndex - 1);
      const endIndex = Math.max(evt.oldIndex, newIndex - 1);
      for (let i = startIndex; i <= endIndex; i++) {
        const sibling = evt.to.children[i];
        sibling.dataset.order = i + 1;
        const siblingOrderSpan = sibling.querySelector('.item-order');
        if (siblingOrderSpan) {
          siblingOrderSpan.textContent = i + 1;
        }
      }

    } catch (error) {
      console.error(error);
    }
  } else {
    console.error('data-route is not defined', evt.from);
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