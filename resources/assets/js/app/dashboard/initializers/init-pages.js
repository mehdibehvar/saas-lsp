import { initCmsPost } from '../../../pages/cms/post-form';
import { uiKit } from '../../../pages/uikit';
import { initAccountingEdit } from '../../../pages/accounting-edit';
import { initializeFaculty } from '../../../pages/lms/lms-add-faculty';
import { initCampaignList } from '../../../pages/campaign-list';
import { initPortfolio } from '../../../pages/portfolio-project-form';
import { crmTasknitializeHandlers } from '../../../pages/crm-tasks';
import { initializeManualPage } from '../../../pages/crm-manual-task/main';
import { initLmsProductList } from '../../../pages/lms/lms-product-list';
import { initVideoPlayerHandler } from '../../../pages/video-player-handler';
import { initLmsProductScreen } from '../../../pages/lms-product-screen';
import { initVideJs } from '../../../configs/videojs';
import { initWorkflowVariableType } from '../../../pages/bpms/bpms-form';
import { initListRowSearch } from '../../../pages/bpms/bpms-setting';
import { initCertificationTemplate } from '../../../pages/lms/lms-cetification-template';

export const initPages = () => {
  ///crm
  crmTasknitializeHandlers();
  initializeManualPage();

  ///accounting
  initAccountingEdit(),
    ///cms
    initCmsPost();
  ///lms
  initializeFaculty();
  initLmsProductList();
  initVideoPlayerHandler();
  initLmsProductScreen();
  initVideJs();
  initCertificationTemplate();
  ///campaign
  initCampaignList();
  ///portfolio
  initPortfolio();
  ///bpms
  initWorkflowVariableType();
  initListRowSearch();

  //certificaion

  // uikit
  uiKit();
};
