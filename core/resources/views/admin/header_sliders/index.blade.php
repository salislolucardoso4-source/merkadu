@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Order')</th>
                                <th>@lang('Image')</th>
                                <th>@lang('Title & Subtitle')</th>
                                <th>@lang('Badge')</th>
                                <th>@lang('CTA Button')</th>
                                <th class="text-center">@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody class="list">
                            @forelse($sliders as $slider)
                                <tr>
                                    <td data-label="@lang('Order')">
                                        <span class="badge badge--primary">{{ $slider->sort_order }}</span>
                                    </td>
                                    <td data-label="@lang('Image')">
                                        @if($slider->image_url)
                                            <img src="{{ $slider->image_url }}" alt="{{ $slider->title }}" style="width: 110px; height: 56px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                                        @else
                                            <div style="width: 110px; height: 56px; border-radius: 8px; background: linear-gradient(135deg, #0f172a, #1e73b8); color: #fff; font-size: 11px; display: flex; align-items: center; justify-content: center;">
                                                Gradient BG
                                            </div>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Title & Subtitle')" class="text-left">
                                        <strong class="d-block">{{ $slider->title }}</strong>
                                        <small class="text-muted">{{ \Illuminate\Support\Str::limit($slider->subtitle, 70) }}</small>
                                    </td>
                                    <td data-label="@lang('Badge')">
                                        @if($slider->badge)
                                            <span class="badge badge--warning">{{ $slider->badge }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td data-label="@lang('CTA Button')">
                                        @if($slider->button_text)
                                            <span class="d-block font-weight-bold">{{ $slider->button_text }}</span>
                                            <small class="text-muted">{{ $slider->button_link }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Status')" class="text-center">
                                        <form action="{{ route('admin.header-sliders.status', $slider->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @if($slider->status)
                                                <button type="submit" class="badge badge--success border-0" style="cursor: pointer;" title="@lang('Click to deactivate')">
                                                    @lang('Active')
                                                </button>
                                            @else
                                                <button type="submit" class="badge badge--danger border-0" style="cursor: pointer;" title="@lang('Click to activate')">
                                                    @lang('Inactive')
                                                </button>
                                            @endif
                                        </form>
                                    </td>
                                    <td data-label="@lang('Action')">
                                        <button type="button"
                                            class="icon-btn btn--primary editBtn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal"
                                            data-id="{{ $slider->id }}"
                                            data-badge="{{ $slider->badge }}"
                                            data-title="{{ $slider->title }}"
                                            data-subtitle="{{ $slider->subtitle }}"
                                            data-button_text="{{ $slider->button_text }}"
                                            data-button_link="{{ $slider->button_link }}"
                                            data-sort_order="{{ $slider->sort_order }}"
                                            data-status="{{ $slider->status ? 1 : 0 }}"
                                            data-image="{{ $slider->image_url ?? '' }}"
                                            title="@lang('Edit')">
                                            <i class="la la-pencil"></i>
                                        </button>

                                        <button type="button"
                                            class="icon-btn btn--danger ml-1 deleteBtn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-id="{{ $slider->id }}"
                                            title="@lang('Delete')">
                                            <i class="la la-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($empty_message) }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($sliders->hasPages())
                <div class="card-footer py-4">
                    <nav aria-label="...">
                        {{ $sliders->links('admin.partials.paginate') }}
                    </nav>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ADD MODAL --}}
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('admin.header-sliders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add New Header Slider')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label>@lang('Title') <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="@lang('e.g. Belanja Produk Lokal Berkualitas')" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>@lang('Badge')</label>
                            <input type="text" name="badge" class="form-control" placeholder="@lang('e.g. Promo Spesial')">
                        </div>
                        <div class="col-md-12 form-group">
                            <label>@lang('Subtitle / Description')</label>
                            <textarea name="subtitle" rows="2" class="form-control" placeholder="@lang('Short description shown on the slider...')"></textarea>
                        </div>
                        <div class="col-md-5 form-group">
                            <label>@lang('Button Text')</label>
                            <input type="text" name="button_text" class="form-control" placeholder="@lang('e.g. Belanja Sekarang')">
                        </div>
                        <div class="col-md-7 form-group">
                            <label>@lang('Button Link (URL)')</label>
                            <input type="text" name="button_link" class="form-control" placeholder="@lang('e.g. /products')">
                        </div>
                        <div class="col-md-7 form-group">
                            <label>@lang('Banner Image') <small class="text-muted">(Recommended: 1600x520px, JPG/PNG/WEBP)</small></label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>@lang('Sort Order')</label>
                            <input type="number" name="sort_order" class="form-control" value="1" min="0">
                        </div>
                        <div class="col-md-2 form-group d-flex align-items-end">
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" class="custom-control-input" id="addStatus" name="status" value="1" checked>
                                <label class="custom-control-label" for="addStatus">@lang('Active')</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Save Slider')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="" method="POST" enctype="multipart/form-data" id="editForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Edit Header Slider')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label>@lang('Title') <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="edit_title" class="form-control" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>@lang('Badge')</label>
                            <input type="text" name="badge" id="edit_badge" class="form-control">
                        </div>
                        <div class="col-md-12 form-group">
                            <label>@lang('Subtitle / Description')</label>
                            <textarea name="subtitle" id="edit_subtitle" rows="2" class="form-control"></textarea>
                        </div>
                        <div class="col-md-5 form-group">
                            <label>@lang('Button Text')</label>
                            <input type="text" name="button_text" id="edit_button_text" class="form-control">
                        </div>
                        <div class="col-md-7 form-group">
                            <label>@lang('Button Link (URL)')</label>
                            <input type="text" name="button_link" id="edit_button_link" class="form-control">
                        </div>
                        <div class="col-md-7 form-group">
                            <label>@lang('Replace Banner Image') <small class="text-muted">(Leave empty to keep current)</small></label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <div id="edit_image_preview_wrap" class="mt-2 d-none">
                                <img id="edit_image_preview" src="" alt="Preview" style="max-height: 80px; border-radius: 8px; border: 1px solid #e2e8f0;">
                            </div>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>@lang('Sort Order')</label>
                            <input type="number" name="sort_order" id="edit_sort_order" class="form-control" min="0">
                        </div>
                        <div class="col-md-2 form-group d-flex align-items-end">
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" class="custom-control-input" id="edit_status" name="status" value="1">
                                <label class="custom-control-label" for="edit_status">@lang('Active')</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Update Slider')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="" method="POST" id="deleteForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Delete Confirmation')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @lang('Are you sure you want to delete this header slider?')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Cancel')</button>
                    <button type="submit" class="btn btn--danger">@lang('Yes, Delete')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <button type="button" class="btn btn-sm btn--primary box--shadow1 text--small" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="las la-plus"></i> @lang('Add Header Slider')
    </button>
@endpush

@push('script')
<script>
    'use strict';
    (function($) {
        $('.editBtn').on('click', function() {
            var btn = $(this);
            var id = btn.data('id');
            $('#editForm').attr('action', '{{ route("admin.header-sliders.update", "") }}/' + id);
            $('#edit_badge').val(btn.data('badge'));
            $('#edit_title').val(btn.data('title'));
            $('#edit_subtitle').val(btn.data('subtitle'));
            $('#edit_button_text').val(btn.data('button_text'));
            $('#edit_button_link').val(btn.data('button_link'));
            $('#edit_sort_order').val(btn.data('sort_order'));
            $('#edit_status').prop('checked', btn.data('status') == 1);

            var img = btn.data('image');
            if (img) {
                $('#edit_image_preview').attr('src', img);
                $('#edit_image_preview_wrap').removeClass('d-none');
            } else {
                $('#edit_image_preview_wrap').addClass('d-none');
            }
        });

        $('.deleteBtn').on('click', function() {
            var id = $(this).data('id');
            $('#deleteForm').attr('action', '{{ route("admin.header-sliders.delete", "") }}/' + id);
        });
    })(jQuery);
</script>
@endpush
