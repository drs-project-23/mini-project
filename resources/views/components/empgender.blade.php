@extends('layouts.app')

@section('content')
    <div>
        <a href="{{ route('dashboard') }}" class="btn mx-1">
            Back
        </a>
        <h1 class="text-center mb-3 p-3">Employee {{ ucfirst($gender) }}</h1>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">First Name</th>
                    <th scope="col">Last Name</th>
                    <th scope="col">Gender</th>
                    <th scope="col">Birthday</th>
                    <th scope="col">Monthly Salary</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="emp_list_by_gender_table">
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="empGenderModal" tabindex="-1" aria-labelledby="empGenderModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="empGenderModalLabel">Update Employee</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="empGender" id="empGender" value="{{ $gender }}">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="first_name">
                        <label for="first_name">First name</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="last_name">
                        <label for="last_name">Last name</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select class="form-select" id="gender" aria-label="Floating label select">
                            <option value="" selected>- Select Gender -</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                        <label for="gender">Gender</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="date" class="form-control" id="birthday">
                        <label for="birthday">Birthday</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="salary">
                        <label for="salary">Monthly Salary</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary emp_update_btn">Add</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteEmpModal" tabindex="-1" aria-labelledby="deleteEmpModalLabel" aria-hidden="false">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-6" id="deleteEmpModalLabel">Delete?</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="empDeleteContent text-center"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger emp_delete_btn">Delete</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section("scripts")
<script>
    $(document).ready(function () {
       let gender = "{{ $gender }}";

        $("#first_name").val('');
        $("#last_name").val('');
        $("#gender").val('');
        $("#birthday").val('');
        $("#salary").val('');
       
       getListEmpByGender(gender);
    });

    function getListEmpByGender(gender){
        $("#emp_list_by_gender_table").html("");

        $.ajax({
            url: "{{ url('/employees') }}" + "/" + gender,
            method: "GET",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                let success = response.success;
                let data = response.data;
                if(success){
                    empListByGender(data);
                }
            },
            error: function (xhr) {
                alert(xhr.responseJSON.message);
            }
        });

        function empListByGender(data){
            let list = "";

            for (let i = 0; i < data.length; i++) {
                let gender = (data[i].gender).toUpperCase();
                let salary = Number(data[i].salary).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                list = `
                    <tr id="row-${data[i].id}">
                        <td>${ i + 1 }</td>
                        <td>${ data[i].first_name }</td>
                        <td>${ data[i].last_name }</td>
                        <td>${ gender }</td>
                        <td>${ data[i].birthday }</td>
                        <td>${ salary }</td>
                        <td>${ actionEmpGen(data[i].id) }</td>
                    </tr>
                `;

                $("#emp_list_by_gender_table").append(list);
            }
        }

        function actionEmpGen(id){
            let action  = "";

            action = `
                <button onclick="handleEmpUpdate(${id})" data-id="${id}" class="btn border mx-1 text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                        <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/>
                    </svg>
                </button>
                <button onclick="handleEmpDelete(${id})" data-id="${id}" class="btn border mx-1 text-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                    </svg>
                </button>
            `;

            return action;
        }
    }

    function handleEmpUpdate(id){
        $("#empGenderModal").modal('show');

        $.ajax({
            url: "{{ url('/employees') }}" + "/" + id,
            method: "GET",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                let success = response.success;
                let data = response.data;

                if(success){
                    $("#first_name").val(data.first_name);
                    $("#last_name").val(data.last_name);
                    $("#gender").val(data.gender);
                    $("#birthday").val(data.birthday);
                    $("#salary").val(data.salary);

                    $(".emp_update_btn").attr("onclick", `handleUpdate(${id})`);
                }
            },
            error: function (xhr) {
                alert(xhr.responseJSON.message);
            }
        });
    }

    function handleUpdate(id){
        let first_name = $("#first_name").val();
        let last_name = $("#last_name").val();
        let gender = $("#gender").val();
        let birthday = $("#birthday").val();
        let salary = $("#salary").val();
        let empGender = $('#empGender').val();

        $.ajax({
            url: "{{ url('/employees') }}" + "/" + id,
            method: "PUT",
            data: {
                first_name,
                last_name,
                gender,
                birthday,
                salary,
                emp_gender: empGender
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                let success = response.success;
                let gender = response.gender;
                if(success){
                    getListEmpByGender(gender);
                    alert(response.message);
                    $("#empGenderModal").modal('hide');
                }
            },
            error: function (xhr) {
                alert(xhr.responseJSON.message);
            }
        });
    }

    function handleEmpDelete(id){
        $("#deleteEmpModal").modal('show');

        $.ajax({
            url: "{{ url('/employees') }}" + "/" + id,
            method: "GET",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                let success = response.success;
                let data = response.data;
                let fullname = data.first_name + ' ' + data.last_name;
                $(".empDeleteContent").text(`Are you you want to delete ${fullname}`);

                $(".emp_delete_btn").attr("onclick", `handleDelete(${id})`);
            },
            error: function (xhr) {
                alert(xhr.responseJSON.message);
            }
        });
    }

    function handleDelete(id){
        let empGender = $('#empGender').val();

        $.ajax({
            url: "{{ url('/employees') }}" + "/" + id,
            method: "DELETE",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                let success = response.success;

                if(success){
                    getListEmpByGender(empGender);
                    alert(response.message);
                    $("#deleteEmpModal").modal('hide');
                }
            },
            error: function (xhr) {
                alert(xhr.responseJSON.message);
            }
        });
    }
</script>
@endsection