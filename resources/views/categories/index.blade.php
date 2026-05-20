@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">

        <h2>Categories</h2>

        <a href="{{ route('categories.create') }}"
           class="btn btn-primary">

           Add Category
        </a>
    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    <form method="GET">

        <input type="text"
               name="search"
               class="form-control mb-3"
               placeholder="Search category">

    </form>

    <table class="table table-bordered">

        <thead>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Status</th>
                <th width="200">Action</th>
            </tr>

        </thead>

        <tbody>

            @forelse($categories as $category)

            <tr>

                <td>{{ $category->id }}</td>

                <td>{{ $category->name }}</td>

                <td>
                    {{ $category->status ? 'Active' : 'Inactive' }}
                </td>

                <td>

                    <a href="{{ route('categories.edit', $category->id) }}"
                       class="btn btn-warning btn-sm">

                       Edit
                    </a>

                    <form action="{{ route('categories.destroy', $category->id) }}"
                          method="POST"
                          style="display:inline-block">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">

                            Delete

                        </button>

                    </form>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="4">
                    No categories found
                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

    {{ $categories->links() }}

</div>

@endsection