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
                        <h5 class="content-header-title float-left pr-1 mb-0">Club & Business</h5>
                        <div class="breadcrumb-wrapper d-none d-sm-block">
                            <ol class="breadcrumb p-0 mb-0 pl-1">
            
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
                                <form class="form form-vertical" method="POST" action="{{ route('type.update', $type->id) }}">
                @csrf <!-- CSRF Token -->
                                        <div class="form-body">
                                            <div class="row">
                                                

                                                <div class="col-12">
                                            <fieldset class="form-group">
                                                <label for="contact-info-icon">Type</label>
                                                <select name="type" class="form-control position-relative has-icon-left"
                                                    id="basicSelect" required>
                                                    <option value="">Select Type</option>
                                                    <option value="business" {{ $type->type == "business" ? 'selected' : '' }}>Business</option>
                                                    <option value="club" {{ $type->type == "club" ? 'selected' : '' }}>Club</option>


                                                </select>

                                            </fieldset>
                                        </div>


                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="first-name-icon">Name</label>
                                                <div class="position-relative has-icon-left">
                                                    <input type="text" id="first-name-icon" class="form-control" name="typename"
                                                        placeholder="Add Name" value="{{$type->name}}">
                                                    <div class="form-control-position">
                                                    </div>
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