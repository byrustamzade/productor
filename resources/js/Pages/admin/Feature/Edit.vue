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
    name: "Edit",
    props: {
        errors: Object,
        feature: Object
    },
    data() {
        return {
            name: null,
            key: null,
            position: false,
        }
    },
    created: function () {
        this.name = this.feature.name
        this.key = this.feature.key
        this.position = this.feature.position
    },
    methods: {
        route,

        submit() {
            const form = reactive({
                name: this.name,
                key: this.key,
                position: this.position
            })

            Inertia.put("" + route('features.update', this.feature.id) + "", form)
        },
    }
}
</script>

<style scoped>
.margin-top-25 {
    margin-top: 25px;
}

.height-85 {
    min-height: 85px;
}
</style>
