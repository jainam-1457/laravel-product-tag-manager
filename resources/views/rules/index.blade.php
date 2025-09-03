@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Rules</h2>
        <a href="{{ route('rules.create') }}" class="btn btn-primary">Add Rule</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Rule Name</th>
                <th>Apply Tags</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($rules as $rule)
            <tr>
                <td>{{ $rule->name }}</td>
                <td>{{ $rule->apply_tags }}</td>
                <td>
                    <button class="btn btn-success btn-apply" data-id="{{ $rule->id }}">Apply Rule</button>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">No rules found</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $rules->links() }}
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
    $('.btn-apply').click(function(){
        let id = $(this).data('id');

        $.ajax({
            url: "/rules/"+id+"/apply",
            method: "POST",
            data: {_token:"{{ csrf_token() }}"},
            success: function(res){
                Swal.fire('Success', res.message, 'success');
            },
            error: function(){
                Swal.fire('Error','Something went wrong','error');
            }
        });
    });
});
</script>
@endsection
