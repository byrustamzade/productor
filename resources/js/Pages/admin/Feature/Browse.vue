<template>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body padding-zero">
            <div class="col-md-12 col-head">
                <InertiaLink :href="route('features.create')" class="btn btn-success">
                    Add
                </InertiaLink>
                <pagination :links="features.links" :total="features.total"/>
            </div>
            <hr class="tool-line-breaker">
            <div class="col-md-12 padding-zero">
                <table id="dataTable" class="pr-table pr-table-hover">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Key</th>
                        <th>Position</th>
                        <th style="padding-right: 20px;">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="feature in features.data" :key="feature">
                        <td>{{ feature.id }}</td>
                        <td>{{ feature.name }}</td>
                        <td>{{ feature.key }}</td>
                        <td>{{ feature.position }}</td>
                        <td>
                            <InertiaLink :href="route('features.edit', feature.id)" class="btn btn-secondary">
                                Edit
                            </InertiaLink>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="pr-panel-footer">
                <pagination :links="features.links" :total="features.total"/>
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
        features: Object,
        flash: Object,
        errors: Object
    },
    methods: {
        route
    }
}
</script>
