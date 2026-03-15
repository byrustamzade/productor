<template>
    <nav aria-label="..." v-if="total > 0" class="pagination-nav">
        <span style="float: left; margin-top: 5px;">Total: {{ total }} items</span>
        <ul class="pr-pagination" v-if="links.length > 3">
            <li v-for="(link, k) in links" :key="k" :class="{ 'page-item': true, 'active': link.active}">
                <span v-if="link.url === null" class="page-link disabled-link" v-html="link.label"></span>
                <span v-else-if="link.active" class="page-link" v-html="link.label"></span>
                <InertiaLink v-else :href="link.url" class="page-link" v-html="link.label"></InertiaLink>
            </li>
        </ul>
    </nav>
</template>

<script>
export default {
    name: "Pagination",
    props: {
        links: Array,
        total: 0
    }
}
</script>
