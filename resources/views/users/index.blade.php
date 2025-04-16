@extends('layouts.main')

@section('title', 'Home Page')

@section('content')

<style>
    .switchblock {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 30px;
    }

    .switch-input {
        display: none;
    }

    .switch-toggle-slider {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        border-radius: 30px;
        transition: background-color 0.3s, box-shadow 0.3s;
    }

    .switch-input:checked + .switch-toggle-slider {
        background-color: #4caf50; /* Green for active */
        box-shadow: 0 0 10px rgba(76, 175, 80, 0.5);
    }

    .switch-toggle-slider::before {
        content: "";
        position: absolute;
        height: 24px;
        width: 24px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        border-radius: 50%;
        transition: transform 0.3s;
    }

    .switch-input:checked + .switch-toggle-slider::before {
        transform: translateX(30px); /* Slide effect */
    }

    .switch-on,
    .switch-off {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        font-size: 12px;
        font-weight: bold;
        color: white;
    }

    .switch-on {
        left: 10px;
        display: none;
    }

    .switch-off {
        right: 10px;
    }

    .switch-input:checked + .switch-toggle-slider .switch-on {
        display: block;
    }

    .switch-input:checked + .switch-toggle-slider .switch-off {
        display: none;
    }
</style>
<!-- BEGIN: Content-->
<div class="app-content content">
    <div class="content-overlay"></div>
    <div class="content-wrapper">
        @if(session('toastMessage'))
            <div class="toast align-items-center text-white {{ session('toastclass') }}" role="alert" aria-live="assertive"
                aria-atomic="true" style="position: fixed; top: 10px; right: 10px;">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('toastMessage') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>

            <script>
                // Initialize and show the toast
                var toast = new bootstrap.Toast(document.querySelector('.toast'));
                toast.show();
            </script>
        @endif
        <div class="content-header row">
            <div class="content-header-left col-12 mb-2 mt-1">
                <div class="breadcrumbs-top">
                    <h5 class="content-header-title float-left pr-1 mb-0">Users</h5>
                    <div class="breadcrumb-wrapper d-none d-sm-block">
                        <ol class="breadcrumb p-0 mb-0 pl-1">

                            <li class="breadcrumb-item active"><a href="{{ route('users.creat') }}">Create</a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="content-body">

            <!-- Zero configuration table -->
            <section id="basic-datatable">
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <div class="card-body card-dashboard">

                                <div class="table-responsive">
                                    <table class="table zero-configuration">
                                        <thead>

                                            <tr>
                                                <th>username</th>
                                                <th>University </th>
                                                <th>Club / Business</th>
                                                <th>email</th>
                                                <th>Role</th>
                                                <th>actions</th>
                                                <th>Active</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($users as $user)
                                                <tr>
                                                    <td>{{ $user->user_name }}</td>
                                                    <td>{{ $user->university_name }}</td>
                                                    <td>{{ $user->club_or_business_name }}</td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>
                                                    {{ $user->role }}
                                                    </td>
                                                    <td>
                                                        <!-- Example Actions (Edit, Delete) -->
                                                        <a href="{{ route('users.edit', $user->id) }}"><i
                                                                class="bx bx-edit-alt mr-1"></i></a>
                                                        <a href="javascript:;" class="item-delete text-danger"
                                                            data-id="{{ $user->id }}">
                                                            <i class='bx bx-trash-alt'></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                    <label class="switchblock">
    <?php $checked_block = $user->status; ?>
    <div class="custom-control">
        <label class="switch" for="customSwitchBlock{{ $user->id }}">
            <input type="checkbox" class="switch-input user_disable" 
                   id="customSwitchBlock{{ $user->id }}" 
                   data-id="{{ $user->id }}" 
                   {{ $checked_block == 0 ? 'checked' : '' }}>
            <span class="switch-toggle-slider">
                <span class="switch-on">ON</span>
                <span class="switch-off">OFF</span>
            </span>
        </label>
    </div>
</label>

                                                    </td>
                                                </tr>
                                            @endforeach

                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


        </div>
    </div>
</div>
<!-- END: Content-->
<!-- jQuery -->
<!-- Bootstrap JS -->



@endsection
@section('mycustom_script')
<script>
    $(document).on('click', '.item-delete', function () {
        var _this = $(this);
        var cat_id = $(this).data('id');
        if (confirm('{{ __('Are you sure you want to delete this Users ?')}}')) {
            $.ajax({
                type: 'DELETE',
                url: '{{ route('users.destroy', ':id') }}'.replace(':id', cat_id),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // success: function(response) {
                //     alert(response.message);
                //     _this.closest('tr').remove();
                // },
                success: function (response) {
                    const toastMessage = response.toastMessage;
                    const toastclass = response.toastclass;

                    $('.toast-header').addClass(toastclass);
                    $('.toast-body').text(toastMessage);
                    $('.toast').toast('show');

                    _this.closest('tr').remove(); // Remove table row
                },
                error: function (xhr, status, error) {
                    alert('{{ __('An error occurred while deleting the Product')}} ' + error);
                }
            });
        }
    });

    
    $('.user_disable').on('click', function () {
            var _this = $(this);
            var user_id = $(this).data('id');
            var isEnabled = $(this).is(':checked');
            var checked = $(this).prop('checked') ? '1' : '0';
            var $span = $(this).closest('label.switch').find('span.switch-toggle-slider');

            $.ajax({
                type: 'POST',
                url: '{{ route('users.disable_user', ':id') }}'.replace(':id', user_id),
                data: {
                    status: isEnabled ? 1 : 0
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                success: function (response) {
                    const toastMessage = response.toastMessage;
                    const toastclass = response.toastclass;

                    $('.toast-header').addClass(toastclass);
                    $('.toast-body').text(toastMessage);
                    $('.toast').toast('show');

                    if (checked === '0') {
                        $span.removeClass('switch-checked').addClass('switch-unchecked');
                    } else {
                        $span.removeClass('switch-unchecked').addClass('switch-checked');
                    }
                },
                error: function (xhr, status, error) {
                    alert('{{ __('An error occurred while deleting the user')}} ' + error);
                }
            });

        });
</script>
@endsection