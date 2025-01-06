import { route } from 'ziggy-js';
export const authApi = {
  SETTING: route('v3.auth.setting-get'),
  LOGIN: route('v3.auth.login'),
  AUTH: route('v3.auth.auth'),
  REGISTER: route('v3.auth.register'),
  LOGOUT: route('v3.auth.logout'),
  SENDTOKEN: route('v3.auth.send-token'),
  ONBOARDING: route('v3.auth.onboarding'),
  PROFILE: route('core.user.api.client.v3.user.profile'),
  RETRIVEPASS: route('v3.auth.resetPassword'),
};
export const publicApi = {
  GETCITIES: route('core.location.city.getForSelect'),
  GETTASKSNUMBER: route('core.bpms.api.admin.v3.manual-bulk-action.count'),
};
export const uploadApi = (apiName, parameters) => {
  return route(apiName, parameters);
};
export const marketingApi = {
  GET_CAMPAIGN_SHORT_LINKS: (id) =>
    route('marketing.campaign.api.admin.v3.campaign.short-links', { id: id }),
};
export const salesflowApi = {
  GETPROFORMAFORMDATA: (mobile) =>
    route('salesflow.receivable.api.admin.v3.cart.suggested-items', {
      mobile: mobile,
    }),
  GETPROFORMAIndex: route('salesflow.receivable.api.admin.v3.cart.index'),
  CREATEINVOICE: route('salesflow.receivable.api.admin.v3.cart.store'),
};
