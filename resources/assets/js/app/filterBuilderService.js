class FilterBuilderService {
    constructor(baseURL) {
        this.baseURL = baseURL;
        this.filters = { searchJoin: 'and' };
    }

    validateField(field) {
        if (typeof field !== 'string' || !field.trim()) {
            throw new Error("Field name must be a non-empty string.");
        }
    }

    validateValue(value) {
        if (value === null || value === undefined) {
            throw new Error("Value cannot be null or undefined.");
        }
    }

    addRangeFilter(field, min, max) {
        this.validateField(field);
        this.filters.search = this.filters.search || [];
        this.filters.search.push(`${field}:${min},${max}`);
        this.filters.searchFields = this.filters.searchFields || [];
        this.filters.searchFields.push(`${field}:between`);
        return this;
    }

    addMultipleValueFilter(field, values) {
        this.validateField(field);
        if (!Array.isArray(values) || values.length === 0) {
            throw new Error("Values must be a non-empty array.");
        }
        this.filters.search = this.filters.search || [];
        this.filters.search.push(`${field}:${values.join(',')}`);
        this.filters.searchFields = this.filters.searchFields || [];
        this.filters.searchFields.push(`${field}:in`);
        return this;
    }

    addComparisonFilter(field, operator, value) {
        this.validateField(field);
        this.validateValue(value);
        const validOperators = ['>', '<', '>=', '<=', '=', '!='];
        if (!validOperators.includes(operator)) {
            throw new Error("Invalid comparison operator.");
        }
        this.filters.search = this.filters.search || [];
        this.filters.search.push(`${field}:${value}`);
        this.filters.searchFields = this.filters.searchFields || [];
        this.filters.searchFields.push(`${field}:${operator}`);
        return this;
    }

    addSearchFilter(field, value) {
        this.validateField(field);
        this.validateValue(value);
        this.filters.search = this.filters.search || [];
        this.filters.search.push(`${field}:${value}`);
        this.filters.searchFields = this.filters.searchFields || [];
        this.filters.searchFields.push(`${field}:like`);
        return this;
    }

    hasRelatedWithRangeFilter(relation, field, min, max) {
        return this.addRangeFilter(`${relation}.${field}`, min, max);
    }

    hasRelatedWithMultipleValueFilter(relation, field, values) {
        return this.addMultipleValueFilter(`${relation}.${field}`, values);
    }

    hasRelatedWithComparisonFilter(relation, field, operator, value) {
        return this.addComparisonFilter(`${relation}.${field}`, operator, value);
    }

    hasRelatedWithSearchFilter(relation, field, value) {
        return this.addSearchFilter(`${relation}.${field}`, value);
    }

    addSort(field, direction) {
        this.validateField(field);
        if (!['asc', 'desc'].includes(direction)) {
            throw new Error("Sort direction must be either 'asc' or 'desc'.");
        }
        this.filters.orderBy = this.filters.orderBy || [];
        this.filters.sortedBy = this.filters.sortedBy || [];
        this.filters.orderBy.push(field);
        this.filters.sortedBy.push(direction);
        return this;
    }

    includeRelation(relations) {
        if (!Array.isArray(relations) || relations.length === 0) {
            throw new Error("Relations must be a non-empty array.");
        }
        this.filters.includes = relations.join(',');
        return this;
    }

    excludeRelation(relations) {
        if (!Array.isArray(relations) || relations.length === 0) {
            throw new Error("Relations must be a non-empty array.");
        }
        this.filters.excludes = relations.join(',');
        return this;
    }

    withCountRelation(relations) {
        if (!Array.isArray(relations) || relations.length === 0) {
            throw new Error("Relations must be a non-empty array.");
        }
        this.filters.withCount = relations.join(',');
        return this;
    }

    setPage(page) {
        if (page < 1) {
            throw new Error("Page must be a positive integer.");
        }
        this.filters.page = page;
        return this;
    }

    setPerPage(perPage) {
        if (perPage < 1) {
            throw new Error("Per page must be a positive integer.");
        }
        this.filters.per_page = perPage;
        return this;
    }

    setOrJoin() {
        this.filters.searchJoin = 'or';
        return this;
    }

    otherParams(field, value) {
        this.filters[field] = value;
        return this;
    }

    getFilters() {
        let filters = {};
        for (let key in this.filters) {
            if (Array.isArray(this.filters[key]) && ['search', 'searchFields', 'orderBy', 'sortedBy'].includes(key)) {
                filters[key] = this.filters[key].join(';');
            } else {
                filters[key] = this.filters[key];
            }
        }
        return filters;
    }

    buildURL() {
        const queryString = Object.entries(this.getFilters())
            .flatMap(([key, value]) => {
                if (Array.isArray(value)) {
                    return value.map(val => `${encodeURIComponent(key)}[]=${encodeURIComponent(val)}`);
                }
                return `${encodeURIComponent(key)}=${encodeURIComponent(value)}`;
            })
            .join('&');

        return `${this.baseURL}?${queryString}`;
    }
}

export const filterBuilderService = FilterBuilderService;
