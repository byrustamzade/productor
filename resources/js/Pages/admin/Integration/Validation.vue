<template>
    <error-alert v-if="flash && flash.error" :message="flash.error"></error-alert>
    <div class="row">
        <div class="col-md-12" style="margin-top: 10px; padding: 0; margin-bottom: 0;">
            <div class="col-md-12">
                <div class="panel panel-bordered panel-body">
                    <InertiaLink :href="route('integrations.show', integration.id)" class="btn btn-secondary"
                                 style="float: left;">
                        Edit data
                    </InertiaLink>
                    <form @submit.prevent="submit">
                        <button type="submit" class="btn btn-success" style="float: right;">Validate</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-12" style="margin-top: 10px; padding: 0; margin-bottom: 0;">
            <div class="col-md-12">
                <div class="panel panel-bordered panel-body">
                    <div class="col-md-3" v-for="(parameter, index) in parameters">
                        <h4>{{ index }}</h4>
                        <ul>
                            <li v-for="value in parameter">
                                {{ value }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <template v-for="productFamily in products">
            <div class="col-md-4">
                <div class="product-container">
                    <div class="col-md-12">
                        <div class="col-md-4">
                            <img class="product-img"
                                 v-if="productFamily[0] && productFamily[0]['images'] && productFamily[0]['images'][0]"
                                 :src="productFamily[0]['images'][0]" alt="image">
                            <img v-else src="qwert" alt="">
                        </div>
                        <div class="col-md-8" style="padding-left: 10px; text-align: right;">
                            <h4 v-if="productFamily[0] && productFamily[0]['name']">{{ productFamily[0]['name'] }}</h4>
                            <h4 v-else>Unknown header</h4>
                            <h6 v-if="productFamily[0] && productFamily[0]['code']">Code: {{
                                    productFamily[0]['code']
                                }}</h6>
                            <h6 v-else>Code: Unknown code</h6>
                        </div>
                        <div class="col-md-8" style="padding-left: 10px; text-align: right;">
                            <h5 v-if="productFamily[0] && productFamily[0]['categories']">
                                {{ productFamily[0]['categories'] }}</h5>
                            <h5 v-else>Unknown category</h5>
                        </div>
                        <div class="col-md-8" style="padding-left: 10px; text-align: right;">
                            <div v-html="productFamily[0] && productFamily[0]['long_description']"></div>
                        </div>
                        <div class="col-md-12" style="padding-left: 0; margin-top: 10px;">
                            <template v-for="(product, key) in productFamily">
                                <div class="col-md-2 product-options-view" v-if="key !== 0">
                                    <div class="col-md-12">
                                        <img class="family-product-img"
                                             v-if="product && product['images'] && product['images'][0]"
                                             :src="product['images'][0]" alt="image">
                                        <img v-else src="qwert" alt="">
                                        <template v-for="option in options">
                                            <span class="product-option"
                                                  v-if="option && product && product[option['key']]">
                                                {{ option['key'] }} : {{ product[option['key']] }}
                                            </span>
                                            <span v-else>
                                                {{ option['key'] }} : unknonwn
                                            </span>
                                        </template>
                                        <span class="product-option"
                                              v-if="product && product['gender']">
                                            gender : {{ product['gender'] }}
                                        </span>
                                        <span v-else>
                                            gender : unknonwn
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                </div>
            </div>
        </template>
    </div>
</template>

<script>
import {router as Inertia} from "@inertiajs/vue3";

export default {
    name: "Validation.vue",
    props: {
        integration: Object,
        products: Object,
        options: Object,
        parameters: Object,
        flash: Object,
        errors: Object
    },
    methods: {
        route,
        submit() {
            Inertia.post("" + route('integrations.validate', this.integration.id) + "")
        },
    }
}
</script>

<style scoped>
.product-img {
    width: 240px;
    height: 350px;
}

.family-product-img {
    width: 60px;
    height: 75px;
}

.product-option {
    width: 100%;
    float: left;
}

.product-option:first-child {
    padding-bottom: 5px;
    border-bottom: 1px solid;
}

.product-options-view:first-child {
    padding-left: 0;
}

.product-container {
    margin-top: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
    box-shadow: 0 2px 10px rgb(11 11 86/15%);
    float: inherit;
    background: white;
    height: 600px;
    overflow-y: scroll;
}
</style>
