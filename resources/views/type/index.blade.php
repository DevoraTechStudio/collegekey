@extends('layouts.main')

@section('title', 'Club Page')

@section('content')

   <!-- BEGIN: Content-->
   <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">
        @if(session('toastMessage'))
    <div class="toast align-items-center text-white {{ session('toastclass') }}" role="alert" aria-live="assertive" aria-atomic="true" style="position: fixed; top: 10px; right: 10px;">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('toastMessage') }}
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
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
                        <h5 class="content-header-title float-left pr-1 mb-0">Club & Business</h5>
                        <div class="breadcrumb-wrapper d-none d-sm-block">
                            <ol class="breadcrumb p-0 mb-0 pl-1">
                        
                                <li class="breadcrumb-item active"><a href="{{ route('type.creat') }}">Create</a>
                                </li>
                            </ol>
                        </div>
                    </div> 
                </div>
            </div>
            <div class="content-body">
             
                <!-- Zero configuration table -->
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="pills-Club-tab" data-bs-toggle="pill" data-bs-target="#pills-Club" type="button" role="tab" aria-controls="pills-Club" aria-selected="true">Club</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="pills-Business-tab" data-bs-toggle="pill" data-bs-target="#pills-Business" type="button" role="tab" aria-controls="pills-Business" aria-selected="false">Business</button>
  </li>

</ul>
<div class="tab-content" id="pills-tabContent">
  <div class="tab-pane fade show active" id="pills-Club" role="tabpanel" aria-labelledby="pills-Club-tab" tabindex="0">



  <section id="basic-datatable">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                             
                                <div class="card-body card-dashboard">
                               
                                    <div class="table-responsive">
                                        <table class="table zero-configuration">
                                            <thead>
                                                
                                                <tr>
                                                    <th>id</th>
                                                    <th>Club</th>
                                                    <th>Name</th>
                                                    <th>actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($club as $clubs)
                                                <tr>
                                                    <td>{{ $clubs->id }}</td>
                                                    <td>{{ $clubs->type }}</td>
                                                    <td>{{ $clubs->name }}</td>
                                                    <td>
                                    <!-- Example Actions (Edit, Delete) -->
                                    <a href="{{ route('type.edit', $clubs->id) }}"><i class="bx bx-edit-alt mr-1"></i></a>
                                    <a href="javascript:;" class="item-delete text-danger" data-id="{{ $clubs->id }}">
                                <i class='bx bx-trash-alt'></i>
                            </a>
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
  <div class="tab-pane fade" id="pills-Business" role="tabpanel" aria-labelledby="pills-Business-tab" tabindex="0">


  <section id="basic-datatable">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                             
                                <div class="card-body card-dashboard">
                               
                                    <div class="table-responsive">
                                        <table class="table zero-configuration">
                                            <thead>
                                                
                                                <tr>
                                                    <th>id</th>
                                                    <th>Business</th>
                                                    <th>Name</th>
                                                    <th>actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            
                                            @foreach($busines as $business)
                                                <tr>
                                                    <td>{{ $business->id }}</td>
                                                    <td>{{ $business->type }}</td>
                                                    <td>{{ $business->name }}</td>
                                                    <td>
                                    <!-- Example Actions (Edit, Delete) -->
                                    <a href="{{ route('type.edit', $business->id) }}"><i class="bx bx-edit-alt mr-1"></i></a>
                                    <a href="javascript:;" class="item-delete text-danger" data-id="{{ $business->id }}">
                                <i class='bx bx-trash-alt'></i>
                            </a>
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
        </div>
    </div>
    <!-- END: Content-->
<!-- jQuery -->
 <!-- Bootstrap JS -->



@endsection
@section('mycustom_script')
<script>
     $(document).on('click', '.item-delete', function() {
            var _this = $(this);
            var cat_id = $(this).data('id');
            if (confirm('{{ __('Are you sure you want to delete  ?')}}')) {
                $.ajax({
                    type: 'DELETE',
                    url: '{{ route('type.destroy', ':id') }}'.replace(':id', cat_id),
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
</script>
@endsection



