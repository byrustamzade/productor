<template>
    <div class="pr-alert-container col-pr float-right" v-if="contentMessage">
        <div class="pr-alert pr-alert-success margin-zero">
            <div class="pr-alert-icon">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M11 22C4.91765 22 0 17.0824 0 11C0 4.91765 4.91765 0 11 0C17.0824 0 22 4.91765 22 11C22 17.0824 17.0824 22 11 22ZM11 1.29412C5.62941 1.29412 1.29412 5.62941 1.29412 11C1.29412 16.3706 5.62941 20.7059 11 20.7059C16.3706 20.7059 20.7059 16.3706 20.7059 11C20.7059 5.62941 16.3706 1.29412 11 1.29412Z"
                        fill="#FFE8B9"/>
                    <path d="M10.353 15.5293H11.6471V16.8234H10.353V15.5293Z" fill="#FFE8B9"/>
                    <path d="M11.3883 14.2356H10.6119L10.353 9.05911V5.17676H11.6471V9.05911L11.3883 14.2356Z"
                          fill="#FFE8B9"/>
                </svg>
            </div>
            <div class="pr-alert-body">
                <div class="pr-alert-header">
                    <p>Warning</p>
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
    name: "Warning",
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
    background-color: #FFAB03;
}
</style>
