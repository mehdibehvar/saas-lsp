
import { handleLogout } from './utilities/logout';
import { initCkeditor, initCkeditorMini, initCkeditorText } from '../plugins/ckeditor/ckeditor';
import { crmTasknitializeHandlers } from '../pages/crm-tasks';
import { initAllSelect2 } from '../configs/select2-config';
import { initDatepicker } from '../plugins/datepicker/datepicker';
import { initializeFaculty } from '../pages/lms/lms-add-faculty';
import { initCampaignList } from '../pages/campaign-list';
import { initializeListRowDropdown } from './dashboard/openClose-dropdown';
import { initPortfolio } from '../pages/portfolio-project-form';
import { initAccountingEdit } from '../pages/accounting-edit';
import { initDrawerSection } from './dashboard/drawer-section';
import { initAddFeature } from './utilities/feature-add';
import { initUpdateLiveForm } from './utilities/update-live-form';

export const callInitializers = () => {
    console.log(new Date().toLocaleString());
  ////put initializer functions here because vue app updates or rewrites the DOM
  if (!window.ckEditorInitialized) {
    initCkeditor();
    initCkeditorMini();
    initCkeditorText();
    window.ckEditorInitialized = true;
  }
  initAllSelect2();
  initDatepicker();
  crmTasknitializeHandlers();
  handleLogout();
  initializeFaculty();
  initCampaignList();
  initializeListRowDropdown();
  initPortfolio();
  initAccountingEdit();
  initDrawerSection();
  initAddFeature();
  initUpdateLiveForm();
};
