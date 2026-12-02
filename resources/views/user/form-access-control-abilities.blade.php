<fieldset class="mb-3" id="fieldset-access-control-abilities">
    <legend>{{ __("Abilities by Package") }}</legend>

    <div class="row">
        @foreach ($acl['abilities'] as $package => $packageAbilityMeta)
            <div class="col-sm-12 col-md-6 col-lg-4">
                <fieldset
                    class="my-3"
                    id="fieldset-access-control-abilities-{{$package}}"
                >
                    <legend>{{ __($package) }}</legend>

                    @foreach ($packageAbilityMeta as $roleGroup => $abilities)
                        <fieldset
                            class="my-3"
                            id="fieldset-access-control-abilities-{{$package}}-{{$roleGroup}}"
                        >
                            <button
                                class="select-abilities btn btn-primary"
                                type="button"
                            >
                                Toggle {{ __($roleGroup) }}
                            </button>

                            <div class="my-3">
                                @foreach ($abilities as $ability)
                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            id="form-input-ability-{{ $ability }}"
                                            name="abilities[]"
                                            value="{{ $ability }}"
                                            {{ in_array($ability, $data->abilities ?? []) ? "checked" : "" }}
                                        />
                                        <label
                                            class="form-check-label"
                                            for="form-input-ability-{{ $ability }}"
                                        >
                                            <i
                                                class="fa-solid fa-chair text-info"
                                            ></i>
                                            {{ __($ability) }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                    @endforeach
            </div>
        @endforeach
    </div>
</fieldset>

@push ("body-last")
    <script type="application/javascript">
        document.querySelectorAll(".select-abilities").forEach((button) => {
            button.addEventListener("click", (event) => {
                const nextDiv = event.currentTarget.nextElementSibling;
                const targetCheckboxes = nextDiv.querySelectorAll(
                    'div input[type="checkbox"]',
                );
                targetCheckboxes.forEach((checkbox) => {
                    checkbox.checked = !checkbox.checked;
                });
            });
        });
    </script>
@endpush
