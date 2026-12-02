<fieldset class="mb-3">
    <legend>{{ __("Access Control") }}</legend>

    <x-playground::forms.column-select
        column="role"
        label="Role"
        :autocomplete="false"
        :rules="[
            'required' => true,
            'maxlength' => 255,
        ]"
        :records="$acl['roles']"
    ></x-playground::forms.column-select>

    <fieldset class="mb-3" id="fieldset-roles">
        <legend>{{ __("Roles") }}</legend>

        @foreach ($acl['roles'] as $role)
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="checkbox"
                    id="form-input-{{ $role["id"] }}"
                    name="roles[]"
                    value="{{ $role["id"] }}"
                    {{ in_array($role["id"], $data->roles ?? []) ? "checked" : "" }}
                />
                <label
                    class="form-check-label"
                    for="form-input-{{ $role["id"] }}"
                >
                    <i class="fa-solid fa-chair text-info"></i>
                    {{ __($role["label"]) }}
                </label>
            </div>
        @endforeach
    </fieldset>
</fieldset>
