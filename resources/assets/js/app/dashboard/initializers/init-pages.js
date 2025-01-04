import { initEditCmsPost } from '../../../pages/cms/form-edit-post';
import { initAccountingEdit } from '../../../pages/accounting-edit';
import { initializeFaculty } from '../../../pages/lms/lms-add-faculty';
import { initCampaignList } from '../../../pages/campaign-list';
import { initPortfolio } from '../../../pages/portfolio-project-form';
import { crmTasknitializeHandlers } from '../../../pages/crm-tasks';
import { initializeManualPage } from '../../../pages/crm-manual-task/main';
import {initLmsProductList} from "../../../pages/lms/lms-product-list";

export const initPages = () => {
  ///crm
  crmTasknitializeHandlers();
  initializeManualPage();

  ///accounting
  initAccountingEdit(),
    ///cms
    initEditCmsPost();
  ///lms
  initializeFaculty();
  initLmsProductList();
  ///campaign
  initCampaignList();
  ///portfolio
  initPortfolio();
};
