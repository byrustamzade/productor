<template>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body padding-zero">
            <div class="col-md-12 col-head">
                <pagination :links="genders.links" :total="genders.total"/>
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
                        <th>Is active</th>
                        <th style="padding-right: 20px;">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="gender in genders.data" :key="gender">
                        <td>{{ gender.id }}</td>
                        <td>{{ gender.name ?? '' }}</td>
                        <td>{{ gender.slug }}</td>
                        <td>{{ gender.display_name }}</td>
                        <td>{{ gender.slugged_display_name }}</td>
                        <td>{{ gender.is_active === 1 ? 'Yes' : 'No' }}</td>
                        <td>
                            <InertiaLink :href="route('genders.edit', gender.id)" class="btn btn-secondary">
                                Edit
                            </InertiaLink>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="pr-panel-footer">
                <pagination :links="genders.links" :total="genders.total"/>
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
        genders: Object,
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
