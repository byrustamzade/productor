<template>
    <div class="col-md-12" style="margin-top: 20px;">
        <div class="panel panel-bordered panel-body">
            <form @submit.prevent="submit">

                <div class="form-group col-md-6 height-85">
                    <label for="company">
                        Companies
                    </label>
                    <select class="form-control select" v-model="company" id="company">
                        <option value="">Companies</option>
                        <option v-for="company in companies" :value="company.id">
                            {{ company.description }}
                        </option>
                    </select>
                    <div v-if="errors && errors.company">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.company }}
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
                    <label for="company">
                        Default gender
                    </label>
                    <select class="form-control select" v-model="default_gender" id="default_gender">
                        <option value="">Default gender</option>
                        <option v-for="gender in genders" :value="gender.id">
                            {{ gender.display_name || gender.name }}
                        </option>
                    </select>
                    <div v-if="errors && errors.default_gender">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.default_gender }}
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
        companies: Object,
        genders: Object,
        errors: Object,
        brand: Object
    },
    data() {
        return {
            company: null,
            name: null,
            description: null,
            default_gender: null,
            is_active: false,
        }
    },
    created: function () {
        this.company = this.brand.company.id
        this.name = this.brand.name
        this.description = this.brand.description
        this.default_gender = this.brand.default_gender
        this.is_active = this.brand.is_active === 1
    },
    methods: {
        route,

        submit() {
            const form = reactive({
                company: this.company,
                name: this.name,
                description: this.description,
                default_gender: this.default_gender,
                is_active: this.is_active
            })

            Inertia.put("" + route('brands.update', this.brand.id) + "", form)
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
