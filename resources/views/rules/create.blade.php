@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Rule</h2>

    <form id="ruleForm">
        @csrf

        <div class="mb-3">
            <label>Rule Name</label>
            <input type="text" name="name" class="form-control">
            <span class="text-danger error-text name_error"></span>
        </div>

        <div id="conditions-wrapper">
            <h5>Conditions</h5>
            <div class="condition row mb-2">
                <div class="col-md-4">
                    <select name="conditions[0][field]" class="form-control">
                        <option value="" disabled selected>Select Rule Type</option>
                        <option value="type">Type</option>
                        <option value="sku">SKU</option>
                        <option value="vendor">Vendor</option>
                        <option value="price">Price</option>
                        <option value="qty">Quantity</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="conditions[0][operator]" class="form-control">
                        <option value="==">==</option>
                        <option value=">">></option>
                        <option value="<"><</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="text" name="conditions[0][value]" class="form-control" placeholder="Value">
                </div>
            </div>
        </div>

        <button type="button" id="add-condition" class="btn btn-secondary mb-3">+ Add Condition</button>

        <div class="mb-3">
            <label>Apply Tags (comma separated)</label>
            <input type="text" name="apply_tags" class="form-control">
            <span class="text-danger error-text apply_tags_error"></span>
        </div>

        <button type="submit" class="btn btn-success">Save Rule</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
    let condIndex = 1;

    $('#add-condition').click(function(){
        $('#conditions-wrapper').append(`
            <div class="condition row mb-2">
                <div class="col-md-4">
                    <select name="conditions[${condIndex}][field]" class="form-control">
                        <option value="type">Type</option>
                        <option value="sku">SKU</option>
                        <option value="vendor">Vendor</option>
                        <option value="price">Price</option>
                        <option value="qty">Quantity</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="conditions[${condIndex}][operator]" class="form-control">
                        <option value="==">==</option>
                        <option value=">">></option>
                        <option value="<"><</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="text" name="conditions[${condIndex}][value]" class="form-control" placeholder="Value">
                </div>
            </div>
        `);
        condIndex++;
    });

    $('#ruleForm').on('submit', function(e){
        e.preventDefault();
        $('.error-text').text('');

        let formData = $(this).serialize();

        $.ajax({
            url: "{{ route('rules.store') }}",
            method: "POST",
            data: formData,
            success: function(res){
                Swal.fire('Success', res.message, 'success').then(()=>{
                    window.location.href = "/rules";
                });
            },
            error: function(xhr){
                if(xhr.status === 422){
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(field, messages){
                        $('.'+field+'_error').text(messages[0]);
                    });
                } else {
                    Swal.fire('Error','Something went wrong','error');
                }
            }
        });
    });
});
</script>
@endsection
