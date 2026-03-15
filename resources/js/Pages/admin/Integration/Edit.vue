<template>
    <div class="col-md-12" style="margin-top: 20px;">
        <div class="panel panel-bordered panel-body">
            <form :action="route('integrations.update', integration.id)" method="POST">
                <input type="hidden" name="_token" :value="csrfToken">
                <input type="hidden" name="_method" value="PUT">

                <div class="form-group col-md-6 height-85">
                    <label for="company">
                        Companies
                    </label>
                    <select class="form-control select" v-model="company" id="company" name="company">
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
                    <select class="form-control select" v-model="type" id="type" name="type">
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
                    <select class="form-control select" v-model="stock_update_time" id="stock_update_time" name="stock_update_time">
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
                           v-model="imageBaseUrl" name="image_base_url">
                    <div v-if="errors && errors.image_base_url">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.image_base_url }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label for="company">
                        Login types
                    </label>
                    <select class="form-control select" v-model="login_type" id="login_type" name="login_type">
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
                           v-model="token" name="token">
                    <div v-if="errors && errors.token">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.token }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Username</label>
                    <input type="text" class="form-control col-md-8" id="username"
                           v-model="username" autocomplete="off" name="username">
                    <div v-if="errors && errors.username">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.username }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Password</label>
                    <input type="password" class="form-control col-md-8" id="password"
                           v-model="password" autocomplete="off" name="password">
                    <div v-if="errors && errors.password">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.password }}
                        </span>
                    </div>
                </div>

                <div class="form-group col-md-6 height-85">
                    <label>Options</label>
                    <textarea class="form-control" id="options" cols="30"
                              v-model="options" name="options">[]</textarea>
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
                            <input type="text" class="form-control col-md-8" id="url" v-model="urls[index]"
                                   :name="'urls[' + index + ']'">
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
                        <input type="hidden" name="is_active" value="0">
                        <input id="is_active" type="checkbox"
                               v-model="is_active" name="is_active" value="1">
                        Is active
                    </label>
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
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
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? ''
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
            stock_update_time: null,
            csrfToken: null
        }
    },
    methods: {
        route,

        addUrlInput() {
            this.urls.push('')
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
