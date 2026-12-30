@extends('layouts.app')

@section('content')

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Books</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($books as $book)
                            <tr>

                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $book->name[app()->getLocale()] ?? '' }}</td>
                                <td>{{ $book->author[app()->getLocale()] ?? ''  }}</td>

                                <td>
                                    {{ $book->category->name[app()->getLocale()] ?? '' }}
                                </td>

                                <td>{{ $book->quantity }}</td>
                                <td>{{ $book->price }}</td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('books.show', $book->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            Details
                                        </a>

                                        <a href="{{ route('books.edit', $book->id) }}"
                                            class="btn btn-sm btn-outline-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('books.destroy', $book->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this book?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

            <a href="{{ route('books.create') }}" class="btn btn-primary mt-2">
                <i class="bi bi-plus-lg me-1"></i>
                New Book
            </a>

        </div>
    </div>

@endsection
