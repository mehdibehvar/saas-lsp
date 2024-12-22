import { initEditCmsPost } from '../pages/cms/form-edit-post';
import { initAccountingEdit } from '../pages/accounting-edit';
import { initializeFaculty } from '../pages/lms/lms-add-faculty';
import { initCampaignList } from '../pages/campaign-list';
import { initPortfolio } from '../pages/portfolio-project-form';
import { crmTasknitializeHandlers } from '../pages/crm-tasks';

export const initPages = () => {
  ///crm
  crmTasknitializeHandlers();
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
