<fieldset class="mb-3" id="fieldset-access-control-privileges">
    <legend>{{ __("Privileges") }}</legend>

    @foreach ($acl['privileges'] as $privilege)
        <div class="form-check">
            <input
                class="form-check-input"
                type="checkbox"
                id="form-input-{{ $privilege }}"
                name="privileges[]"
                value="{{ $privilege }}"
                {{ in_array($privilege, $data->privileges ?? []) ? "checked" : "" }}
            />
            <label class="form-check-label" for="form-input-{{ $privilege }}">
                <i class="fa-solid fa-chair text-info"></i>
                {{ __($privilege) }}
            </label>
        </div>
    @endforeach
</fieldset>
