<form action="{{ route('admin.role.update', $role->id) }}" method="POST">
  @csrf
  @method('PUT')

  <div class="row">
    {{-- الاسم --}}
    <div class="col-md-12">
      <div class="form-group">
        <label>@lang('اسم الدور')</label>
        <input type="text"
               class="form-control"
               name="name"
               value="{{ old('name', $role->name) }}"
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
            <option value="{{ $permission->name }}"
              @if($role->permissions->contains('name', $permission->name)) selected @endif>
              {{ $permission->name }}
            </option>
          @endforeach
        </select>
        @error('permissions') <small class="text-danger">{{ $message }}</small> @enderror
      </div>
    </div>
  </div>

  <button type="submit" class="btn btn--primary w-100 h-45 mt-2">
    @lang('تأكيد')
  </button>
</form>
