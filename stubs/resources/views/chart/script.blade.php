<script>
    // Delay chart initialization until ApexCharts is loaded (and optionally until visible)
    (function() {
        function initChart() {
            var options =
    {
        chart: {
            type: '{!! $chart->type() !!}',
            height: {!! $chart->height() !!},
            width: '{!! $chart->width() !!}',
            toolbar: {!! $chart->toolbar() !!},
            zoom: {!! $chart->zoom() !!},
            fontFamily: '{!! $chart->fontFamily() !!}',
            foreColor: '{!! $chart->foreColor() !!}',
            sparkline: {!! $chart->sparkline() !!},
            @if($chart->stacked())
            stacked: {!! $chart->stacked() !!},
            @endif
        },
        plotOptions: {
            bar: {!! $chart->horizontal() !!}
        },
        colors: {!! $chart->colors() !!},
        series: {!! $chart->dataset() !!},
        dataLabels: {!! $chart->dataLabels() !!},
        @if($chart->labels())
            labels: {!! json_encode($chart->labels(), true) !!},
        @endif
        title: {
            text: "{!! $chart->title() !!}"
        },
        subtitle: {
            text: '{!! $chart->subtitle() !!}',
            align: '{!! $chart->subtitlePosition() !!}'
        },
        xaxis: {
            categories: {!! $chart->xAxis() !!}
        },
        grid: {!! $chart->grid() !!},
        markers: {!! $chart->markers() !!},
        @if($chart->stroke())
            stroke: {!! $chart->stroke() !!},
        @endif
        legend: {
            show: {!! $chart->showLegend() !!}
        }
    };

            var el = document.querySelector("#{!! $chart->id() !!}");
            if (!el) return;
            var chart = new ApexCharts(el, options);
            chart.render();
        }

        function onApexLoaded(cb) {
            if (window.ApexCharts) { cb(); return; }
            document.addEventListener('apexcharts:loaded', function handler() {
                document.removeEventListener('apexcharts:loaded', handler);
                cb();
            });
        }

        @if(method_exists($chart, 'lazy') && $chart->lazy())
        // Lazy: wait until the element is visible using IntersectionObserver
        var targetEl = document.querySelector("#{!! $chart->id() !!}");
        if (targetEl && 'IntersectionObserver' in window) {
            var once = false;
            var io = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (!once && entry.isIntersecting) {
                        once = true;
                        io.disconnect();
                        onApexLoaded(initChart);
                    }
                });
            }, { rootMargin: '200px' });
            io.observe(targetEl);
        } else {
            onApexLoaded(initChart);
        }
        @else
        onApexLoaded(initChart);
        @endif
    })();
</script>
