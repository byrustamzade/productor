<template>
    <div class="col-md-12 col-pr">
        <form id="search-filter" v-on:submit="submitSearch">
            <div class="panel panel-bordered panel-body">
                <div class="form-group col-md-3 height-85 padding-left-zero">
                    <label>What are you looking for?</label>
                    <input type="text" class="form-control query-input" id="token"
                           v-model="query" placeholder="Search for name, slug, display name or slugged display name">
                </div>
                <div class="form-group col-md-1 height-85">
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
                        Features
                    </label>
                    <multiselect
                        v-model="feature"
                        :options="features"
                        label="label"
                        :searchable="true"
                    />
                </div>
                <div class="form-group col-md-2 height-85">
                    <label>
                        Processed
                    </label>
                    <multiselect
                        v-model="processed"
                        :options="activeKeys"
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
        features: Object
    },
    data() {
        return {
            query: null,
            feature: null,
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
            operator: null,
            is_active: null,
            processed: null
        }
    },
    created: function () {
        let urlParams = new URLSearchParams(window.location.search);
        this.query = urlParams.get('query')
        this.operator = urlParams.get('operator') ?? ''
        this.feature = urlParams.get('feature')
        this.processed = urlParams.get('processed') ?? ''
        this.is_active = urlParams.get('is_active') ?? ''
    },
    methods: {
        route,
        submitSearch(e) {
            e.preventDefault()

            const form = reactive({
                query: this.query,
                operator: this.operator,
                feature: this.feature,
                processed: this.processed,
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
