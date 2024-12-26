import { initEditCmsPost } from '../pages/cms/form-edit-post';
import { initAccountingEdit } from '../pages/accounting-edit';
import { initializeFaculty } from '../pages/lms/lms-add-faculty';
import { initCampaignList } from '../pages/campaign-list';
import { initPortfolio } from '../pages/portfolio-project-form';
import { crmTasknitializeHandlers } from '../pages/crm-tasks';
import { initializeManualPage } from '../pages/crm-manual-task/main';
import initStickyActionDisplay from './dashboard/stickyAction-display';

export const initPages = () => {
  // utilities
  initStickyActionDisplay();

  ///crm
  crmTasknitializeHandlers();
  initializeManualPage();

  ///accounting
  initAccountingEdit(),
    ///cms
    initEditCmsPost();
  ///lms
  initializeFaculty();
  ///campaign
  initCampaignList();
  ///portfolio
  initPortfolio();
};
