<template>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>
    <browse-filter/>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body padding-zero">
            <div class="col-md-12 col-head">
                <InertiaLink :href="route('companies.create')" class="btn btn-success">
                    Add
                </InertiaLink>
                <pagination :links="companies.links" :total="companies.total"/>
            </div>
            <hr class="tool-line-breaker">
            <div class="col-md-12 padding-zero">
                <table id="dataTable" class="pr-table pr-table-hover">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Description</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Margin</th>
                        <th>Extra charge</th>
                        <th>Stock limit</th>
                        <th>Is active</th>
                        <th>Api integration</th>
                        <th style="padding-right: 20px;">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="company in companies.data" :key="company">
                        <td>{{ company.id }}</td>
                        <td>{{ company.description }}</td>
                        <td>{{ company.name }}</td>
                        <td>{{ company.username }}</td>
                        <td>{{ company.margin }}</td>
                        <td>{{ company.extra_charge }}</td>
                        <td>{{ company.stock_limit }}</td>
                        <td>{{ company.is_active === 1 ? 'Yes' : 'No' }}</td>
                        <td>{{ company.api_integration === 1 ? 'Yes' : 'No' }}</td>
                        <td>
                            <InertiaLink :href="route('companies.edit', company.id)" class="btn btn-secondary">
                                Edit
                            </InertiaLink>
                            <InertiaLink :href="route('companies.send-products-to-rabbit', company.id)"
                                         class="btn btn-success btn-margin-left">
                                Send products to partner
                            </InertiaLink>
                            <InertiaLink :href="route('companies.update-parent-products', company.id)"
                                         class="btn btn-primary btn-margin-left">
                                Update products parent
                            </InertiaLink>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="pr-panel-footer">
                <pagination :links="companies.links" :total="companies.total"/>
            </div>
        </div>
    </div>
</template>

<script>
import Pagination from '../../../Components/Pagination'
import BrowseFilter from '../../../Components/Filters/Company/BrowseFilter'

export default {
    name: "Browse",
    components: {
        Pagination,
        BrowseFilter
    },
    props: {
        companies: Object,
        flash: Object,
        errors: Object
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
