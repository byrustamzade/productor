<template>
    <div class="col-md-12" style="margin-top: 20px;">
        <div class="panel panel-bordered panel-body">
            <form @submit.prevent="submit">

                <div class="form-group col-md-6 height-85">
                    <label for="company">
                        Companies
                    </label>
                    <select class="form-control select" v-model="company" id="company">
                        <option value="">Company</option>
                        <option v-for="companyValue in companies" :value="companyValue.id">
                            {{ companyValue.description }}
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
                    <select class="form-control select" v-model="type" id="type">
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
                    <select class="form-control select" v-model="stock_update_time" id="stock_update_time">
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
                    <input type="text" class="form-control col-md-8" id="image_base_url"
                           v-model="imageBaseUrl">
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
                    <select class="form-control select" v-model="login_type" id="login_type">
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
                           v-model="token">
                    <div v-if="errors && errors.token">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.token }}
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
                    <label>Password</label>
                    <input type="password" class="form-control col-md-8" id="password"
                           v-model="password" autocomplete="off">
                    <div v-if="errors && errors.password">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.password }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Options</label>
                    <textarea class="form-control" id="options" cols="30"
                              v-model="options">[]</textarea>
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
                            <input type="text" class="form-control col-md-8" id="url" v-model="urls[index]">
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
                               v-model="is_active">
                        Is active
                    </label>
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
import {reactive} from "vue";
import {Inertia} from "@inertiajs/inertia";

export default {
    name: "Edit",
    props: {
        companies: Object,
        types: Object,
        login_types: Object,
        integration: Object,
        update_times: Object,
        errors: Object
    },
    created: function () {
        this.company = this.integration.company_id
        this.username = this.integration.username
        this.password = null
        this.type = this.integration.type
        this.login_type = this.integration.login_type
        this.token = this.integration.token
        this.is_active = this.integration.is_active === 1
        this.urls = this.integration.urls
        this.imageBaseUrl = this.integration.image_base_url
        this.options = this.integration.options ?? '{}'
        this.stock_update_time = this.integration.stock_update_time
    },
    data() {
        return {
            urls: null,
            company: null,
            imageBaseUrl: null,
            username: null,
            password: null,
            type: null,
            login_type: null,
            token: null,
            is_active: false,
            options: null,
            stock_update_time: null
        }
    },
    methods: {
        route,

        addUrlInput() {
            this.urls.push('')
        },

        submit() {
            const form = reactive({
                urls: this.urls,
                company: this.company,
                image_base_url: this.imageBaseUrl,
                username: this.username,
                password: this.password,
                type: this.type,
                login_type: this.login_type,
                token: this.token,
                is_active: this.is_active,
                options: this.options,
                stock_update_time: this.stock_update_time
            })

            Inertia.put("" + route('integrations.update', this.integration.id) + "", form)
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
</style>
