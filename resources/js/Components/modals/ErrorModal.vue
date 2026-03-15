<template>
    <div class="pr-modal" v-if="contentMessage">
        <div class="pr-modal-content">
            <div class="pr-modal-header">
                <p class="pr-modal-error-header">Error</p>
                <span class="btn btn-secondary pr-modal-close" v-on:click="closeAlertMessage">
                    CLOSE
                </span>
            </div>
            <div class="pr-modal-body">
                <p v-html="contentMessage"></p>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ErrorModal",
    props: {
        message: null
    },
    data() {
        return {
            contentMessage: null
        }
    },
    watch: {
        message() {
            this.setAlertMessage()
        }
    },
    mounted: function () {
        this.setAlertMessage()
    },
    methods: {
        setAlertMessage() {
            this.contentMessage = this.message
        },
        closeAlertMessage() {
            this.contentMessage = null
        }
    }
}
</script>

<style scoped>
.pr-alert-icon {
    background-color: #FF4E4E;
}
</style>
