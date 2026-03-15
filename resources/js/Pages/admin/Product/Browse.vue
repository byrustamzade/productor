<template>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>
    <browse-filter :companies="companies" :brands="brands"/>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body padding-zero">
            <div class="col-md-12 col-head">
                <InertiaLink :href="route('products.create')" class="btn btn-success">
                    Add
                </InertiaLink>
                <pagination :links="products.links" :total="products.total"/>
            </div>
            <hr class="tool-line-breaker">
            <div class="col-md-12 padding-zero">
                <table id="dataTable" class="pr-table pr-table-hover">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Company</th>
                        <th>Brand</th>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Family code</th>
                        <th>Barcode</th>
                        <th>Approved</th>
                        <th>Is disabled</th>
                        <th>Is parent product</th>
                        <th>Updated at</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="product in products.data" :product="product">
                        <td>{{ product.id }}</td>
                        <td>{{ product.company.description }}</td>
                        <td>{{ product.brand.description }}</td>
                        <td>{{ product.name }}</td>
                        <td>{{ product.code }}</td>
                        <td>{{ product.family_code }}</td>
                        <td>{{ product.barcode }}</td>
                        <td>{{ product.approved === 1 ? 'Yes' : 'No' }}</td>
                        <td :class="{'text-warning': product.is_disabled}">
                            <span class="text-warning" v-if="product.is_disabled">
                                Yes
                            </span>
                            <span v-else>
                                No
                            </span>
                        </td>
                        <td>
                            <span class="text-success" v-if="!product.parent_id">
                                Yes
                            </span>
                            <span v-else>
                                No
                            </span>
                        </td>
                        <td>{{ product.updated_at }}</td>
                        <td>
                            <InertiaLink :href="route('products.show', product.id)" class="btn btn-primary btn-right">
                                Show
                            </InertiaLink>
                            <InertiaLink :href="route('products.edit', product.id)" class="btn btn-secondary">
                                Edit
                            </InertiaLink>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="pr-panel-footer">
                <pagination :links="products.links" :total="products.total"/>
            </div>
        </div>
    </div>
</template>

<script>
import Pagination from '../../../Components/Pagination'
import BrowseFilter from '../../../Components/Filters/Product/BrowseFilter'

export default {
    name: "Browse",
    components: {
        Pagination,
        BrowseFilter
    },
    props: {
        products: Object,
        flash: Object,
        errors: Object,
        companies: Object,
        brands: Object,
    },
    methods: {
        route
    }
}
</script>

<style scoped>
.btn-right {
    margin-right: 10px;
}
</style>
