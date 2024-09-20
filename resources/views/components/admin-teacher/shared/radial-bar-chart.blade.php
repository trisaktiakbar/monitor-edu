@props(['id', 'data', 'labels', 'centeredData'])

<div id="{{ $id }}"></div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        new ApexCharts(document.querySelector("#{{ $id }}"), {
            series: {!! json_encode($data) !!},
            chart: {
                height: 350,
                type: 'radialBar',
                toolbar: {
                    show: true,
                    tools: {
                        download: false,
                    }
                }
            },
            plotOptions: {
                radialBar: {
                    max: 20,
                    dataLabels: {
                        name: {
                            fontSize: '22px',
                        },
                        value: {
                            fontSize: '16px',
                            formatter: function(val) {
                                // Menampilkan jumlah data di sini
                                return val; // Ganti dengan format yang sesuai jika perlu
                            }
                        },
                        total: {
                            show: true,
                            label: '{{ $centeredData['label'] }}',
                            formatter: function(w) {
                                // By default this function returns the average of all series. The below is just an example to show the use of custom formatter function
                                return {{ $centeredData['value'] }}
                            }
                        }
                    }
                }
            },
            labels: {!! json_encode($labels) !!},
        }).render();
    });
</script>
