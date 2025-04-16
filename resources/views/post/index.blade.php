@extends('layouts.main')

@section('title', 'Home Page')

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
                        <h5 class="content-header-title float-left pr-1 mb-0">Post</h5>
                        <div class="breadcrumb-wrapper d-none d-sm-block">
                            <ol class="breadcrumb p-0 mb-0 pl-1">
                        
                                <li class="breadcrumb-item active"><a href="{{ route('post.creat') }}">Create</a>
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
                                                    <th>id</th>
                                                    <th>Caption</th>
                                                    <th>Images</th>
                                                    <th>URl</th>
                                                    <!-- <th>Cloud Flare Url</th> -->
                                                    <th>Post type</th>
                                                    <th>actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($post as $posts)
                                                <tr>
                                                    <td>{{ $posts->id }}</td>
                                                    <td>{{ $posts->caption }}</td>
                                                    <td> 
 <div class="d-flex align-items-center"> 
 @if (!empty($posts['postimages']))
        @foreach ($posts['postimages'] as $post)
            @php
                // Get the file extension (lowercase for comparison)
                $extension = strtolower(pathinfo($post['images'], PATHINFO_EXTENSION));
            @endphp

            @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif','webp']))
                <!-- Display image -->
                <img width="100" height="100" style="object-fit: cover;     margin-right: 20px;" src="{{ asset('media/post_image/' . $post['images']) }}" alt=""  >
            @elseif (in_array($extension, ['mp4', 'avi', 'mov', 'webm']))
                <!-- Display video -->
                <video width="100" height="100" style="object-fit: cover;     margin-right: 20px;" controls autoplay  >
                    <source src="{{ asset('media/post_image/' . $post['images']) }}" type="video/{{ $extension }}">
                    Your browser does not support the video tag.
                </video>
            @else
                <p>Unsupported file type</p>
            @endif
        @endforeach
    @else
        No Role Assigned
    @endif
 </div>
</td>
<td>{{$posts->url}}</td>
<!-- <td>{{$post->cloud_flare_url}}</td> -->
<td>{{$posts->post_type}}</td>
                                                    <td>
                                    <!-- Example Actions (Edit, Delete) -->
                                    <a href="{{ route('post.edit', $posts->id) }}"><i class="bx bx-edit-alt mr-1"></i></a>
                                    <a href="javascript:;" class="item-delete text-danger" data-id="{{ $posts->id }}">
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
    <!-- END: Content-->
<!-- jQuery -->
 <!-- Bootstrap JS -->



@endsection
@section('mycustom_script')
<script>
     $(document).on('click', '.item-delete', function() {
            var _this = $(this);
            var cat_id = $(this).data('id');
            if (confirm('{{ __('Are you sure you want to delete this post ?')}}')) {
                $.ajax({
                    type: 'DELETE',
                    url: '{{ route('post.destroy', ':id') }}'.replace(':id', cat_id),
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



