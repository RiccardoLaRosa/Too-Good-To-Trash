@if (session('success'))
    <div class="container my-3 col-8 fade-alert ">
        <div
            class="alert alert-success d-flex align-items-center gap-3
                    rounded-3 shadow-sm border-0 mb-3 ">
            <span>{{ session('success') }}</span>
        </div>
    </div>
@endif

@if (session('alert'))
    <div class="container   my-3 col-8 fade-alert">
        <div class="alert alert-danger d-flex align-items-center gap-3
                     shadow-sm border-0 mb-3 rounded-3">

            <span>{{ session('alert') }}</span>
        </div>
    </div>
@endif

@if (session('warning'))
    <div class="container   my-3 col-8 fade-alert ">
        <div
            class="alert alert-warning d-flex align-items-center gap-3
                    rounded-3 shadow-sm border-0 mb-3">

            <span>{{ session('warning') }}</span>
        </div>
    </div>
@endif

@if (session('status'))
    <div class="container   my-3 col-8  fade-alert">
        <div
            class="alert alert bg-primary-subtle d-flex align-items-center gap-3
                    rounded-3 shadow-sm border-0 mb-3">

            <span>{{ session('status') }}</span>
        </div>
    </div>
@endif
</div>
