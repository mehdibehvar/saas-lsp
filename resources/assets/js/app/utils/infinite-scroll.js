import {request} from "../utilities/httpClient/httpClient";
import {findTargetTag} from "./successHandling";

export default class InfiniteScroll {
    constructor(containerSelector, options = {}) {
        this.container = $(containerSelector);
        this.options = options;
        this.init();
    }

    init() {
        this.container.each((key, elm) => {
                const _elm = $(elm);
                _elm.scroll(async () => {
                    if (!this.shouldLoadMoreContent(_elm)) {
                        return;
                    }
                    const tag = _elm.closest(this.options.boardListClass || '.board-list-cards');

                    if (this.isInProcessing(tag) || this.isAjaxCompleted(tag)) return;
                    this.addLoading(tag)
                    this.setInProcessing(tag, true);

                    const data = this.parseAjaxData(tag);

                    const route = this.buildRouteWithPage(data.route, tag.data('page'));
                    const method = tag.data("method") || "post";

                    try {
                        const response = await this.requestHandler(method, route, data);

                        if (response.status) {
                            const html = response.data.data.html;
                            if (html !== '') {
                                this.incrementPage(tag);
                                this.contentUpdater(tag, html);
                            } else {
                                this.markAjaxAsCompleted(tag);
                            }
                        }
                    } catch (error) {
                        console.error(error);
                    } finally {
                        this.setInProcessing(tag, false);
                    }
                })
            });
    }

    shouldLoadMoreContent(_elm) {
        return _elm.find(this.options.contentSelector || '.simplebar-content').height() <=
            _elm.scrollTop() + _elm.height() + (this.options.offset || 100);
    }

    isInProcessing(tag) {
        return tag.data('in-processing');
    }

    setInProcessing(tag, value) {
        tag.data('in-processing', value);
    }

    isAjaxCompleted(tag) {
        return tag.attr("data-ajax") === '';
    }

    parseAjaxData(tag) {
        return JSON.parse(tag.attr("data-ajax"));
    }

    buildRouteWithPage(route, page) {
        return `${route}&page=${page}`;
    }

    incrementPage(tag) {
        tag.data('page', tag.data('page') + 1);
    }

    addLoading(tag) {
        const target = this.findTargetTag(tag);
        target.append('<span class="spinner d-flex justify-content-center w-100"></span>');
        target.trigger("change");
    }

    removeLoading(tag) {
        const target = this.findTargetTag(tag);
        target.find('.spinner').remove();
        target.trigger("change");
    }

    contentUpdater(tag, html) {
        const target = this.findTargetTag(tag);
        this.removeLoading(tag);
        target.append(html);
        target.trigger("change");
    }

    findTargetTag(tag) {
        return findTargetTag(tag)
    }

    markAjaxAsCompleted(tag) {
        this.removeLoading(tag);
        tag.attr('data-jsc', '');
        tag.attr('data-ajax', '');
    }

    async requestHandler(method, route, data) {
        return await request(method, route, data, {});
    }
}
