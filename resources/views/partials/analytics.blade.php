@php
    $gaMeasurementId = trim(\App\Models\SiteContent::get('ga_measurement_id'));
@endphp

@if(app()->environment('production') && $gaMeasurementId !== '')
    <!-- Google Analytics 4 (optional, managed from Site Content) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaMeasurementId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $gaMeasurementId }}');

        // Declarative event tracking: elements opt in with data-track attributes.
        document.addEventListener('click', function (event) {
            var el = event.target.closest('[data-track]');
            if (!el || typeof gtag !== 'function') return;

            var params = {};
            if (el.dataset.project) params.project_title = el.dataset.project;
            if (el.dataset.linkType) params.link_type = el.dataset.linkType;
            if (el.dataset.bugId) params.bug_id = el.dataset.bugId;

            gtag('event', el.dataset.track, params);
        });
    </script>
@endif
