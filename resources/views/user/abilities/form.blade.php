@extends (
    "playground::layouts.resource.form",
    [
        "withFormInfo" => false,
        "withFormStatus" => false,
        "withFormFlags" => true,
        "withFormMatrix" => false,
        "withFormPublishing" => false,
        "withFormLifecycle" => false,
        "withFormLabel" => false,
        //"withFormTitle" => false,
        "withFormParent" => false,
        "withFormContentPermissions" => false,
        "withFormPermissions" => true,
        "withFormPlanning" => false,
        "withFormButtons" => true,
        "withFormContent" => false,
        "withFormDescription" => false,
        "withFormIntroduction" => false,
        "withFormSummary" => false,
        "withBreadcrumbs" => true,
    ]
)

@section ("form-tertiary")
    @include ("playground-admin-resource::user/form-access-control-abilities")
@endsection

@section ("form-breadcrumbs-post-index")
    <li class="breadcrumb-item">
        <a href="{{ route("playground.admin.resource.users.abilities") }}">
            {{ __("Abilities") }}
        </a>
    </li>
@endsection

@section ("form-breadcrumbs-post-edit")
    <li class="breadcrumb-item">
        <a
            href="{{ route("playground.admin.resource.users.abilities.edit", ["user" => $data->id]) }}"
        >
            {{ __("Edit Abilities") }}
        </a>
    </li>
@endsection
