@extends('layouts.app')
@section('content')

<div class="mb-4">
    <h2 class="fw-bold" style="color: #285B4D;">Categories</h2>
    <p class="text-muted">Manage your book categories</p>
</div>

<div class="card border-0 shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center"
         style="background-color: #285B4D; color: #F6F3EB;">

        <h5 class="mb-0">Categories List</h5>

        <a href="{{ route('categories.create') }}"
           class="btn btn-sm"
           style="background-color: #F6F3EB; color: #285B4D;">
            <i class="bi bi-plus-lg me-1"></i>
            Add Category
        </a>

    </div>

    <div class="card-body">

        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($categories as $category)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $category->name[app()->getLocale()] ?? '' }}
                        </td>

                        <td class="text-center">

                            <a href="{{ route('categories.edit', $category->id) }}"
                               class="btn btn-sm btn-success">
                                <i class="bi bi-pencil-square"></i>
                                Edit
                            </a>

                            <form action="{{ route('categories.destroy', $category->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>
</div>


@endsection
