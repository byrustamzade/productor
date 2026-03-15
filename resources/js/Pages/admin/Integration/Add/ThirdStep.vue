<template>
    <error-modal v-if="flash && flash.error" :message="flash.error"></error-modal>
    <div class="col-md-12" style="margin-top: 10px; min-height: 90px">
        <div class="panel panel-bordered panel-body parameter-buttons col-md-12">
            <div class="form-group col-md-12 height-85">
                <button v-on:click="insertToInput" class="btn btn-primary margin-right-10" value=">>">
                    Collection
                </button>
                <button v-on:click="insertToInput" class="btn btn-primary margin-right-10" value="||">
                    Or
                </button>
                <button v-on:click="insertToInput" class="btn btn-primary margin-right-10" value="#variants#">
                    Variants
                </button>
                <button v-on:click="insertToInput" class="btn btn-primary margin-right-10" value="#n#">
                    Dynamic number
                </button>
                <button v-on:click="insertToInput" class="btn btn-primary margin-right-10" value="=>">
                    Multi field
                </button>
                <button v-on:click="insertToInput" class="btn btn-primary margin-right-10" value="@@@">
                    Looper
                </button>
            </div>
        </div>
    </div>
    <form @submit.prevent="submit">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="panel panel-bordered panel-body">
                        <div class="form-group col-md-12 height-85" v-for="field in fields" :key="field">
                            <label>{{ field.display_name }}</label>
                            <input v-on:focus="focusedItem" type="text" class="form-control col-md-8" :id="field.key"
                                   v-model="integration.parameters[field.key]" v-on:change="fieldChanged(field.key)">
                            <div v-if="errors && errors[field.key]">
                        <span class="text-danger error validate-size validate-label">
                            {{ errors[field.key] }}
                        </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="panel panel-bordered panel-body" style="position: fixed; z-index: 999;">
                        <div class="col-md-4">
                            <div class="suggestions">
                                <div class="suggestion" v-for="key in available_keys">
                                    <button class="btn btn-secondary" v-on:click="insertToInput" :value="key">
                                        {{ key }}
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <pre>{{ JSON.stringify(content, null, 4) }}</pre>
                        </div>
                    </div>
                </div>
                <div class="col-md-12" style="margin-top: 20px;">
                    <div class="col-md-6" style="padding-left: 0;">
                        <div class="panel panel-bordered panel-body">
                            <div class="form-group">
                                <button type="submit" class="btn btn-success">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</template>

<script>
import {reactive} from "vue";
import {router as Inertia} from "@inertiajs/vue3";

export default {
    name: "ThirdStep",
    props: {
        integration: Object,
        content: Object,
        available_keys: Object,
        errors: Object,
        flash: Object,
        fields: Object
    },
    data() {
        return {
            focusedElement: null,
            aKeys: null
        }
    },
    created: function () {
        this.aKeys = this.available_keys
        this.changeVariantsContent(this.integration.parameters['variants'])
    },
    methods: {
        route,
        clearFlashMessage() {
            this.flash.error = null
        },
        insertToInput(e) {
            e.preventDefault()
            if (this.focusedElement) {
                let oldValue = this.integration.parameters[this.focusedElement]
                let currentValue = oldValue != null ? oldValue + ' ' : ''
                let value = currentValue + e.target.value + ' '
                let rule = /\s{1,}/g;
                this.integration.parameters[this.focusedElement] = value.split(rule).join(" ");
                document.getElementById(this.focusedElement).focus()
            }
        },
        focusedItem(e) {
            this.focusedElement = e.target.id
        },
        submit() {
            const form = reactive({
                parameters: this.integration.parameters
            })

            Inertia.post("" + route('integrations.parameters.store', this.integration.id) + "", form)
        },
        fieldChanged(key) {
            if (key === 'variants') {
                let variantVal = this.integration.parameters[key];
                this.changeVariantsContent(variantVal)
            }
        },
        changeVariantsContent(val) {
            this.aKeys.forEach((item, index) => {
                this.aKeys[index] = item.replace(val, '#variants#')
            })
        }
    }
}
</script>

<style scoped>
.margin-right-10 {
    margin-right: 10px;
}

.parameter-buttons {
    position: fixed;
    z-index: 999;
}

.suggestions {
    width: 100%;
    height: calc(100vh - 250px);
    float: left;
    overflow-y: scroll;
}

.suggestion {
    float: left;
    margin-right: 10px;
}

pre {
    background-color: rgba(11, 11, 86, 1);
    color: rgba(255, 255, 255, 1);
    height: calc(100vh - 250px);
    white-space: pre-wrap; /* css-3 */
    white-space: -moz-pre-wrap; /* Mozilla, since 1999 */
    white-space: -pre-wrap; /* Opera 4-6 */
    white-space: -o-pre-wrap; /* Opera 7 */
    word-wrap: break-word; /* Internet Explorer 5.5+ */
}
</style>
