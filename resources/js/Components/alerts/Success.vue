<template>
    <transition name="fade">
        <div class="pr-alert-container col-pr float-right" v-if="contentMessage">
            <div class="pr-alert pr-alert-success margin-zero">
                <div class="pr-alert-icon">
                    <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M11.16 22.32C4.98918 22.32 0 17.3308 0 11.16C0 4.98918 4.98918 0 11.16 0C17.3308 0 22.32 4.98918 22.32 11.16C22.32 17.3308 17.3308 22.32 11.16 22.32ZM11.16 1.31294C5.71129 1.31294 1.31294 5.7113 1.31294 11.16C1.31294 16.6087 5.71129 21.0071 11.16 21.0071C16.6087 21.0071 21.0071 16.6087 21.0071 11.16C21.0071 5.7113 16.6087 1.31294 11.16 1.31294Z"
                            fill="#9BFDC7"/>
                        <path
                            d="M9.84899 16.017L4.1377 10.3057L5.05675 9.38663L9.84899 14.1789L17.2671 6.76074L18.1862 7.6798L9.84899 16.017Z"
                            fill="#9BFDC7"/>
                    </svg>
                </div>
                <div class="pr-alert-body">
                    <div class="pr-alert-header">
                        <p>SUCCESS</p>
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
    </transition>
</template>

<script>
export default {
    name: "Success",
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
    background-color: #28C76F;
}
</style>
