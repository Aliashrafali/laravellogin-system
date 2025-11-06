@extends('layouts.app')

@section('content')
    <section>
        <div class="container mt-5">
            <div class="row">
                <div class="col-lg-4 col-md-4 col-sm-12"></div>
                <div class="col-lg-4 col-md-4 col-sm-12">
                    <div class="form p-3">
                        <h4 class="text-center">Signup</h4><hr>
                        <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <label for="">Name <sup><span style="color: red;">*</span></sup></label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Name" required>

                            <label for="">Email <sup><span style="color: red;">*</span></sup></label>
                            <input type="email" name="email" class="form-control" placeholder="Enter Email" required>

                            <label for="">Password <sup><span style="color: red;">*</span></sup></label>
                            <input type="password" name="password" class="form-control" placeholder="Enter Password" required>

                            <label for="">Confirm Password <sup><span style="color: red;">*</span></sup></label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>

                            <div class="d-flex justify-content-center mt-3">
                                <button class="btn btn-primary">Signup</button>
                            </div>
                        </form>
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
@endsection
