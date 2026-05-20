@extends('layouts.app')

@section('content')


<div class="container">

    <h2>Edit Category</h2>

    <form action="{{ route('categories.update', $category->id) }}"
          method="POST">

        @csrf
@method('PUT')

        <div class="mb-3">

            <label>Name</label>

            <input type="text"
                   name="name"
                   value="{{ $category->name }}"
                   class="form-control">

            @error('name')

                <small class="text-danger">
                    {{ $message }}
                </small>

            @enderror

        </div>

        <div class="mb-3">

            <label>Status</label>

            <select name="status"
                    class="form-control">

                <option value="1">Active</option>
                <option value="0">Inactive</option>

            </select>

        </div>

        <button class="btn btn-success">

            Save

        </button>

    </form>

</div>

@endsection