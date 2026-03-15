<template>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>
    <browse-filter/>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body padding-zero">
            <div class="col-md-12 col-head">
                <pagination :links="categories.links" :total="categories.total"/>
            </div>
            <hr class="tool-line-breaker">
            <div class="col-md-12 padding-zero">
                <table id="dataTable" class="pr-table pr-table-hover">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Display name</th>
                        <th>Slugged display name</th>
                        <th>Position</th>
                        <th>Is active</th>
                        <th style="padding-right: 20px;">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="category in categories.data" :key="category">
                        <td>{{ category.id }}</td>
                        <td>{{ category.name ?? '' }}</td>
                        <td>{{ category.slug }}</td>
                        <td>{{ category.display_name }}</td>
                        <td>{{ category.slugged_display_name }}</td>
                        <td>{{ category.position }}</td>
                        <td>{{ category.is_active === 1 ? 'Yes' : 'No' }}</td>
                        <td>
                            <InertiaLink :href="route('categories.edit', category.id)" class="btn btn-secondary">
                                Edit
                            </InertiaLink>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="pr-panel-footer">
                <pagination :links="categories.links" :total="categories.total"/>
            </div>
        </div>
    </div>
</template>

<script>

import Pagination from '../../../Components/Pagination'
import BrowseFilter from '../../../Components/Filters/Category/BrowseFilter'

export default {
    name: "Browse",
    components: {
        Pagination,
        BrowseFilter
    },
    props: {
        categories: Object,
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
