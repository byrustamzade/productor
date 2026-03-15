<template>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>
    <browse-filter :companies="companies"/>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body padding-zero">
            <div class="col-md-12 col-head">
                <InertiaLink :href="route('brands.create')" class="btn btn-success">
                    Add
                </InertiaLink>
                <pagination :links="brands.links" :total="brands.total"/>
            </div>
            <hr class="tool-line-breaker">
            <div class="col-md-12 padding-zero">
                <table id="dataTable" class="pr-table pr-table-hover">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Description</th>
                        <th>Company</th>
                        <th>Name</th>
                        <th>Default gender</th>
                        <th>Is active</th>
                        <th style="padding-right: 20px;">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="brand in brands.data" :key="brand">
                        <td>{{ brand.id }}</td>
                        <td>{{ brand.description }}</td>
                        <td>{{ brand.company.description ?? '' }}</td>
                        <td>{{ brand.name }}</td>
                        <td v-if="brand.gender">{{ brand.gender.display_name || brand.gender.name }}</td>
                        <td v-else></td>
                        <td>{{ brand.is_active === 1 ? 'Yes' : 'No' }}</td>
                        <td>
                            <InertiaLink :href="route('brands.edit', brand.id)" class="btn btn-secondary">
                                Edit
                            </InertiaLink>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="pr-panel-footer">
                <pagination :links="brands.links" :total="brands.total"/>
            </div>
        </div>
    </div>
</template>

<script>
import Pagination from '../../../Components/Pagination'
import BrowseFilter from '../../../Components/Filters/Brand/BrowseFilter'

export default {
    name: "Browse",
    components: {
        Pagination,
        BrowseFilter
    },
    props: {
        brands: Object,
        flash: Object,
        errors: Object,
        companies: Object
    },
    methods: {
        route
    }
}
</script>
