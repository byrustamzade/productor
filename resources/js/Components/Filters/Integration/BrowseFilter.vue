<template>
    <div class="col-md-12 col-pr">
        <form id="search-filter" v-on:submit="submitSearch">
            <div class="panel panel-bordered panel-body">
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
                        Validated
                    </label>
                    <multiselect
                        v-model="validated"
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
        companies: Object
    },
    data() {
        return {
            company: null,
            activeKeys: [
                {'label': 'All', 'value': ''},
                {'label': 'Yes', 'value': 'yes'},
                {'label': 'No', 'value': 'no'}
            ],
            is_active: null,
            validated: null
        }
    },
    created: function () {
        let urlParams = new URLSearchParams(window.location.search);
        this.company = urlParams.get('company')
        this.is_active = urlParams.get('is_active') ?? ''
        this.validated = urlParams.get('validated') ?? ''
    },
    methods: {
        route,
        submitSearch(e) {
            e.preventDefault()

            const form = reactive({
                company: this.company,
                is_active: this.is_active,
                validated: this.validated,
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
</style>
