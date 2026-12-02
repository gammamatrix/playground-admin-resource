@extends (
    "playground::layouts.resource.form",
    [
        "withFormInfo" => false,
        "withFormStatus" => false,
        "withFormFlags" => false,
        "withFormMatrix" => false,
        "withFormPublishing" => false,
        "withFormLifecycle" => false,
        "withFormLabel" => false,
        "withFormParent" => false,
        "withFormContentPermissions" => false,
        "withFormPermissions" => false,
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
    @include ("playground-admin-resource::user/form-access-control-privileges")
@endsection

@section ("form-breadcrumbs-post-index")
    <li class="breadcrumb-item">
        <a href="{{ route("playground.admin.resource.users.privileges") }}">
            {{ __("Privileges") }}
        </a>
    </li>
@endsection

@section ("form-breadcrumbs-post-edit")
    <li class="breadcrumb-item">
        <a
            href="{{ route("playground.admin.resource.users.privileges.edit", ["user" => $data->id]) }}"
        >
            {{ __("Edit Privileges") }}
        </a>
    </li>
@endsection
