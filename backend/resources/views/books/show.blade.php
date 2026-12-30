@extends('layouts.app')

@section('content')

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Book Details</h5>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th style="width: 200px;">Name</th>
                    <td>{{ $book->name[app()->getLocale()] ?? '' }}</td>
                </tr>

                <tr>
                    <th>Author</th>
                    <td>{{ $book->author[app()->getLocale()] ?? ''  }}</td>
                </tr>

                <tr>
                    <th>Category</th>
                    <td>{{ $book->category->name[app()->getLocale()] ?? '' }}</td>
                </tr>

                <tr>
                    <th>Quantity</th>
                    <td>{{ $book->quantity }}</td>
                </tr>

                <tr>
                    <th>Price</th>
                    <td>{{ $book->price }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $book->description[app()->getLocale()] ?? '' }}</td>
                </tr>

                <tr>
                    <th>Image</th>
                    <td>
                        @if ($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}"
                                width="150" alt="Book Image">
                        @else
                            No Image
                        @endif
                    </td>
                </tr>

            </table>

            <a href="{{ route('books.index') }}" class="btn btn-secondary">
                Back
            </a>

            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">
                Edit
            </a>

        </div>
    </div>

@endsection
