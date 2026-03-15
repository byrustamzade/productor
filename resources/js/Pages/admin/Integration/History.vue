<template>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body padding-zero">
            <div class="col-md-12 col-head">
                <InertiaLink :href="route('integrations.show', integration.id)" class="btn btn-secondary">
                    Back
                </InertiaLink>
                <pagination :links="history.links" :total="history.total"/>
            </div>
            <hr class="tool-line-breaker">
            <div class="col-md-12 padding-zero">
                <table id="dataTable" class="pr-table pr-table-hover">
                    <thead>
                    <tr>
                        <th>User</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="item in history.data" :history="history">
                        <td>
                            <span v-if="item.user">
                                {{ item.user.name }}
                            </span>
                            <span v-else>
                                System
                            </span>
                        </td>
                        <td>
                            <pr v-html="item.message"></pr>
                        </td>
                        <td style="min-width: 200px;">{{ item.created_at }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="pr-panel-footer">
                <pagination :links="history.links" :total="history.total"/>
            </div>
        </div>
    </div>
</template>

<script>
import Pagination from "../../../Components/Pagination";

export default {
    name: "History",
    components: {
        Pagination
    },
    props: {
        integration: Object,
        history: Object
    },
    methods: {
        route
    }
}
</script>

<style scoped>

</style>
