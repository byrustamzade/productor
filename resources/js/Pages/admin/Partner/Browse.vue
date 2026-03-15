<template>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body padding-zero">
            <div class="col-md-12 col-head">
                <InertiaLink :href="route('partners.create')" class="btn btn-success">
                    Add
                </InertiaLink>
                <pagination :links="partners.links" :total="partners.total"/>
            </div>
            <hr class="tool-line-breaker">
            <div class="col-md-12 padding-zero">
                <table id="dataTable" class="pr-table pr-table-hover">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Username</th>
                        <th>Name</th>
                        <th>Is active</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="partner in partners.data" :key="partner">
                        <td>{{ partner.id }}</td>
                        <td>{{ partner.username }}</td>
                        <td>{{ partner.name }}</td>
                        <td>{{ partner.is_active === 1 ? 'Yes' : 'No' }}</td>
                        <td>
                            <InertiaLink :href="route('partners.edit', partner.id)" class="btn btn-secondary">
                                Edit
                            </InertiaLink>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="pr-panel-footer">
                <pagination :links="partners.links" :total="partners.total"/>
            </div>
        </div>
    </div>
</template>

<script>
import Pagination from '../../../Components/Pagination'

export default {
    name: "Browse",
    components: {
        Pagination
    },
    props: {
        partners: Object,
        flash: Object,
        errors: Object
    },
    methods: {
        route
    }
}
</script>
