@extends('layouts.main')

@section('title', 'Home Page')
<style>
    .form-control-position {
    top: 9px !important;
    }
</style>
@section('content')

 <!-- BEGIN: Content-->
 <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">


            <div class="content-header row">
                <div class="content-header-left col-12 mb-2 mt-1">
                    <div class="breadcrumbs-top">
                        <h5 class="content-header-title float-left pr-1 mb-0">Users</h5>
                        <div class="breadcrumb-wrapper d-none d-sm-block">
                            <ol class="breadcrumb p-0 mb-0 pl-1">
                       
                                <li class="breadcrumb-item active"><a href="">Creat</a>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
            <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                </div>
                                <div class="card-body">
                                <form class="form form-vertical" method="POST" action="{{ route('users.update', $users->id) }}">
                @csrf <!-- CSRF Token -->
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="first-name-icon">First Name</label>
                                                        <div class="position-relative has-icon-left">
                                                            <input type="text" id="first-name-icon" class="form-control" name="first_name" placeholder="First Name" value="{{$users->first_name}}">
                                                            <div class="form-control-position">
                                                                <i class="bx bx-user"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="last-name-icon">Last Name</label>
                                                        <div class="position-relative has-icon-left">
                                                            <input type="text" id="last-name-icon" class="form-control" name="last_name" placeholder="last Name" value="{{$users->last_name}}">
                                                            <div class="form-control-position">
                                                                <i class="bx bx-user"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="first-name-icon">user Name</label>
                                                        <div class="position-relative has-icon-left">
                                                            <input type="text" id="first-name-icon" class="form-control" name="user_name" placeholder="User Name" value="{{$users->user_name}}">
                                                            <div class="form-control-position">
                                                                <i class="bx bx-user"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            

                                             
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="email-id-icon">Email</label>
                                                        <div class="position-relative has-icon-left">
                                                            <input type="email" id="email-id-icon" class="form-control" name="email" placeholder="Email" value="{{$users->email}}">
                                                            <div class="form-control-position">
                                                                <i class="bx bx-mail-send"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="contact-info-icon">Mobile</label>
                                                        <div class="position-relative has-icon-left">
                                                            <input type="number" id="contact-info-icon" class="form-control" name="contact" placeholder="Mobile" value="{{$users->contact}}">
                                                            <div class="form-control-position">
                                                                <i class="bx bx-mobile"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                            <fieldset class="form-group">
                                            <label for="contact-info-icon">Role</label>
                                                <select name="role"class="form-control position-relative has-icon-left" id="basicSelect" required>
                                                <option value="">Select Users Role</option>

                                                @foreach($roles as $role)
                                                    <option value="{{ $role->id }}" @if ($users->role == $role->id) selected @endif
                                                     >{{ $role->type }}</option>
                                                    @endforeach
                                                </select>
                                         
                                            </fieldset>
                                        </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <div class="checkbox">
                                                            <input type="checkbox" class="checkbox-input" id="checkbox4">
                                                            <label for="checkbox4">Remember me</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 d-flex justify-content-end">
                                                    <button type="submit" class="btn btn-primary mr-1">Submit</button>
                                                    <button type="reset" class="btn btn-light-secondary">Reset</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection