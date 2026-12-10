<!--begin::App Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row align-items-center g-2">
            <div class="col-sm-6">
                <h3 class="mb-0 fw-bold fs-4 text-body">{{ trans($page_title) }}</h3>
            </div>
            <div class="col-sm-6 text-sm-end d-flex flex-wrap justify-content-sm-end align-items-center gap-2 breadcrumb-plugins">
                @stack('breadcrumb-plugins')
            </div>
        </div>
    </div>
</div>
<!--end::App Content Header-->
