<template>
    <h1 style="text-align: center;">Welcome to PRODUCTOR</h1>
    <div class="col-md-12">
        <div class="panel panel-bordered panel-body">
            <line-chart :colors="['#0B0B56']" :data="product_totals_by_company.line_chart"></line-chart>
        </div>
    </div>
    <div class="col-md-12">
        <div class="panel panel-bordered panel-body">
            <div class="col-md-3" v-for="companyProduct in product_totals_by_company.pie_chart">
                <pie-chart :colors="['#0B0B56','#28C76F', '#E50E38']" :data="companyProduct.chart_data"></pie-chart>
                <h3 style="text-align: center;">{{ companyProduct.company }}</h3>
            </div>
        </div>
    </div>

</template>

<script>
export default {
    name: "Browse",
    props: {
        product_totals: Object,
        product_totals_by_company: Object
    }
}
</script>

<style scoped>

</style>
