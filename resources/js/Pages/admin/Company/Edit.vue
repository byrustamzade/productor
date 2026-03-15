<template>
    <div class="col-md-12" style="margin-top: 20px;">
        <div class="panel panel-bordered panel-body">
            <form @submit.prevent="submit">

                <div class="form-group col-md-6 height-85">
                    <label for="partner">
                        Partners
                    </label>
                    <select class="form-control select" v-model="partner" id="partner">
                        <option value="">Partners</option>
                        <option v-for="partner in partners" :value="partner.id">
                            {{ partner.name }}
                        </option>
                    </select>
                    <div v-if="errors && errors.partner">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.partner }}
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
                    <label>Username</label>
                    <input type="text" class="form-control col-md-8" id="username"
                           v-model="username" autocomplete="off">
                    <div v-if="errors && errors.username">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.username }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Password (Example: Test@12345)</label>
                    <input type="password" class="form-control col-md-8" id="password"
                           v-model="password" autocomplete="off">
                    <div v-if="errors && errors.password">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.password }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Description</label>
                    <input type="text" class="form-control col-md-8" id="description"
                           v-model="description">
                    <div v-if="errors && errors.description">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.description }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Stock limit</label>
                    <input type="number" class="form-control col-md-8" id="stock_limit"
                           v-model="stock_limit">
                    <div v-if="errors && errors.stock_limit">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.stock_limit }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Margin</label>
                    <input type="number" class="form-control col-md-8" id="margin"
                           v-model="margin" step="0.001">
                    <div v-if="errors && errors.margin">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.margin }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Extra charge</label>
                    <input type="number" class="form-control col-md-8" id="extra_charge"
                           v-model="extra_charge" step="0.001">
                    <div v-if="errors && errors.extra_charge">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.extra_charge }}
                        </span>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group col-md-2 height-85">
                        <label class="col-sm-2 checkbox-inline margin-top-35">
                            <input id="api_integration" type="checkbox"
                                   v-model="api_integration">
                            Api integration
                        </label>
                    </div>

                    <div class="form-group col-md-2 height-85">
                        <label class="col-sm-2 checkbox-inline margin-top-35">
                            <input id="price_point_problem" type="checkbox"
                                   v-model="price_point_problem">
                            Price point problem
                        </label>
                    </div>

                    <div class="form-group col-md-2 height-85">
                        <label class="col-sm-2 checkbox-inline margin-top-35">
                            <input id="is_active" type="checkbox"
                                   v-model="is_active">
                            Is active
                        </label>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <button type="submit" class="btn btn-success float-right margin-top-25">Save</button>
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
        partners: Object,
        errors: Object,
        company: Object
    },
    data() {
        return {
            partner: null,
            name: null,
            username: null,
            password: null,
            description: null,
            stock_limit: null,
            margin: 1,
            extra_charge: 0,
            is_active: false,
            api_integration: false,
            price_point_problem: false,
        }
    },
    created: function () {
        this.partner = this.company.partner_id
        this.name = this.company.name
        this.username = this.company.username
        this.password = null
        this.description = this.company.description
        this.stock_limit = this.company.stock_limit
        this.margin = this.company.margin
        this.extra_charge = this.company.extra_charge
        this.is_active = this.company.is_active === 1
        this.api_integration = this.company.api_integration === 1
        this.price_point_problem = this.company.price_point_problem === 1
    },
    methods: {
        route,

        submit() {
            const form = reactive({
                partner: this.partner,
                name: this.name,
                username: this.username,
                password: this.password,
                description: this.description,
                stock_limit: this.stock_limit,
                margin: this.margin,
                extra_charge: this.extra_charge,
                is_active: this.is_active,
                api_integration: this.api_integration,
                price_point_problem: this.price_point_problem
            })

            Inertia.put("" + route('companies.update', this.company.id) + "", form)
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
