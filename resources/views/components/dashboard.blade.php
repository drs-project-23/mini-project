@extends('layouts.app')

@section('content')
    <h1 class="text-center">Employee Summary</h1>
    <div class="d-flex justify-content-end p-3 ">
        <button class="btn btn-primary mx-1" data-bs-toggle="modal" data-bs-target="#empModal">
            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
            </svg>
            Add Employee
        </button>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Employee Gender</th>
                <th scope="col">Gender Count</th>
                <th scope="col">Average Age</th>
                <th scope="col">Total Salary (per Month)</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="emp_summary_table">
        </tbody>
    </table>

    <div class="modal fade" id="empModal" tabindex="-1" aria-labelledby="empModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="empModalLabel">Add Employee</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="emp_id" id="emp_id">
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
                    <button type="button" class="btn btn-primary" onclick="handleAddEmployee()">Add</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section("scripts")
<script>
    $(document).ready(function () {
        getEmpSummary();
    });

    function getEmpSummary(){
        $("#emp_summary_table").html('');
        $.ajax({
            url: "{{ route('employees') }}",
            method: "GET",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if(response.length > 0){
                    getEmpSummaryData(response);
                }
            },
            error: function (xhr) {
                alert(xhr.responseJSON.message);
            }
        });

        function getEmpSummaryData(res){
            let summary = '';
            
            for (let i = 0; i < res.length; i++) {
                let gender = (res[i].gender).toUpperCase();
                let gender_count = res[i].total_emp;
                let salary = Number(res[i].total_salary).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                let age_20_25 = res[i].ages.age_1;
                let age_26_30 = res[i].ages.age_2;
                let age_31_35 = res[i].ages.age_3;
                let age_36_plus = res[i].ages.age_4;

                let age_ave1 = res[i].age_ave.age_ave_1;
                let age_ave2 = res[i].age_ave.age_ave_2;
                let age_ave3 = res[i].age_ave.age_ave_3;
                let age_ave4 = res[i].age_ave.age_ave_4;
                
                summary = `
                    <tr id="row-${res[i].gender}">
                        <td>${ i+1 }</td>
                        <td>${ gender }</td>
                        <td>${ gender_count }</td>
                        <td>
                            <div> 20 - 25 = ${ age_20_25 } (${ age_ave1 } %)</div>
                            <div> 26 - 30 = ${ age_26_30 } (${ age_ave2 } %)</div>
                            <div> 31 - 35 = ${ age_31_35 } (${ age_ave3 } %)</div>
                            <div> 36 above = ${ age_36_plus } (${ age_ave4 } %)</div>
                        </td>
                        <td>₱ ${ salary }</td>
                        <td>${ action(res[i].gender) }</td>
                        
                    </tr>
                `;
                $('#emp_summary_table').append(summary);
            }
        }

        function action(gender){
            let action = '';

            action = `
                <button onclick="handleEmpView('${gender}')" data-id="${gender}" class="btn border mx-1 text-success">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                        <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                        <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                    </svg>
                </button>
            `;

            return action;
        }
    }

    $("#salary").on('input', function() {
        let salary = $(this).val();

        salary = salary.replace(/[^0-9.]/g, '');
        salary = salary.replace(/(\..*)\./g, '$1');

        $(this).val(salary);
    });

    function handleAddEmployee(){
        let first_name = $("#first_name").val();
        let last_name = $("#last_name").val();
        let gender = $("#gender").val();
        let birthday = $("#birthday").val();
        let salary = $("#salary").val();

        if(!first_name || !last_name || !gender || !birthday || !salary) return alert("All field is required!");
        
        $.ajax({
            url: "{{ route('emp_store') }}",
            method: "POST",
            data: {
                first_name : first_name,
                last_name : last_name,
                gender : gender,
                birthday : birthday,
                salary : salary,
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                console.log(response)
                $('#empModal').modal('hide');

                $("#first_name").val('');
                $("#last_name").val('');
                $("#gender").val('');
                $("#birthday").val('');
                $("#salary").val('');

                getEmpSummary();
            },
            error: function (xhr) {
                alert(xhr.responseJSON.message);
            }
        });
    }

    function handleEmpView(gender){
        window.location.href = `/employees/gender/${gender}`;
    }
</script>
@endsection