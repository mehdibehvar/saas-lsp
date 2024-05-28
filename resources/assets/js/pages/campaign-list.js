$(document).ready(function () {
    const campaignRows = $('.list-row[data-campaign-id]');

    campaignRows.each(function () {
        const row = $(this);
        const campaignId = row.data('campaign-id');
        const detailsElement = row.find('.footer.details');
        const loader = row.find('.loader');

        const toggleDetails = function () {
            if (detailsElement.css('display') === 'none') {
                detailsElement.css('display', 'block');

                loader.css('display', 'block');
                let authToken = window.$cookies.get('token');
                axios.get(`/api/admin/v3/marketing/campaign/` + campaignId + `/short-links`, {
                    headers: {
                        'Authorization': `Bearer ${authToken}`
                    }
                }).then(res => {
                    loader.css('display', 'none');
                    let shortLinks = res.data.result;
                    appendShortLinks(row, shortLinks);
                }, res => {
                    loader.css('display', 'none');
                    this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
                });
            } else {
                detailsElement.css('display', 'none');
            }
        };

        row.find('[data-jsc="footer.details"]').on('click', toggleDetails);
    });
});

function appendShortLinks(row, shortLinks) {
    let shortLinksContainer = row.find('.shortlinks-container');
    shortLinksContainer.empty();

    for (let i = 0; i < shortLinks.length; i++) {
        let shortLink = shortLinks[i];

        let shortLinkElement = row.find('.shortlink-item').first().clone();

        shortLinkElement.find('.shortlink-short-url').text(shortLink['short_url']);
        shortLinkElement.find('.shortlink-clicks').text(shortLink['statistics']['clicks']);
        shortLinkElement.find('.shortlink-user').text(shortLink['statistics']['user']);
        shortLinkElement.find('.shortlink-sales-flow-carts').text(shortLink['statistics']['sales_flow_carts']);
        shortLinkElement.find('.shortlink-lms-enrollments').text(shortLink['statistics']['lms_enrollments']);
        shortLinkElement.find('.shortlink-sales-flow-payments').text(shortLink['statistics']['sales_flow_payments']);
        shortLinkElement.find('.shortlink-core-comments').text(shortLink['statistics']['core_comments']);
        shortLinkElement.find('.shortlink-bpms-tasks').text(shortLink['statistics']['bpms_tasks']);

        shortLinkElement.removeAttr('style');

        shortLinksContainer.append(shortLinkElement);
    }
}
