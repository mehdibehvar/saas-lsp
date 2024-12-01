$ = window.jQuery || window.$;

import {
  toFaNumber as toFaNumberI,
  toEnNumber as toEnNumberI,
} from './app/number-formatters.js';
import { Utils as UtilsI } from './app/utils.js';
import { GalleryUtils } from './app/gallery-utils.js';
import { addClass, removeClass, toggleClass } from './app/class-helpers.js';
import { setQueryParam } from './app/utilities/query-params';
import { startDisableTimer } from './app/utilities/btn-disable-timer.js';
import { showModalWithIframe } from './app/utilities/show-modal-with-iframe.js';

import './app/randoms.js';

import './app/dd.js';

import './app/form-inputs.js';

import './app/coupon.js';

import './app/inline-search.js';

import './app/ajax-form.js';


import './app/tooltiper.js';

import './app/uploader.js';

import './app/class-helpers.js';

import './app/cookie.js';

import './app/toast.js';

import './app/slug.js';

import './app/otp.js';

import './app/gallery-utils.js';

import './app/ajaxt-requests.js';

import './app/themes.js';

import './app/according.js';

import './app/gallery.js';

import './app/modals.js';

import './app/inline-edit.js';

import './app/tabs.js';

import './app/drop-down.js';

import './app/countdown.js';

import './app/circle-countdown.js';

import './app/fooer.js';

import './app/text-copy.js';

import './app/custom-nestable.js';

import './app/utilities/video-drm-text';

import './app/utilities/message-listener.js';

import './app/input-color.js';

/////utilities
import './app/utilities/otp-paste-event.js';
import './app/utilities/prevent-lazy-loading.js';
import './app/input-search-normalizer.js';

// attach needed methods to global scope
window.toFaNumber = toFaNumberI;
window.toEnNumber = toEnNumberI;
window.Utils = UtilsI;
window.GalleryUtils = GalleryUtils;
window.toggleClass = toggleClass;
window.setQueryParam = setQueryParam;
window.startDisableTimer = startDisableTimer;
window.showModalWithIframe = showModalWithIframe;
