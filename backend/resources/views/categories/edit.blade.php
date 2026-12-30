@extends('layouts.app')

@section('content')

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Edit Category</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('categories.update', $category->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Arabic Name</label>
                    <input type="text" name="name[ar]" class="form-control"
                        value="{{ old('name.ar', $category->name['ar'] ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">English Name</label>
                    <input type="text" name="name[en]" class="form-control"
                        value="{{ old('name.en', $category->name['en'] ?? '') }}" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Category
                </button>

                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

@endsection
