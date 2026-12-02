<fieldset class="mb-3" id="fieldset-access-control-permissions">
    <legend>{{ __("Permissions") }}</legend>

    @foreach ($acl['permissions'] as $permission)
        <div class="form-check">
            <input
                class="form-check-input"
                type="checkbox"
                id="form-input-{{ $permission }}"
                name="permissions[]"
                value="{{ $permission }}"
                {{ in_array($permission, $data->permissions ?? []) ? "checked" : "" }}
            />
            <label class="form-check-label" for="form-input-{{ $permission }}">
                <i class="fa-solid fa-chair text-info"></i>
                {{ __($permission) }}
            </label>
        </div>
    @endforeach
</fieldset>
