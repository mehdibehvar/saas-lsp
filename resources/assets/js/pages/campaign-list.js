import { marketingApi } from '../app/utilities/apiPath.js';
import { get } from '../app/utilities/httpClient/httpClient';
import { toast } from '../app/toast';

export const initCampaignList = () => {
        const campaignRows = $('.list-row[data-campaign-id]');
        campaignRows.each(function () {
          const row = $(this);
          const campaignId = row.data('campaign-id');
          const detailsElement = row.find('.footer.details');
          const loader = row.find('.loader');
          const isLoadingDiv = row.find('.is-loading');
          isLoadingDiv.css('display', 'none');

          const toggleDetails = async function () {
            console.log(new Date().toLocaleString());

            if (detailsElement.css('display') === 'none') {
              detailsElement.css('display', 'block');

              loader.css('display', 'block');
              await get(marketingApi.GET_CAMPAIGN_SHORT_LINKS(campaignId)).then(
                (res) => {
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
                },
              );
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

  for (let i = 0; i < shortLinks.length; i++) {
    const shortLink = shortLinks[i];

    const shortLinkElement = row.find('.shortlink-item').first().clone();
    if (shortLink['statistics']['clicks'] === null) {
      shortLinkElement
        .find('.shortlink-short-url-label')
        .css('display', 'none');
    }
    shortLinkElement
      .find('.shortlink-short-url-label')
      .attr('data-value', shortLink['short_url']);
    shortLinkElement
      .find('.shortlink-clicks')
      .text(shortLink['statistics']['clicks'] ?? '-');
    shortLinkElement.find('.shortlink-short-url').text(shortLink['short_url']);
    shortLinkElement
      .find('.shortlink-user')
      .text(shortLink['statistics']['user']);
    shortLinkElement
      .find('.shortlink-sales-flow-carts')
      .text(shortLink['statistics']['sales_flow_carts']);
    shortLinkElement
      .find('.shortlink-lms-enrollments')
      .text(shortLink['statistics']['lms_enrollments']);
    shortLinkElement
      .find('.shortlink-sales-flow-payments')
      .text(shortLink['statistics']['sales_flow_payments']);
    shortLinkElement
      .find('.shortlink-core-comments')
      .text(shortLink['statistics']['core_comments']);
    shortLinkElement
      .find('.shortlink-bpms-tasks')
      .text(shortLink['statistics']['bpms_tasks']);
    shortLinkElement
      .find('.shortlink-source-icon-label')
      .attr('data-tooltip', shortLink['source']['name']);
    shortLinkElement
      .find('.shortlink-source-icon')
      .addClass(shortLink['source']['icon']);

    const styles = shortLink['source']['icon_style'].split(';');
    styles.forEach(function (style) {
      if (style.trim() !== '') {
        const styleParts = style.split(':');
        const property = styleParts[0].trim();
        const value = styleParts[1].trim();
        shortLinkElement.find('.shortlink-source-icon').css(property, value);
      }
    });

    shortLinkElement.removeAttr('style');

    shortLinksContainer.append(shortLinkElement);
  }
}


