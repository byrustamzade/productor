<template>
    <div class="col-md-12 col-pr">
        <form id="search-filter" v-on:submit="submitSearch">
            <div class="panel panel-bordered panel-body">
                <div class="col-md-3 height-85 padding-left-zero">
                    <label>What are you looking for?</label>
                    <input type="text" class="form-control query-input" id="token"
                           v-model="query" placeholder="Search for barcode, name or code">
                </div>
                <div class="col-md-1">
                    <label>
                        Operator
                    </label>
                    <multiselect
                        v-model="operator"
                        :options="operators"
                        label="label"
                        :searchable="true"
                    />
                </div>
                <div class="col-md-2 height-85">
                    <label>
                        Companies
                    </label>
                    <multiselect
                        v-model="company"
                        :options="companies"
                        label="label"
                        :searchable="true"
                        @change="onSelectCompany"
                    />
                </div>
                <div class="col-md-2 height-85">
                    <label>
                        Brands
                    </label>
                    <multiselect
                        v-model="brand"
                        :options="brandObjects"
                        label="label"
                        :searchable="true"
                    />
                </div>
                <div class="col-md-2 height-85">
                    <label>
                        Is approved
                    </label>
                    <multiselect
                        v-model="approved"
                        :options="approvedKeys"
                        label="label"
                        :searchable="true"
                    />
                </div>
                <div class="col-md-2 height-85">
                    <span :class="{'btn btn-secondary': true, 'pr-show-more-filters': moreFilters}"
                          style="margin-top:27px; margin-right: 10px;"
                          v-on:click="showMoreFilters">
                        <i class="voyager-double-down" v-if="moreFilters"></i>
                        <i class="voyager-double-up" v-else></i>
                    </span>
                    <button class="btn btn-primary" style="margin-top:27px;">
                        <i class="voyager-search"></i>
                        Search
                    </button>
                </div>
                <div class="col-md-2 height-85 padding-left-zero" v-if="!moreFilters">
                    <label>
                        Is parent
                    </label>
                    <multiselect
                        v-model="parent"
                        :options="approvedKeys"
                        label="label"
                        :searchable="true"
                    />
                </div>
                <div class="col-md-2 height-85 padding-left-zero" v-if="!moreFilters">
                    <label>
                        Is disabled
                    </label>
                    <multiselect
                        v-model="disabled"
                        :options="approvedKeys"
                        label="label"
                        :searchable="true"
                    />
                </div>
                <div class="col-md-2 height-85 padding-left-zero" v-if="!moreFilters">
                    <label>
                        Quantity
                    </label>
                    <multiselect
                        v-model="quantity"
                        :options="quantityOptions"
                        label="label"
                        :searchable="true"
                    />
                </div>
            </div>
        </form>
    </div>
</template>

<script>
import {reactive} from "vue";
import {router as Inertia} from "@inertiajs/vue3";

export default {
    name: "BrowseFilter",
    props: {
        companies: Object,
        brands: Object
    },
    data() {
        return {
            query: null,
            company: null,
            brand: null,
            approvedKeys: [
                {'label': 'All', 'value': ''},
                {'label': 'Yes', 'value': 'yes'},
                {'label': 'No', 'value': 'no'}
            ],
            operators: [
                {'label': 'Equals', 'value': ''},
                {'label': 'Contains', 'value': 'contains'},
                {'label': 'Start with', 'value': 'start_with'},
                {'label': 'End with', 'value': 'end_with'}
            ],
            operator: '',
            approved: '',
            disabled: '',
            parent: '',
            brandObjects: Object,
            moreFilters: true,
            quantity: '',
            quantityOptions: [
                {'label': 'All', 'value': ''},
                {'label': 'Is zero(0)', 'value': 'is_zero'},
                {'label': 'Greater than zero(0)', 'value': 'gt_zero'},
            ]
        }
    },
    created: function () {
        let urlParams = new URLSearchParams(window.location.search);
        this.query = urlParams.get('query')
        this.operator = urlParams.get('operator') ?? ''
        this.company = urlParams.get('company')
        this.brand = urlParams.get('brand')
        this.approved = urlParams.get('approved') ?? ''
        this.disabled = urlParams.get('disabled') ?? ''
        this.parent = urlParams.get('parent') ?? ''
        this.quantity = urlParams.get('quantity') ?? ''
        this.brandObjects = this.brands

        if (this.company) {
            var company = parseInt(this.company)
            this.brandObjects = this.brands.filter(function (el) {
                return el.company_id === company;
            });
        }
    },
    methods: {
        route,
        onSelectCompany(e) {
            this.brand = null
            var selectedCompany = parseInt(e)

            this.brandObjects = this.brands.filter(function (el) {
                return el.company_id === selectedCompany;
            });
        },
        submitSearch(e) {
            e.preventDefault()

            const form = reactive({
                query: this.query,
                operator: this.operator,
                company: this.company,
                brand: this.brand,
                approved: this.approved,
                disabled: this.disabled,
                parent: this.parent,
                quantity: this.quantity
            })

            Inertia.get("", form)
        },
        showMoreFilters: function () {
            this.moreFilters = !this.moreFilters
        },
    }
}
</script>

<style scoped>
.height-85 {
    min-height: 85px;
}

.padding-left-zero {
    padding-left: 0;
}

.query-input {
    background-color: #F2F2FF;
}
</style>
