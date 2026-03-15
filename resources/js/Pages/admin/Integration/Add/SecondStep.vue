<template>
    <div class="col-md-12" style="margin-top: 10px;">
        <div class="panel panel-bordered panel-body">
            <h3 class="text-center">Downloading files from given urls</h3>
            <ul class="list-group">
                <li class="list-group-item"
                    v-for="(url, index) in integration.urls">
                    <div class="loaders" id="loader-6" v-if="!downloadedUrls.includes(index)">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <span class="badge" v-if="downloadedUrls.includes(index)">
                        <span class="glyphicon glyphicon-ok" aria-hidden="true"></span>
                    </span>
                    {{ index + 1 }}. {{ url }}
                </li>
            </ul>
        </div>
    </div>
</template>

<script>
import {reactive} from "vue";
import {router as Inertia} from '@inertiajs/vue3'

export default {
    name: "SecondStep",
    props: {
        integration: Object,
        errors: Object
    },
    data() {
        return {
            activeIndex: null,
            downloadedUrls: []
        }
    },
    mounted() {
        this.downloadFiles()
    },
    methods: {
        route,
        downloadFiles() {
            let t = this

            $.each(this.integration.urls, function (key, value) {
                const data = reactive({
                    url: value
                })

                t.makeRequestToDownload(key, data)
            });
        },

        async makeRequestToDownload(key, data) {
            let integration = this.integration
            let urls = integration.urls
            let t = this
            return axios.post("" + route('integrations.files.download', integration.id) + "", data)
                .then(response => {
                    t.downloadedUrls.push(key)
                    if (response.status === 200 && t.downloadedUrls.length === urls.length) {
                        Inertia.get(route('integrations.parameters.edit', integration.id))
                    }
                }).catch(error => {
                    alert(error)
                })
        }
    }
}
</script>

<style scoped>
.loaders {
    float: right;
    border-radius: 100%;
    position: relative;
    margin: 0 auto;
}

#loader-6 span {
    margin-right: 2px;
    display: inline-block;
    width: 5px;
    height: 20px;
    background-color: #3498db;
}

#loader-6 span:nth-child(1) {
    animation: grow 1s ease-in-out infinite;
}

#loader-6 span:nth-child(2) {
    animation: grow 1s ease-in-out 0.15s infinite;
}

#loader-6 span:nth-child(3) {
    animation: grow 1s ease-in-out 0.30s infinite;
}

#loader-6 span:nth-child(4) {
    animation: grow 1s ease-in-out 0.45s infinite;
}

@keyframes grow {
    0%, 100% {
        -webkit-transform: scaleY(1);
        -ms-transform: scaleY(1);
        -o-transform: scaleY(1);
        transform: scaleY(1);
    }

    50% {
        -webkit-transform: scaleY(1.8);
        -ms-transform: scaleY(1.8);
        -o-transform: scaleY(1.8);
        transform: scaleY(1.8);
    }
}
</style>
