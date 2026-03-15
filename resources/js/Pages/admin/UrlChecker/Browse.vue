<template>
    <div class="col-md-12 col-pr">
        <div class="panel panel-bordered panel-body" style="padding-left: 0;">
            <form @submit.prevent="submit">

                <div class="form-group col-md-6 height-85">
                    <label>Url</label>
                    <input type="text" class="form-control col-md-8" id="url"
                           v-model="url">
                    <div v-if="errors && errors.url">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors.url }}
                        </span>
                    </div>
                </div>
                <div class="form-group col-md-6 height-85" style="padding-top: 20px;">
                    <button type="submit" class="btn btn-secondary margin-top-25">Check</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-12 col-pr" v-if="response">
        <div class="panel panel-bordered panel-body" style="padding-left: 0;">
            <table class="table" v-if="!response.error">
                <tbody>
                <tr>
                    <td class="product-shw-td-header">Error</td>
                    <td class="product-shw-td-body">
                        <span v-if="response.error" class="text-danger">Yes</span>
                        <span v-else class="text-success">No</span>
                    </td>
                </tr>
                <tr>
                    <td class="product-shw-td-header">Message</td>
                    <td class="product-shw-td-body">{{ response.message }}</td>
                </tr>
                <tr>
                    <td class="product-shw-td-header">Content type</td>
                    <td class="product-shw-td-body">{{ response.content_type }}</td>
                </tr>
                <tr>
                    <td class="product-shw-td-header">Status code</td>
                    <td class="product-shw-td-body">
                        <span v-if="response.status_code === 200" class="text-success">{{ response.status_code }}</span>
                        <span v-else class="text-danger">{{ response.status_code }}</span>
                    </td>
                </tr>
                <tr>
                    <td class="product-shw-td-header">Response</td>
                    <td class="product-shw-td-body">{{ response.body }}</td>
                </tr>
                </tbody>
            </table>
            <table class="table" v-else>
                <tbody>
                <tr>
                    <td class="product-shw-td-header">Error</td>
                    <td class="product-shw-td-body">
                        <span v-if="response.error" class="text-danger">Yes</span>
                        <span v-else class="text-success">No</span>
                    </td>
                </tr>
                <tr>
                    <td class="product-shw-td-header">Message</td>
                    <td class="product-shw-td-body">{{ response.message }}</td>
                </tr>
                <tr>
                    <td class="product-shw-td-header">Error message</td>
                    <td class="product-shw-td-body">{{ response.error_message }}</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>
import {reactive} from "vue";
import {router as Inertia} from "@inertiajs/vue3";

export default {
    name: "Browse",
    props: {
        errors: Object,
        response: null
    },
    data() {
        return {
            url: null
        }
    },
    methods: {
        route,

        submit() {
            const form = reactive({
                url: this.url,
            })

            Inertia.post("" + route('url-checker.check') + "", form)
        },
    }
}
</script>

<style scoped>

</style>
