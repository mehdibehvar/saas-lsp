import './jss.js';
import './dashboard.js';
import '../../../node_modules/apexcharts/dist/apexcharts.js';
import './app/removeSnniper.js';
import './app/utilities/logout.js';

import './configs/select2-config.js';
import './configs/simplebar';

import './app/utilities/feature-add.js';
import { checkLogin } from './app/utilities/check-login.js';
import Cookies from 'js-cookie';

import.meta.glob(['../img/**', '../fonts/**']);

const token = Cookies.get('token');
if (token) {
    checkLogin.setIsLogin(true);
}


