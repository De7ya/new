<form action="{{ route('admin.role.store') }}" method="POST">
  @csrf

  <div class="row">
    {{-- الاسم --}}
    <div class="col-md-12">
      <div class="form-group">
        <label>@lang('اسم الدور')</label>
        <input type="text"
               class="form-control"
               name="name"
               value="{{ old('name') }}"
               required>
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
      </div>
    </div>

    {{-- الصلاحيات --}}
    <div class="col-md-12">
      <div class="form-group">
        <label>@lang('اختر الصلاحيات')</label>
        <select name="permissions[]" class="form-control" multiple required>
          @foreach($permissions as $permission)
            <option value="{{ $permission->name }}">
              {{ $permission->name }}
            </option>
          @endforeach
        </select>
        @error('permissions') <small class="text-danger">{{ $message }}</small> @enderror
      </div>
      <small class="text-muted">@lang('يمكنك اختيار أكثر من صلاحية بالضغط على Ctrl أو Shift')</small>
    </div>
  </div>

  <button type="submit" class="btn btn--primary w-100 h-45 mt-2">
    @lang('تأكيد')
  </button>
</form>
