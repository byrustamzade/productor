<template>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body padding-zero">
            <div class="col-md-12 col-head">
                <InertiaLink :href="route('integration-fields.create')" class="btn btn-success">
                    Add
                </InertiaLink>
                <pagination :links="integrationFields.links" :total="integrationFields.total"/>
            </div>
            <hr class="tool-line-breaker">
            <div class="col-md-12 padding-zero">
                <table id="dataTable" class="pr-table pr-table-hover">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Key</th>
                        <th>Display name</th>
                        <th>Type</th>
                        <th>Order</th>
                        <th>Is active</th>
                        <th>Show in api</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="field in integrationFields.data" :field="field">
                        <td>{{ field.id }}</td>
                        <td>{{ field.key }}</td>
                        <td>{{ field.display_name }}</td>
                        <td>{{ field.type }}</td>
                        <td>{{ field.order }}</td>
                        <td>{{ field.is_active === 1 ? 'Yes' : 'No' }}</td>
                        <td>{{ field.api_show === 1 ? 'Yes' : 'No' }}</td>
                        <td>
                            <InertiaLink :href="route('integration-fields.edit', field.id)" class="btn btn-secondary">
                                Edit
                            </InertiaLink>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="pr-panel-footer">
                <pagination :links="integrationFields.links" :total="integrationFields.total"/>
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
        integrationFields: Object,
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
