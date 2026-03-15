<template>
    <div class="col-md-12 col-pr">
        <form id="search-filter" v-on:submit="submitSearch">
            <div class="panel panel-bordered panel-body">
                <div class="form-group col-md-3 height-85 padding-left-zero">
                    <label>What are you looking for?</label>
                    <input type="text" class="form-control query-input" id="token"
                           v-model="query" placeholder="Search for name or description">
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
                <div class="form-group col-md-2 height-85">
                    <label>
                        Companies
                    </label>
                    <multiselect
                        v-model="company"
                        :options="companies"
                        label="label"
                        :searchable="true"
                    />
                </div>
                <div class="form-group col-md-2 height-85">
                    <label>
                        Is active
                    </label>
                    <multiselect
                        v-model="is_active"
                        :options="activeKeys"
                        label="label"
                        :searchable="true"
                    />
                </div>
                <div class="form-group col-md-2 height-85">
                    <button class="btn btn-primary" style="margin-top:27px;">
                        <i class="voyager-search"></i>
                        Search
                    </button>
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
        companies: Object
    },
    data() {
        return {
            query: null,
            company: null,
            operator: null,
            activeKeys: [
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
            is_active: null,
            brandObjects: Object
        }
    },
    created: function () {
        let urlParams = new URLSearchParams(window.location.search);
        this.query = urlParams.get('query')
        this.operator = urlParams.get('operator') ?? ''
        this.company = urlParams.get('company')
        this.is_active = urlParams.get('is_active') ?? ''
    },
    methods: {
        route,
        submitSearch(e) {
            e.preventDefault()

            const form = reactive({
                query: this.query,
                operator: this.operator,
                company: this.company,
                is_active: this.is_active
            })

            Inertia.get("", form)
        }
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
