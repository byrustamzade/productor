<template>
    <error-alert v-if="errors && errors.field_must_be_active" :message="errors.field_must_be_active"></error-alert>
    <div class="col-md-12" style="margin-top: 20px;">
        <div class="panel panel-bordered panel-body">
            <form @submit.prevent="submit">

                <div class="form-group col-md-6 height-85">
                    <label for="type">
                        Types
                    </label>
                    <select class="form-control select" v-model="type" id="type">
                        <option value="">Types</option>
                        <option v-for="(type, index) in types" :value="index">
                            {{ type }}
                        </option>
                    </select>
                    <div v-if="errors && errors.type">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.type }}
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
                    <label>Display name</label>
                    <input type="text" class="form-control col-md-8" id="display_name"
                           v-model="display_name">
                    <div v-if="errors && errors.display_name">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.display_name }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Order</label>
                    <input type="text" class="form-control col-md-8" id="order"
                           v-model="order">
                    <div v-if="errors && errors.order">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.order }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label class="col-sm-2 checkbox-inline margin-top-35">
                        <input id="is_active" type="checkbox"
                               v-model="is_active">
                        Is active
                    </label>
                    <label class="col-sm-2 checkbox-inline margin-top-35">
                        <input id="api_show" type="checkbox"
                               v-model="api_show">
                        Show in api
                    </label>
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
        types: Object,
        errors: Object
    },
    data() {
        return {
            type: null,
            key: null,
            display_name: null,
            is_active: false,
            api_show: false,
            order: null
        }
    },
    methods: {
        route,

        submit() {
            const form = reactive({
                type: this.type,
                key: this.key,
                display_name: this.display_name,
                is_active: this.is_active,
                api_show: this.api_show,
                order: this.order
            })

            Inertia.post("" + route('integration-fields.store') + "", form)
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
