@props(['data', 'id'])

<div id="{{ $id }}" style="min-height: 280px;" class="echart"></div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        echarts.init(document.querySelector("#{{ $id }}")).setOption({
            tooltip: {
                trigger: 'item'
            },
            legend: {
                top: '5%',
                left: 'center'
            },
            color: [
                'rgb(255, 99, 132)',
                'rgb(54, 162, 235)',
                'rgb(255, 205, 86)',
                'rgba(75, 192, 192)',
                'rgba(255, 159, 64)',
                'rgba(153, 102, 255)',
                'rgba(201, 203, 207)'
            ],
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
                data: {!! json_encode($data) !!}
            }]
        });
    });
</script>
