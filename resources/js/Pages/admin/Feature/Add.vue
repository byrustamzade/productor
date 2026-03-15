<template>
    <div class="col-md-12" style="margin-top: 20px;">
        <div class="panel panel-bordered panel-body">
            <form @submit.prevent="submit">

                <div class="form-group col-md-6 height-85">
                    <label>Name</label>
                    <input type="text" class="form-control col-md-8" id="name"
                           v-model="name">
                    <div v-if="errors && errors.name">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.name }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Key</label>
                    <input type="text" class="form-control col-md-8" id="key"
                           v-model="key">
                    <div v-if="errors && errors.key">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.key }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Position</label>
                    <input type="number" class="form-control col-md-8" id="position"
                           v-model="position">
                    <div v-if="errors && errors.position">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.position }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <button type="submit" class="btn btn-success margin-top-25">Save</button>
                </div>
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
        errors: Object
    },
    data() {
        return {
            name: null,
            key: null,
            position: null,
        }
    },
    methods: {
        route,

        submit() {
            const form = reactive({
                name: this.name,
                key: this.key,
                position: this.position
            })

            Inertia.post("" + route('features.store') + "", form)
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
