<x-admin.layout>

    <div class="pagetitle">
        <h1>Profile</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/profile">Account</a></li>
                <li class="breadcrumb-item"><a href="/admin/profile">Settings</a></li>
                <li class="breadcrumb-item active">Change Password</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">

        <div class="row">
            <div class="col-lg-6">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">

                        <h5 class="card-title">Modules & Tasks <span>| By Course</span></h5>

                        <!-- Column Chart -->
                        <div id="modulesTaskChart"></div>

                        <script>
                            document.addEventListener("DOMContentLoaded", () => {
                                new ApexCharts(document.querySelector("#modulesTaskChart"), {
                                    series: [{
                                        name: 'Modules',
                                        data: [44, 55, 57]
                                    }, {
                                        name: 'Tasks',
                                        data: [76, 85, 101]
                                    }],
                                    chart: {
                                        type: 'bar',
                                        height: 250,
                                        toolbar: {
                                            show: true,
                                            tools: {
                                                download: false,
                                            }
                                        }
                                    },
                                    plotOptions: {
                                        bar: {
                                            horizontal: false,
                                            columnWidth: '55%',
                                            endingShape: 'rounded'
                                        },
                                    },
                                    dataLabels: {
                                        enabled: false
                                    },
                                    stroke: {
                                        show: true,
                                        width: 2,
                                        colors: ['transparent']
                                    },
                                    xaxis: {
                                        categories: ['Pemrograman Mobile', 'Pemrograman Web', 'Analisis Data'],
                                    },
                                    fill: {
                                        opacity: 1
                                    },
                                    tooltip: {
                                        y: {
                                            formatter: function(val) {
                                                return val
                                            }
                                        }
                                    }
                                }).render();
                            });
                        </script>
                    </div>

                </div>
            </div>
            <div class="col-lg-6">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">

                        <h5 class="card-title">Number of Contents</h5>


                    </div>

                </div>
            </div>
        </div>

    </section>

</x-admin.layout>
