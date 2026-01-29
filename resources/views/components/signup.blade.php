@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="col-12 col-sm-10 col-md-4 p-2">
            <h3 class="text-primary text-center mb-5">Create an account</h3>
            <form id="signup">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="name" placeholder="Fullname">
                    <label for="floatingInput">Full Name</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" placeholder="name@example.com">
                    <label for="floatingInput">Email address</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="password" placeholder="Password">
                    <label for="floatingPassword">Password</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="password_confirmation" placeholder="Confirm Password">
                    <label for="floatingPassword">Confirm Password</label>
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-dark w-100 py-3">
                        <span class="h5">Sign up</span>
                    </button>
                </div>
            </form>
            <div>
                <p class="text-center">Do you have an account? <a href="{{ route('signin') }}">Sign in</a> </p>
            </div>
        </div>
    </div>
@endsection

@section("scripts")
<script>
    $(document).ready(function () {
        $("#signup").on("submit", function(e){
            e.preventDefault();
            let name = $("#name").val();
            let email = $("#email").val();
            let password = $("#password").val();
            let password_confirmation = $("#password_confirmation").val();

            if(!name || !email || !password) return alert("Fullname, Email and Password is required!");

            let form = {
                name: name,
                email: email,
                password: password,
                password_confirmation: password_confirmation
            }

            $.ajax({
                url: "{{ route('store') }}",
                method: "POST",
                data: form,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    alert('Register successfully');
                    clearField();
                    window.location.href = "{{ route('signin') }}";
                },
                error: function (xhr) {
                    alert(xhr.responseJSON.message || 'Register failed');
                }
            });

            function clearField(){
                $("#name").val("");
                $("#email").val("");
                $("#password").val("");
                $("#password_confirmation").val("");
            }
        });
    });
</script>
@endsection