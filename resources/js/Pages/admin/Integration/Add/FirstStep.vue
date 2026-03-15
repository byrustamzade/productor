<template>
    <div class="col-md-12" style="margin-top: 20px;">
        <div class="panel panel-bordered panel-body">
            <form @submit.prevent="submit">

                <div class="form-group col-md-6 height-85">
                    <label for="company">
                        Companies
                    </label>
                    <select class="form-control select" v-model="form.company" id="company">
                        <option value="">Company</option>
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
                    <label for="company">
                        Types
                    </label>
                    <select class="form-control select" v-model="form.type" id="type">
                        <option value="">Type</option>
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
                    <label for="company">
                        Stock update time
                    </label>
                    <select class="form-control select" v-model="form.stock_update_time" id="stock_update_time">
                        <option value="">Stock update time</option>
                        <option v-for="(time, index) in update_times" :value="index">
                            {{ time }}
                        </option>
                    </select>
                    <div v-if="errors && errors.stock_update_time">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.stock_update_time }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Image base url</label>
                    <input type="text" class="form-control col-md-8" id="key"
                           v-model="form.image_base_url">
                    <div v-if="errors && errors.image_base_url">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.key }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label for="company">
                        Login types
                    </label>
                    <select class="form-control select" v-model="form.login_type" id="login_type">
                        <option value="">Type</option>
                        <option v-for="(type, index) in login_types" :value="index">
                            {{ type }}
                        </option>
                    </select>
                    <div v-if="errors && errors.login_type">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.login_type }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Token</label>
                    <input type="text" class="form-control col-md-8" id="token"
                           v-model="form.token">
                    <div v-if="errors && errors.token">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.token }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Usernames</label>
                    <input type="text" class="form-control col-md-8" id="username"
                           v-model="form.username" autocomplete="off">
                    <div v-if="errors && errors.username">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.username }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Password</label>
                    <input type="password" class="form-control col-md-8" id="password"
                           v-model="form.password" autocomplete="off">
                    <div v-if="errors && errors.password">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.password }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Options</label>
                    <textarea class="form-control" name="form.options" id="options" cols="30"
                              v-model="form.options">[]</textarea>
                    <div v-if="errors && errors.options">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.options }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <div class="col-md-12" style="padding-left: 0;">
                        <label>Url</label>
                        <div v-if="errors && errors.urls">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.urls }}
                        </span>
                        </div>
                    </div>
                    <template v-for="(url, index) in urls" :key="index">
                        <div class="col-md-6 height-56" style="padding-left: 0;">
                            <input type="text" class="form-control col-md-8" id="url" v-model="form.urls[index]">
                            <div v-if="errors && errors['urls.' + index]">
                                    <span class="text-danger error validate-size validate-label">
                                        {{ errors['urls.' + index] }}
                                    </span>
                            </div>
                        </div>
                        <div class="col-md-6 height-56">
                            <button type="button" class="btn btn-success" v-if="index === 0"
                                    style="margin-top: 0px; margin-right: 5px;"
                                    @click="addUrlInput()">+
                            </button>
                            <button type="button" class="btn btn-danger fst-remove-button"
                                    v-if="urls.length > 1" @click="removeUrlInput(index)">x
                            </button>
                        </div>
                    </template>
                </div>

                <div class="form-group col-md-6">
                    <label class="col-sm-2 checkbox-inline margin-top-35">
                        <input id="is_active" type="checkbox"
                               v-model="form.is_active">
                        Is active
                    </label>
                    <button type="submit" class="btn btn-success margin-top-25 float-right">Save</button>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
import {reactive} from 'vue'
import {router as Inertia} from '@inertiajs/vue3'

export default {
    name: "FirstStep",
    props: {
        companies: Object,
        types: Object,
        errors: Object,
        login_types: Object,
        update_times: Object
    },
    data() {
        return {
            urls: [{
                url: ''
            }],
            company: null
        }
    },
    setup() {
        const form = reactive({
            company: null,
            type: null,
            username: null,
            password: null,
            image_base_url: null,
            login_type: null,
            token: null,
            options: '{}',
            is_active: false,
            stock_update_time: null,
            urls: []
        })

        function submit() {
            Inertia.post("" + route('integrations.store') + "", form)
        }

        return {form, submit}
    },
    methods: {
        route,

        addUrlInput() {
            this.urls.push({
                url: ''
            })
        },

        removeUrlInput(index) {
            this.urls.splice(index, 1)
        },
    }
}
</script>

<style scoped>
.fst-remove-button {
    margin-top: 0px;
}

.height-85 {
    min-height: 85px;
}

.height-56 {
    min-height: 56px;
}

.margin-top-25 {
    margin-top: 25px;
}
</style>
