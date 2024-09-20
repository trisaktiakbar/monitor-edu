@props(['id', 'data', 'labels'])

<div id="{{ $id }}"></div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        new ApexCharts(document.querySelector("#{{ $id }}"), {
            series: [{
                data: {!! json_encode($data) !!}
            }],
            chart: {
                type: 'bar',
                toolbar: {
                    show: true,
                    tools: {
                        download: false,
                    }
                },
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: true,
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: {!! json_encode($labels) !!},
            }
        }).render();
    });
</script>
