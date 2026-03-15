<template>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>
    <browse-filter :companies="companies"/>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body padding-zero">
            <div class="col-md-12 col-head">
                <pagination :links="companyCategories.links" :total="companyCategories.total"/>
            </div>
            <hr class="tool-line-breaker">
            <div class="col-md-12 padding-zero">
                <table id="dataTable" class="pr-table pr-table-hover">
                    <thead>
                    <tr>
                        <th>Company</th>
                        <th>Name</th>
                        <th>Slug</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="category in companyCategories.data" :key="category">
                        <td>{{ category.company.description }}</td>
                        <td>{{ category.name ?? '' }}</td>
                        <td>{{ category.slug }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="pr-panel-footer">
                <pagination :links="companyCategories.links" :total="companyCategories.total"/>
            </div>
        </div>
    </div>
</template>

<script>

import Pagination from '../../../Components/Pagination'
import BrowseFilter from '../../../Components/Filters/CompanyCategory/BrowseFilter'

export default {
    name: "Browse",
    components: {
        Pagination,
        BrowseFilter
    },
    props: {
        companies: Object,
        companyCategories: Object,
        flash: Object,
        errors: Object
    },
    methods: {
        route
    }
}
</script>

<style scoped>

</style>
