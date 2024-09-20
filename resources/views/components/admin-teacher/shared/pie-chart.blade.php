@props(['id', 'data'])

<div id="{{ $id }}" style="min-height: 280px;" class="echart"></div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        echarts.init(document.querySelector("#{{ $id }}")).setOption({
            tooltip: {
                trigger: 'item'
            },
            legend: {
                orient: 'vertical',
                left: 'left'
            },
            color: [
                'rgb(54, 162, 235)',
                'rgb(255, 99, 132)',
                'rgba(75, 192, 192)',
                'rgb(255, 205, 86)',
                'rgba(255, 159, 64)',
                'rgba(153, 102, 255)',
                'rgba(201, 203, 207)'
            ],
            series: [{
                name: 'Status :',
                type: 'pie',
                radius: '70%',
                data: {!! json_encode($data) !!},
                emphasis: {
                    itemStyle: {
                        shadowBlur: 10,
                        shadowOffsetX: 0,
                        shadowColor: 'rgba(0, 0, 0, 0.5)'
                    }
                }
            }]
        });
    });
</script>
