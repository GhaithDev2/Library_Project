@extends('layouts.app')

@section('content')
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">New Book</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Arabic Name</label>
                    <input type="text" name="name[ar]" class="form-control" value="{{ old('name.ar') }}" required>

                    @if ($errors->has('name.ar'))
                        <div class="text-danger">{{ $errors->first('name.ar') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">English Name</label>
                    <input type="text" name="name[en]" class="form-control" value="{{ old('name.en') }}" required>

                    @if ($errors->has('name.en'))
                        <div class="text-danger">{{ $errors->first('name.en') }}</div>
                    @endif
                </div>


                <div class="mb-3">
                    <label class="form-label">Author Arabic Name</label>
                    <input type="text" name="author[ar]" class="form-control" value="{{ old('author.ar') }}" required>

                    @if ($errors->has('author.ar'))
                        <div class="text-danger">{{ $errors->first('author.ar') }}</div>
                    @endif
                </div>



                <div class="mb-3">
                    <label class="form-label">Author English Name</label>
                    <input type="text" name="author[en]" class="form-control" value="{{ old('author.en') }}" required>

                    @if ($errors->has('author.en'))
                        <div class="text-danger">{{ $errors->first('author.en') }}</div>
                    @endif
                </div>




                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Select Category</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name[app()->getLocale()] ?? '' }}
                            </option>
                        @endforeach

                    </select>

                    @if ($errors->has('category_id'))
                        <div class="text-danger">{{ $errors->first('category_id') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" class="form-control" value="{{ old('quantity') }}" required>

                    @if ($errors->has('quantity'))
                        <div class="text-danger">{{ $errors->first('quantity') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}"
                        required>

                    @if ($errors->has('price'))
                        <div class="text-danger">{{ $errors->first('price') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Arabic Description</label>
                    <textarea name="description[ar]" class="form-control" rows="3">{{ old('description.ar') }}</textarea>

                    @if ($errors->has('description.ar'))
                        <div class="text-danger">{{ $errors->first('description.ar') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">English Description</label>
                    <textarea name="description[en]" class="form-control" rows="3">{{ old('description.en') }}</textarea>

                    @if ($errors->has('description.en'))
                        <div class="text-danger">{{ $errors->first('description.en') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control">

                    @if ($errors->has('image'))
                        <div class="text-danger">{{ $errors->first('image') }}</div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Book
                </button>

                <a href="{{ route('books.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>
@endsection
