<template>
    <div class="pr-alert-container col-pr float-right" v-if="contentMessage">
        <div class="pr-alert pr-alert-success margin-zero">
            <div class="pr-alert-icon">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M11 22C4.91765 22 0 17.0824 0 11C0 4.91765 4.91765 0 11 0C17.0824 0 22 4.91765 22 11C22 17.0824 17.0824 22 11 22ZM11 1.29412C5.62941 1.29412 1.29412 5.62941 1.29412 11C1.29412 16.3706 5.62941 20.7059 11 20.7059C16.3706 20.7059 20.7059 16.3706 20.7059 11C20.7059 5.62941 16.3706 1.29412 11 1.29412Z"
                        fill="#FFA3A3"/>
                    <path d="M15.7126 5.37207L16.6275 6.28766L6.2875 16.6277L5.37256 15.7127L15.7126 5.37207Z"
                          fill="#FFA3A3"/>
                    <path d="M6.2875 5.37207L16.6275 15.7121L15.7126 16.6277L5.37256 6.28766L6.2875 5.37207Z"
                          fill="#FFA3A3"/>
                </svg>
            </div>
            <div class="pr-alert-body">
                <div class="pr-alert-header">
                    <p>Error</p>
                </div>
                <div class="pr-alert-content">
                    <p>
                        {{ contentMessage }}
                    </p>
                </div>
            </div>
            <div class="pr-alert-close">
                <span v-on:click="closeAlertMessage">
                    CLOSE
                </span>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Error",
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
