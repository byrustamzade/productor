<template>
    <div class="col-md-12" style="margin-top: 20px;">
        <div class="panel panel-bordered panel-body">
            <form @submit.prevent="submit">

                <div class="form-group col-md-6 height-85">
                    <label>Username</label>
                    <input type="text" class="form-control col-md-8" id="username"
                           v-model="username">
                    <div v-if="errors && errors.username">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.username }}
                        </span>
                    </div>
                </div>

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
                    <label>Password</label>
                    <input type="password" class="form-control col-md-8" id="password"
                           v-model="password">
                    <div v-if="errors && errors.password">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.password }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label class="col-sm-2 checkbox-inline margin-top-35">
                        <input id="is_active" type="checkbox"
                               v-model="is_active">
                        Is active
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
    name: "Edit",
    props: {
        types: Object,
        errors: Object,
        partner: Object
    },
    data() {
        return {
            username: null,
            name: null,
            password: null,
            is_active: false,
        }
    },
    created: function () {
        this.username = this.partner.username
        this.name = this.partner.name
        this.password = this.partner.password
        this.is_active = this.partner.is_active === 1
    },
    methods: {
        route,

        submit() {
            const form = reactive({
                username: this.username,
                name: this.name,
                password: this.password,
                is_active: this.is_active
            })

            Inertia.put("" + route('partners.update', this.partner.id) + "", form)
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
