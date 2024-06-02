$(document).ready(function () {
    const campaignRows = $('.list-row[data-campaign-id]');

    campaignRows.each(function () {
        const row = $(this);
        const campaignId = row.data('campaign-id');
        const detailsElement = row.find('.footer.details');
        const loader = row.find('.loader');
        const isLoadingDiv = row.find('.is-loading');
        isLoadingDiv.css('display', 'none');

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
                    isLoadingDiv.css('display', 'block');
                    let shortLinks = res.data.result;
                    appendShortLinks(row, shortLinks);
                }, res => {
                    loader.css('display', 'none');
                    isLoadingDiv.css('display', 'block');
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

        if (shortLink['statistics']['clicks'] === null) {
            shortLinkElement.find('.shortlink-short-url-label').css('display', 'none');
        }
        shortLinkElement.find('.shortlink-clicks').text(shortLink['statistics']['clicks'] ?? '-');
        shortLinkElement.find('.shortlink-short-url').text(shortLink['short_url']);
        shortLinkElement.find('.shortlink-user').text(shortLink['statistics']['user']);
        shortLinkElement.find('.shortlink-sales-flow-carts').text(shortLink['statistics']['sales_flow_carts']);
        shortLinkElement.find('.shortlink-lms-enrollments').text(shortLink['statistics']['lms_enrollments']);
        shortLinkElement.find('.shortlink-sales-flow-payments').text(shortLink['statistics']['sales_flow_payments']);
        shortLinkElement.find('.shortlink-core-comments').text(shortLink['statistics']['core_comments']);
        shortLinkElement.find('.shortlink-bpms-tasks').text(shortLink['statistics']['bpms_tasks']);
        shortLinkElement.find('.shortlink-source-icon-label').attr('data-tooltip', shortLink['source']['name']);
        shortLinkElement.find('.shortlink-source-icon').addClass(shortLink['source']['icon']);

        var styles = shortLink['source']['icon_style'].split(';');
        styles.forEach(function(style) {
            if (style.trim() !== '') {
                var styleParts = style.split(':');
                var property = styleParts[0].trim();
                var value = styleParts[1].trim();
                shortLinkElement.find('.shortlink-source-icon').css(property, value);
            }
        });

        shortLinkElement.removeAttr('style');

        shortLinksContainer.append(shortLinkElement);
    }
}
