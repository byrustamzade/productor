<template>
    <div class="col-md-12" style="margin-top: 20px;">
        <div class="panel panel-bordered panel-body">
            <form @submit.prevent="submit">
            </form>
        </div>
    </div>
</template>

<script>
import {reactive} from "vue";
import {router as Inertia} from "@inertiajs/vue3";

export default {
    name: "Add",
    props: {
        types: Object,
        errors: Object
    },
    data() {
        return {
        }
    },
    methods: {
        route,

        submit() {
            const form = reactive({
            })

            Inertia.post("" + route('partners.store') + "", form)
        },
    }
}
</script>

<style scoped>
.margin-top-25 {
    margin-top: 25px;
}

.margin-top-35 {
    margin-top: 35px;
}

.height-85 {
    min-height: 85px;
}
</style>
