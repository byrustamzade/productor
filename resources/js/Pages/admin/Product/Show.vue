<template>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>

    <div class="container" style="margin-top: 10px; padding: 0;">
        <div class="row">
            <div class="col-xl-6 col-lg4">
                <div class="panel panel-bordered panel-body" style="padding: 0; display: flex;">
                    <div class="product-shw-img-block">
                        <img class="product-shw-main-img"
                             :src="big_img" alt="image">
                        <div class="product-shw-other-img">
                            <template v-for="image in product['images']">
                                <img class="product-shw-small-img"
                                     :src="image['s3_url'] ?? image['original_url']"
                                     alt="image"
                                     v-on:click="changeMainImage(image['s3_url'] ?? image['original_url'])"
                                     style="cursor: pointer;">
                            </template>
                        </div>
                    </div>
                    <div class="product-shw-content">
                        <div class="col-md-12">
                            <p style="float:left; margin-right: 10px;">
                                Company:
                                <span v-if="product.company" style="text-transform: uppercase;">
                                    {{ product.company.description }}
                                </span>
                            </p>
                            <p style="float:left;">
                                Barcode:
                                <span style="text-transform: uppercase;">
                                    {{ product.barcode }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-12">
                            <h3>{{ product.name }}</h3>
                        </div>
                        <div class="col-md-12 pr-bottom-line" style="padding-bottom: 15px;">
                            <template v-if="product.discount_price !== 0 && product.discount_price !== product.price">
                                <span class="pr-price">
                                    {{ product.discount_price }}
                                </span>
                                <span class="pr-price pr-old-price">
                                    {{ product.price }}
                                </span>
                            </template>
                            <span class="pr-price" v-else>
                                {{ product.price }}
                            </span>
                        </div>
                        <div class="col-md-12 pr-bottom-line" style="padding-top: 15px;">
                            <ul class="pr-details">
                                <li>
                                    <span>Category:</span>
                                    <span v-if="product.category">
                                        {{ product.category.display_name || product.category.name }}
                                    </span>
                                    <span v-else class="text-danger">unknown</span>
                                </li>
                                <li><span>Code:</span><span>{{ product.code }}</span></li>
                                <li><span>Family code:</span><span>{{ product.family_code }}</span></li>
                                <li><span>Brand:</span><span>{{ product.brand.description }}</span></li>
                                <li>
                                    <span>Quantity:</span>
                                    <span :class="{'text-danger': product.quantity === 0}">
                                        {{ product.quantity }}
                                    </span>
                                </li>
                                <li><span>Slug:</span><span>{{ product.slug }}</span></li>
                                <li v-for="variant in product.variants">
                                    <span>
                                        {{ variant.feature.name }}:
                                    </span>
                                    <span>
                                        {{ variant.display_name || variant.name }}
                                    </span>
                                </li>

                                <li v-for="(value, key) in product.extra_data">
                                    <span style="text-transform: capitalize;">
                                        {{ key }}:
                                    </span>
                                    <span>
                                        {{ value }}
                                    </span>
                                </li>

                                <li><span>Gender:</span>
                                    <span v-if="product.gender">{{ product.gender.slugged_display_name }}</span>
                                    <span v-else></span>
                                </li>
                                <li><span>Created at:</span><span>{{ product.created_at }}</span></li>
                                <li><span>Updated at:</span><span>{{ product.updated_at }}</span></li>
                                <li>
                                    <span>Is disabled:</span>
                                    <span class="text-warning" v-if="product.is_disabled">
                                        Yes
                                    </span>
                                    <span v-else>
                                        No
                                    </span>
                                </li>
                                <li v-if="product.is_disabled || product.approved">
                                    <span style="float: left;">Disable reason:</span>
                                    <span class="text-warning" style="float: left;" v-html="approve_problem">
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-12 pr-bottom-line" v-if="product.short_description">
                            {{ product.short_description }}
                        </div>

                        <div class="col-md-12 pr-bottom-line">
                            <form id="search-filter" @submit.prevent="sendToPartner" style="float: left;">
                                <button type="submit" class="btn btn-success margin-top-25">Send to partner
                                </button>
                            </form>
                            <span
                                :class="{'pr-info': true, 'pr-info-secondary': product.approved, 'pr-info-primary': !product.approved}"
                                style="float: right;">
                                <i class="voyager-check" v-if="product.approved"></i>
                                <i class="voyager-x" v-else></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg4" v-if="product.long_description">
                <div class="panel panel-bordered panel-body" v-html="product.long_description">
                </div>
            </div>

            <div class="col-xl-6 col-lg4" style="margin-top: 10px;">
                <div class="panel panel-bordered panel-body" style="padding: 0;">
                    <div class="col-md-12" style="padding: 10px;">
                        <h4>Family products</h4>
                        <div class="product-shw-small-pr" v-for="family_product in product.family_products">

                            <InertiaLink :href="route('products.show', family_product.id)"
                                         v-if="family_product.id !== product.id">
                                <img class="product-shw-small-pr-img"
                                     v-if="family_product['images'] && family_product['images'][0]"
                                     :src="family_product['images'][0]['s3_url'] ?? family_product['images'][0]['original_url']"
                                     alt="image">
                                <img class="product-shw-small-pr-img" v-else src="#" alt="">
                                <h5 class="product-shw-small-pr-name">
                                    {{ family_product.name }}
                                </h5>
                            </InertiaLink>
                            <template v-else>
                                <img class="product-shw-small-pr-img"
                                     v-if="family_product['images'] && family_product['images'][0]"
                                     :src="family_product['images'][0]['s3_url'] ?? family_product['images'][0]['original_url']"
                                     alt="image">
                                <img class="product-shw-small-pr-img" v-else src="#" alt="">
                                <h5 class="product-shw-small-pr-name">
                                    {{ family_product.name }}
                                </h5>
                            </template>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg4" style="margin-top: 0;" v-if="product.child_products.length > 0">
                <div class="panel panel-bordered panel-body" style="padding: 0;">
                    <div class="col-md-12" style="padding: 10px;">
                        <h4>Child products</h4>
                        <div class="product-shw-small-pr" v-for="child_product in product.child_products">

                            <InertiaLink :href="route('products.show', child_product.id)"
                                         v-if="child_product.id !== product.id">
                                <img class="product-shw-small-pr-img"
                                     v-if="child_product['images'] && child_product['images'][0]"
                                     :src="child_product['images'][0]['s3_url'] ?? child_product['images'][0]['original_url']"
                                     alt="image">
                                <img class="product-shw-small-pr-img" v-else src="#" alt="">
                                <h5 class="product-shw-small-pr-name">
                            <span class="child-product-variant" v-for="variant in child_product['variants']">
                                {{ variant.feature.name }} : {{ variant.display_name || variant.name }}
                            </span>
                                    <br>
                                    <span class="child-product-name">{{ child_product.name }}</span>
                                </h5>
                            </InertiaLink>
                            <template v-else>
                                <img class="product-shw-small-pr-img"
                                     v-if="child_product['images'] && child_product['images'][0]"
                                     :src="child_product['images'][0]['s3_url'] ?? child_product['images'][0]['original_url']"
                                     alt="image">
                                <img class="product-shw-small-pr-img" v-else src="#" alt="">
                                <h5 class="product-shw-small-pr-name">
                            <span class="child-product-variant" v-for="variant in child_product['variants']">
                                {{ variant.feature.name }} : {{ variant.display_name || variant.name }}
                            </span>
                                    <br>
                                    <span class="child-product-name">{{ child_product.name }}</span>
                                </h5>
                            </template>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import {router as Inertia} from "@inertiajs/vue3";

export default {
    name: "Show",
    props: {
        flash: Object,
        product: Object,
        approve_problem: null
    },
    data() {
        return {
            big_img: null,
        }
    },
    created: function () {
        this.big_img = this.product['images'] && this.product['images'][0] ?
            (this.product['images'][0]['s3_url'] ?? this.product['images'][0]['original_url']) : '#'
    },
    methods: {
        route,
        sendToPartner() {
            Inertia.post("" + route('products.send-to-partner', this.product.id) + "")
        },
        changeMainImage(url) {
            this.big_img = url
        }
    }
}
</script>

<style scoped>
.table {
    margin-top: 10px;
}

.table > tbody > tr:first-child > td {
    border-top: none;
}

.table > tbody > tr > td:first-child {
    width: 200px;
}

.product-shw-img-block {
    width: 422px;
    padding: 10px;
    float: left;
}

.product-shw-main-img {
    width: 402px;
    height: 602px;
    margin-bottom: 10px;
    border-radius: 4px;
}

.product-shw-small-img {
    width: 40px;
    height: 60px;
    float: left;
    margin-right: 10px;
    border-radius: 4px;
}

.product-shw-content {
    flex-grow: 1;
    padding: 10px;
    float: left;
}

.product-shw-small-pr {
    width: 224px;
    height: 302px;
    float: left;
    margin-right: 13px;
    border: solid 1px #EAEAEA;
    border-radius: 4px;
    margin-bottom: 10px;
}

.product-shw-small-pr:last-child {
    margin-right: 0;
}

.product-shw-small-pr-img {
    border-top-left-radius: 4px;
    border-top-right-radius: 4px;
    width: 100%;
    height: 219px;
    object-fit: cover;
    object-position: top;
}

.product-shw-small-pr-name {
    padding-left: 10px;
    line-height: 1.5;
    margin-top: 8px;
    overflow-y: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
}


.child-product-name {
    width: 100%;
}

.child-product-variant {
    float: left;
    margin-right: 5px;
}

.pr-price {
    color: #E50E38;
    font-weight: 300;
    font-size: 30px;
    margin-right: 25px;
}

.pr-old-price {
    color: #d9dbec;
    text-decoration: line-through;
}

.pr-bottom-line {
    border-bottom: 1px solid #e50e3829;
    padding-top: 15px;
    padding-bottom: 15px;
}

.pr-bottom-line:first-child {
    padding-top: 0;
}

.pr-bottom-line:last-child {
    border-bottom: none;
}

.pr-details {
    margin: 0;
    padding-left: 0;
    padding-top: 10px;
    padding-bottom: 10px;
    list-style: none;
}

.pr-details li {
    margin-bottom: 10px;
}

.pr-details li span:first-child {
    font-weight: 500;
    color: #232b37;
    width: 120px;
    display: inline-block;
}

</style>
