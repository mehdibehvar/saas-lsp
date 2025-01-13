import { initSimpleBar } from '../../../configs/simplebar';
import { initMobileNormalizer } from '../../input-search-normalizer';
import { pointSlider } from '../../utilities/common';
import initStickyActionDisplay from '../stickyAction-display';
import { initJsRedirect } from '../js-redirect';
import { initFilterBtn } from '../toggle-filterClass';
import { initCardTable } from '../card-table';
import { initSlplayer } from '../slplayer';
import { initLisRow } from '../lis-row';
import {
  initFormCheckBox,
  initInPlayDisplayForm,
} from '../in-play-display-form';
export const initCommon = () => {
  initStickyActionDisplay();
  pointSlider();
  initSimpleBar();
  initMobileNormalizer();
  initJsRedirect();
  initFilterBtn();
  initCardTable();
  initSlplayer();
  initLisRow();
  initInPlayDisplayForm();
  initFormCheckBox();
};
