import { route } from 'ziggy-js';
export const authApi={
    SETTING:route('v3.auth.setting-get'),
    LOGIN:route('v3.auth.login'),
    AUTH:route('v3.auth.auth'),
    REGISTER:route('v3.auth.register'),
    LOGOUT:route('v3.auth.logout'),
    SENDTOKEN:route('v3.auth.send-token'),
    ONBOARDING: route('v3.auth.onboarding'),
    PROFILE: route('user.profile'),
}
export const publicApi={
    GETCITIES:route('core.location.city.getForSelect')
}