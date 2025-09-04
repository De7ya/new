@extends('admin.layouts.app')

@push('style')
    @once
        <!-- خط Tajawal -->
        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
        <style>
            .rtl-ar{
                direction: rtl;
                text-align: right;
                font-family: 'Tajawal', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
            }
            .rtl-ar .table th,
            .rtl-ar .table td{
                vertical-align: middle;
                font-size: .95rem;
            }
            .rtl-ar .table thead th{ font-weight:700; }
            .rtl-ar .fw-bold{ font-weight:700 !important; }
            .rtl-ar .small{ font-size:.85rem; }
            .button--group .btn{ margin-inline: .2rem; }
            .h-45{ height:45px; }
        </style>
    @endonce
@endpush

@section('panel')
<div class="row rtl-ar">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('الاسم')</th>
                                <th>@lang('بريد الإلكتروني')</th>
                                <th>@lang('رقم الهاتف')</th>
                                <th>@lang('الحالة')</th>
                                <th>@lang('صلاحية')</th>
                                <th>@lang('الإجراء')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staffs as $staff)
                                <tr>
                                    <td>{{ $staff->name }}</td>
                                    <td>{{ $staff->email }}</td>
                                    <td>{{ $staff->phone }}</td>
                                    <td>{{ $staff->status }}</td>
                                    <td>{{ $staff->role_name }}</td>

                                    <td>
                                        <div class="button--group">
                                            <button type="button"
                                                class="btn btn-sm btn-outline--primary cuModalBtn"
                                                data-resource='@json($staff)'
                                                data-modal_title="@lang('تعديل الموظف')">
                                                <i class="la la-pencil"></i> @lang('تعديل')
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">لا توجد بيانات</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal: إضافة/تعديل موظف -->
<div id="cuModal" class="modal fade rtl-ar" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="cuModalForm" action="{{ route('admin.staff.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="">
                <div class="modal-header">
                    <h5 class="modal-title" id="cuModalTitle"></h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="إغلاق">
                        <i class="las la-times"></i>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('الاسم')</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('بريد الإلكتروني')</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('رقم الهاتف')</label>
                        <input type="text" class="form-control" name="phone" required>
                    </div>
                    <div class="form-group">
    <label>@lang('الدور')</label>
    <select name="role_name" class="form-control" required>
        <option value="">@lang('اختر الدور')</option>
        @foreach($roles as $role)
            <option value="{{ $role->name }}">{{ $role->name }}</option>
        @endforeach
    </select>
</div>

                    <div class="form-group">
                        <label>@lang('الحالة')</label>
                        <select name="status" class="form-control" required>
                            <option value="Active">@lang('نشط')</option>
                            <option value="Suspended">@lang('معلق')</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary h-45 w-100">@lang('حفظ')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<button type="button"
        class="btn btn-sm btn-outline--primary h-45 cuModalBtn"
        data-modal_title="@lang('إضافة موظف جديد')">
    <i class="las la-plus"></i> @lang('إضافة جديد')
</button>
@endpush

@push('script')
<script>
$(document).ready(function() {
    $('.cuModalBtn').on('click', function() {
        let modal = $('#cuModal');
        let form = modal.find('form');
        let title = $(this).data('modal_title') || 'إضافة موظف جديد';
        modal.find('.modal-title').text(title);

        let resource = $(this).data('resource');

        if(resource){
            // تعديل
            form.find('input[name=id]').val(resource.id);
            form.find('input[name=name]').val(resource.name);
            form.find('input[name=email]').val(resource.email);
            form.find('input[name=phone]').val(resource.phone);
            form.find('select[name=status]').val(resource.status);

            form.attr('action', '/admin/staff/update/' + resource.id);
            if(form.find('input[name="_method"]').length === 0){
                form.append('<input type="hidden" name="_method" value="PUT">');
            }
        } else {
            // إضافة
            form[0].reset();
            form.find('input[name=id]').val('');
            form.attr('action', '{{ route("admin.staff.store") }}');
            form.find('input[name="_method"]').remove();
        }

        modal.modal('show');
    });
});
</script>
@endpush
