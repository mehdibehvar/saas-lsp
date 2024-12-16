import { marketingApi } from '../app/utilities/apiPath.js';
import { get } from '../app/utilities/httpClient/httpClient';
import { toast } from '../app/toast';

export const initCampaignList = () => {
        const campaignRows = $('.list-row[data-campaign-id]');

         campaignRows && campaignRows.each(function () {
          const row = $(this);
          const campaignId = row.data('campaign-id');
          const detailsElement = row.find('.footer.details');
          const loader = row.find('.loader');
          const isLoadingDiv = row.find('.is-loading');
          isLoadingDiv.css('display', 'none');

          const toggleDetails = async function () {

            if (detailsElement.css('display') === 'none') {
               try {
                detailsElement.css('display', 'block');
                loader.css('display', 'block');
                const res= await get(marketingApi.GET_CAMPAIGN_SHORT_LINKS(campaignId));
                if (
                  (typeof res.status === 'boolean' && res.status === true) ||
                  (res.status >= 200 && res.status < 300)
                ) {
                  loader.css('display', 'none');
                  isLoadingDiv.css('display', 'block');
                  const shortLinks = res.result;
                  appendShortLinks(row, shortLinks);
                } else {
                  loader.css('display', 'none');
                  isLoadingDiv.css('display', 'block');
                  toast(res.message.text ?? 'خطایی رخ داده است', 'danger');
                }
               } catch (error) {
                console.error(error);
               }
            } else {
              detailsElement.css('display', 'none');
            }
          };
          row.find('[data-jsc="footer.details"]').on('click', toggleDetails);
        });
};
function appendShortLinks(row, shortLinks) {
  const shortLinksContainer = row.find('.shortlinks-container');
  shortLinksContainer.empty();

  shortLinks.forEach((shortLink) => {
    const shortLinkElement = row.find('.shortlink-item').first().clone();

    const shortUrlLabel = shortLinkElement.find('.shortlink-short-url-label');
    if (shortLink.statistics.clicks === null) {
      shortUrlLabel.hide();
    } else {
      shortUrlLabel.attr('data-value', shortLink.short_url);
    }

    const fields = {
      '.shortlink-clicks': shortLink.statistics.clicks ?? '-',
      '.shortlink-short-url': shortLink.short_url,
      '.shortlink-user': shortLink.statistics.user,
      '.shortlink-sales-flow-carts': shortLink.statistics.sales_flow_carts,
      '.shortlink-lms-enrollments': shortLink.statistics.lms_enrollments,
      '.shortlink-sales-flow-payments': shortLink.statistics.sales_flow_payments,
      '.shortlink-core-comments': shortLink.statistics.core_comments,
      '.shortlink-bpms-tasks': shortLink.statistics.bpms_tasks,
    };

    Object.entries(fields).forEach(([selector, value]) => {
      shortLinkElement.find(selector).text(value);
    });

    shortLinkElement
      .find('.shortlink-source-icon-label')
      .attr('data-tooltip', shortLink.source.name);
    shortLinkElement
      .find('.shortlink-source-icon')
      .addClass(shortLink.source.icon);

    shortLink.source.icon_style.split(';').forEach((style) => {
      if (style.trim()) {
        const [property, value] = style.split(':').map((s) => s.trim());
    
        shortLinkElement.find('.shortlink-source-icon').css(property, value);
      }
    });

    shortLinkElement.removeAttr('style');

    shortLinksContainer.append(shortLinkElement);
  });
}



