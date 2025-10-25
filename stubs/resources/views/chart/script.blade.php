<script>
    (function(){
        var options = {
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
            plotOptions: { bar: {!! $chart->horizontal() !!} },
            colors: {!! $chart->colors() !!},
            series: {!! $chart->dataset() !!},
            dataLabels: {!! $chart->dataLabels() !!},
            @if($chart->labels())
                labels: {!! json_encode($chart->labels(), true) !!},
            @endif
            title: { text: "{!! $chart->title() !!}" },
            subtitle: { text: '{!! $chart->subtitle() !!}', align: '{!! $chart->subtitlePosition() !!}' },
            xaxis: { categories: {!! $chart->xAxis() !!} },
            grid: {!! $chart->grid() !!},
            markers: {!! $chart->markers() !!},
            @if($chart->stroke())
                stroke: {!! $chart->stroke() !!},
            @endif
            legend: { show: {!! $chart->showLegend() !!} }
        };

        function renderNow(){
            var target = document.querySelector("#{!! $chart->id() !!}");
            if (!target) return;
            var chart = new ApexCharts(target, options);
            chart.render();
        }

        function queueOrRender(){
            if (window.ApexCharts) { renderNow(); return; }
            window.__apexchartsRenderQueue__ = window.__apexchartsRenderQueue__ || [];
            window.__apexchartsRenderQueue__.push(renderNow);
        }

        @if(method_exists($chart, 'lazy') && $chart->lazy())
            if ('IntersectionObserver' in window) {
                var el = document.querySelector("#{!! $chart->id() !!}");
                var obs = new IntersectionObserver(function(entries, observer){
                    entries.forEach(function(entry){
                        if (entry.isIntersecting) { observer.unobserve(entry.target); queueOrRender(); }
                    });
                }, { rootMargin: '100px' });
                if (el) obs.observe(el);
            } else {
                queueOrRender();
            }
        @else
            queueOrRender();
        @endif
    })();
</script>
