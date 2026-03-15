<template>
    <div class="col-md-12" style="margin-top: 20px;">
        <div class="panel panel-bordered panel-body">
            <table id="dataTable" class="table pr-table">
                <thead>
                <tr>
                    <td style="color: #959595;">Name</td>
                    <td style="color: #959595;">Slug</td>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td style="color: black;">{{ gender.name }}</td>
                    <td style="color: black;">{{ gender.slug ?? '' }}</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-12">
        <div class="panel panel-bordered panel-body">
            <form @submit.prevent="submit">

                <div class="form-group col-md-6 height-85">
                    <label>Display name (Example: Kadin)</label>
                    <input type="text" class="form-control col-md-8" id="display_name"
                           v-model="display_name">
                    <div v-if="errors && errors.display_name">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.display_name }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Slugged display name (Example: kadin)</label>
                    <input type="text" class="form-control col-md-8" id="slugged_display_name"
                           v-model="slugged_display_name">
                    <div v-if="errors && errors.slugged_display_name">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.slugged_display_name }}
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
        errors: Object,
        gender: Object
    },
    data() {
        return {
            display_name: null,
            slugged_display_name: null,
            is_active: false,
        }
    },
    created: function () {
        this.display_name = this.gender.display_name
        this.slugged_display_name = this.gender.slugged_display_name
        this.is_active = this.gender.is_active === 1
    },
    methods: {
        route,

        submit() {
            const form = reactive({
                display_name: this.display_name,
                slugged_display_name: this.slugged_display_name,
                is_active: this.is_active
            })

            Inertia.put("" + route('genders.update', this.gender.id) + "", form)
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
