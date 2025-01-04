import { handleLogout } from '../../utilities/logout';
import {
  initCkeditor,
  initCkeditorMini,
  initCkeditorText,
} from '../../../plugins/ckeditor/ckeditor';
import { initAllSelect2 } from '../../../configs/select2-config';
import { initDatepicker } from '../../../plugins/datepicker/datepicker';
import { initializeListRowDropdown } from '../openClose-dropdown';
import { initDrawerSection } from '../drawer-section';
import { initAddFeature } from '../../utilities/feature-add';
import { initUpdateLiveForm } from '../../utilities/update-form/update-live-form';
import { initPages } from './init-pages';
import { initSortable } from '../sortable';
import { initCommon } from './common';

export const callInitializers = async () => {
  console.log(new Date());
  
  // Check if CKEditor is initialized
  if (!window.ckEditorInitialized) {
    try {
      await Promise.all([
        initCkeditor(),
        initCkeditorMini(),
        initCkeditorText(),
      ]);
      window.ckEditorInitialized = true;
    } catch (error) {
      console.error('Error initializing CKEditor:', error);
    }
  }

  try {
    await Promise.all([
      initCommon(),
      initAllSelect2(),
      initDatepicker(),
      initSortable(),
      handleLogout(),
      initializeListRowDropdown(),
      initDrawerSection(),
      initAddFeature(),
      initUpdateLiveForm(),
      initPages(),
    ]);
  } catch (error) {
    console.error('Error during initialization:', error);
  }
};
