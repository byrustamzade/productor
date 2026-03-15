<template>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>
    <browse-filter :companies="companies"/>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body padding-zero">
            <div class="col-md-12 col-head">
                <InertiaLink :href="route('integrations.create')" class="btn btn-success">
                    Add
                </InertiaLink>
                <pagination :links="integrations.links" :total="integrations.total"/>
            </div>
            <hr class="tool-line-breaker">
            <div class="col-md-12 padding-zero">
                <table id="dataTable" class="pr-table pr-table-hover">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Company</th>
                        <th>Is active</th>
                        <th>Validated</th>
                        <th>Last updated</th>
                        <th>Parameters</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="integration in integrations.data" :integration="integration">
                        <td>{{ integration.id }}</td>
                        <td>{{ integration.company.description ?? '' }}</td>
                        <td>{{ integration.is_active === 1 ? 'Yes' : 'No' }}</td>
                        <td>{{ integration.validated === 1 ? 'Yes' : 'No' }}</td>
                        <td>
                            <span v-if="!integration.is_old" class="text-danger">
                                {{ integration.last_updated ?? 'Not updated yet' }}
                            </span>
                            <span v-else>
                                {{ integration.last_updated }}
                            </span>
                        </td>
                        <td>
                            <InertiaLink :href="route('integrations.show', integration.id)"
                                         class="btn btn-secondary">
                                Details
                            </InertiaLink>
                            <InertiaLink v-if="integration.validated"
                                         :href="route('integrations.integrate', integration.id)"
                                         class="btn btn-success btn-margin-left">
                                Update integration
                            </InertiaLink>
                            <InertiaLink v-if="integration.validated"
                                         :href="route('integrations.integrate', integration.id)+'?type=stock_update'"
                                         class="btn btn-warning btn-margin-left">
                                Update stock
                            </InertiaLink>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="pr-panel-footer">
                <pagination :links="integrations.links" :total="integrations.total"/>
            </div>
        </div>
    </div>
</template>

<script>
import Pagination from '../../../Components/Pagination'
import BrowseFilter from '../../../Components/Filters/Integration/BrowseFilter'

export default {
    name: "Browse",
    components: {
        Pagination,
        BrowseFilter
    },
    props: {
        integrations: Object,
        flash: Object,
        errors: Object,
        companies: Object
    },
    methods: {
        route
    }
}
</script>

<style>
.btn-margin-left {
    margin-left: 10px;
}
</style>
