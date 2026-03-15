<template>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>
    <browse-filter :features="features"/>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body padding-zero">
            <div class="col-md-12 col-head">
                <pagination :links="variants.links" :total="variants.total"/>
            </div>
            <hr class="tool-line-breaker">
            <div class="col-md-12 padding-zero">
                <table id="dataTable" class="pr-table pr-table-hover">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Feature</th>
                        <th>Name</th>
                        <th>Display name</th>
                        <th>Slugged display name</th>
                        <th>Slug</th>
                        <th>Position</th>
                        <th>Is active</th>
                        <th style="padding-right: 20px;">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="variant in variants.data" :key="variant">
                        <td>{{ variant.id }}</td>
                        <td>{{ variant.feature.name ?? '' }}</td>
                        <td>{{ variant.name }}</td>
                        <td>{{ variant.display_name }}</td>
                        <td>{{ variant.slugged_display_name }}</td>
                        <td>{{ variant.slug }}</td>
                        <td>{{ variant.position }}</td>
                        <td>{{ variant.is_active === 1 ? 'Yes' : 'No' }}</td>
                        <td>
                            <InertiaLink :href="route('variants.edit', variant.id)" class="btn btn-secondary">
                                Edit
                            </InertiaLink>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="pr-panel-footer">
                <pagination :links="variants.links" :total="variants.total"/>
            </div>
        </div>
    </div>
</template>

<script>

import Pagination from '../../../Components/Pagination'
import BrowseFilter from '../../../Components/Filters/Variant/BrowseFilter'

export default {
    name: "Browse",
    components: {
        Pagination,
        BrowseFilter
    },
    props: {
        variants: Object,
        flash: Object,
        errors: Object,
        features: Object
    },
    methods: {
        route
    }
}
</script>

<style scoped>

</style>
