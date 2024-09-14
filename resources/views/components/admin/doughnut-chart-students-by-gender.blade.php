@props(['data'])

<div id="studentChartByGender" style="min-height: 300px;" class="echart"></div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        echarts.init(document.querySelector("#studentChartByGender")).setOption({
            tooltip: {
                trigger: 'item'
            },
            legend: {
                top: '5%',
                left: 'center'
            },
            series: [{
                name: 'Gender',
                type: 'pie',
                radius: ['40%', '70%'],
                avoidLabelOverlap: false,
                label: {
                    show: false,
                    position: 'center'
                },
                emphasis: {
                    label: {
                        show: true,
                        fontSize: '18',
                        fontWeight: 'bold'
                    }
                },
                labelLine: {
                    show: false
                },
                data: {!! json_encode($students_by_gender) !!}
            }]
        });
    });
</script>
