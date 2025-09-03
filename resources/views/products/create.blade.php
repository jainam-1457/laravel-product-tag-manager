@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Products List</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
    </div>

    <form id="productForm" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control">
            <span class="text-danger error-text name_error"></span>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
            <span class="text-danger error-text description_error"></span>
        </div>

        <div class="mb-3">
            <label>SKU</label>
            <input type="text" name="sku" class="form-control">
            <span class="text-danger error-text sku_error"></span>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Price</label>
                <input type="number" step="0.01" name="price" value="{{ old('price',$product->price ?? '') }}" class="form-control">
                <span class="text-danger error-text price_error"></span>
            </div>

            <div class="col-md-4 mb-3">
                <label>Quantity</label>
                <input type="number" name="qty" value="{{ old('qty',$product->qty ?? '') }}" class="form-control">
                <span class="text-danger error-text qty_error"></span>
            </div>

            <div class="col-md-4 mb-3">
                <label>Type</label>
                <input type="text" name="type" value="{{ old('type',$product->type ?? '') }}" class="form-control">
                <span class="text-danger error-text type_error"></span>
            </div>
        </div>

        <div class="mb-3">
            <label>Vendor</label>
            <input type="text" name="vendor" class="form-control">
            <span class="text-danger error-text vendor_error"></span>
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
            <span class="text-danger error-text image_error"></span>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function(){

    // AJAX Form Submit
    $('#productForm').on('submit', function(e){
        e.preventDefault();
        $('.error-text').text(''); // clear old errors

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('products.store') }}",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function(){
                // Optional: disable button
                $('button[type="submit"]').prop('disabled', true);
            },
            success: function(response){
                $('button[type="submit"]').prop('disabled', false);

                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message ?? 'Product created successfully!',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    $('#productForm')[0].reset();
                    window.location.href = "/products"; 
                });
            },
            error: function(xhr){
                $('button[type="submit"]').prop('disabled', false);

                if(xhr.status === 422){  // validation error
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(field, messages){
                        $('.'+field+'_error').text(messages[0]);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong!'
                    });
                }
            }
        });
    });

});
</script>
@endsection
