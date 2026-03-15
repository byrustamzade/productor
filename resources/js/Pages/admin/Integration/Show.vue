<template>
    <div class="col-md-6" style="margin-top: 10px; padding: 0;">
        <div class="panel panel-bordered panel-body" style="padding: 0;">
            <div class="col-md-12" style="padding: 20px;">
                <h3 class="pr-color-secondary">
                    Parameters
                    <InertiaLink :href="route('integrations.history.view', integration.id)" class="btn btn-primary"
                                 style="float: right;">
                        History
                    </InertiaLink>
                    <InertiaLink :href="route('integrations.parameters.edit', integration.id)" class="btn btn-secondary"
                                 style="float: right; margin-right: 10px;">
                        Edit
                    </InertiaLink>
                </h3>
                <table id="dataTable" class="table pr-table">
                    <tbody>
                    <tr v-for="field in fields" :key="field">
                        <td style="color: #959595;">{{ field.display_name }}</td>
                        <td style="color: black;">{{
                                integration.parameters && integration.parameters[field.key] ?
                                    integration.parameters[field.key] :
                                    'null'
                            }}
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6" style="margin-top: 10px;">
        <div class="panel panel-bordered panel-body" style="padding: 0;">
            <div class="col-md-12" style="padding: 20px;">
                <h3 class="pr-color-secondary">
                    Details
                    <InertiaLink :href="route('integrations.edit', integration.id)" class="btn btn-secondary"
                                 style="float: right;">
                        Edit
                    </InertiaLink>
                </h3>
                <table class="table">
                    <tbody>
                    <tr>
                        <td style="color: #959595;">Id</td>
                        <td style="color: black;">{{ integration.id }}</td>
                    </tr>
                    <tr>
                        <td style="color: #959595;">Company</td>
                        <td style="color: black;">{{ integration.company.description ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="color: #959595;">Is active</td>
                        <td style="color: black;">{{ integration.is_active === 1 ? 'Yes' : 'No' }}</td>
                    </tr>
                    <tr>
                        <td style="color: #959595;">Validated</td>
                        <td style="color: black;">{{ integration.validated === 1 ? 'Yes' : 'No' }}</td>
                    </tr>
                    <tr>
                        <td style="color: #959595;">Integration type</td>
                        <td style="color: black;">{{ integration.type ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="color: #959595;">Login type</td>
                        <td style="color: black;">{{ integration.login_type ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="color: #959595;">Username</td>
                        <td style="color: black;">{{ integration.username ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="color: #959595;">Token</td>
                        <td style="color: black;">{{ integration.token ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="color: #959595;">Options</td>
                        <td style="color: black;">{{ integration.options ?? '' }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6" style="margin-top: 10px;">
        <div class="panel panel-bordered panel-body">
            <div class="col-md-12">
                <h3 class="pr-color-secondary">
                    Urls
                    <InertiaLink :href="route('integrations.edit', integration.id)" class="btn btn-secondary"
                                 style="float: right;">
                        Edit
                    </InertiaLink>
                </h3>
                <table class="table">
                    <tbody>
                    <tr v-for="(url, index) in integration.urls">
                        <td style="color: black;">{{ index + 1 }}. {{ url }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <success-alert v-if="flash && flash.success" :message="flash.success"></success-alert>
    <div class="col-md-12" style="margin-top: 10px; padding: 0;" v-if="error_values.length > 0">
        <div class="panel panel-bordered panel-body" style="max-height: 200px; overflow: scroll;">
            <h3 class="text-danger">Please check this products. There is problems with integrations:</h3>
            <ul>
                <li class="col-md-6" v-for="value in error_values">{{ value }}</li>
            </ul>
        </div>
    </div>
    <div class="col-md-12" style="margin-top: 10px; padding: 0;" v-if="content.length > 1">
        <div class="panel panel-bordered panel-body" style="padding: 0;">
            <div class="col-md-12" style="padding: 10px 15px;" v-if="!integration.validated">
                <InertiaLink :href="route('integrations.validation.view', integration.id)" class="btn btn-secondary"
                             style="float: right;">
                    Validate
                </InertiaLink>
            </div>
            <pre>{{ JSON.stringify(content, null, 4) }}</pre>
        </div>
    </div>
</template>

<script>
export default {
    name: "Show",
    props: {
        integration: Object,
        content: Object,
        flash: Object,
        fields: Object,
        error_values: Object
    },
    methods: {
        route
    }
}
</script>
<style scoped>
.table > tbody > tr:first-child > td {
    border-top: none;
}

.table > tbody > tr > td:first-child {
    width: 200px;
}

pre {
    background-color: rgba(11, 11, 86, 1);
    color: rgba(255, 255, 255, 1);
    height: 1100px;
    white-space: pre-wrap; /* css-3 */
    white-space: -moz-pre-wrap; /* Mozilla, since 1999 */
    white-space: -pre-wrap; /* Opera 4-6 */
    white-space: -o-pre-wrap; /* Opera 7 */
    word-wrap: break-word; /* Internet Explorer 5.5+ */
}
</style>
