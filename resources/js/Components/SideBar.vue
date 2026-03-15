<template>
    <ul class="nav navbar-nav">
        <li v-for="(item, i) in menu_items" :class="{'active': isActive === item.id}" :test="classes(item)">
            <InertiaLink :href="item.children.length > 0 ? '#' + item.id + '-dropdown-element' : route(item.route)"
                         :aria-expanded="item.children.length > 0 ? String(item.active) : false"
                         v-on:click="routeChanged(item)">
                <span :class="'icon ' + item.icon_class"></span>
                <span class="title">{{ item.title }}</span>
            </InertiaLink>
            <div v-if="item.children.length > 0" :id="item.id+'-dropdown-element'"
                 :class="'panel-collapse collapse' + (item.active ? ' in' : ' ')">
                <div class="panel-body">
                    <sidebar-menu :items="item.children"></sidebar-menu>
                </div>
            </div>
        </li>
    </ul>
</template>
<script>
export default {
    name: 'SideBar',
    props: {
        items: null
    },
    data() {
        return {
            menu_items: null,
            isActive: null
        }
    },
    created: function () {
        if (typeof this.items == 'string') {
            this.menu_items = JSON.parse(this.items)
        } else {
            this.menu_items = this.items
        }
    },
    methods: {
        route,
        routeChanged(item) {
            this.isActive = item.id
        },
        classes(item) {
            if (this.isActive === null && window.location.href === route(item.route)) {
                this.isActive = item.id
            }
        },
        color: function (item) {
            if (item.color && item.color != '#000000') {
                return item.color;
            }

            return '';
        }
    }
};
</script>
