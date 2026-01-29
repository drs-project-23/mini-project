@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="col-12 col-sm-10 col-md-4 h-50 p-2">
            <h3 class="text-primary text-center mb-5">Signin</h3>
            <form id="signin">
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" placeholder="name@example.com">
                    <label for="floatingInput">Email address</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="password" placeholder="Password">
                    <label for="floatingPassword">Password</label>
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-dark w-100 py-3">
                        <span class="h5">Sign in</span>
                    </button>
                </div>
            </form>
            <div>
                <p class="text-center">Don’t have an account? <a href="{{ route('signup') }}">Sign up</a> </p>
            </div>
        </div>
    </div>
@endsection

@section("scripts")
<script>
    $(document).ready(function () {
        $("#signin").on("submit", function(e){
            e.preventDefault();
            let email = $("#email").val();
            let password = $("#password").val();

            if(!email || !password) return alert("Email and Password is required!");

            $.ajax({
                url: "{{ route('validate') }}",
                method: "POST",
                data: {
                    email: email,
                    password: password
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    alert(response.message);
                    clearField();
                    window.location.href = '/dashboard';
                },
                error: function (xhr) {
                    alert(xhr.responseJSON.message || 'Login failed');
                }
            });

            function clearField(){
                $("#email").val("");
                $("#password").val("");
            }
        });
    });
</script>
@endsection