<!DOCTYPE html>
<html lang="en">

@include('admin.css')

<style>
    .book-form-card {
        background: #2a2f36;
        padding: 30px;
        border-radius: 12px;
        max-width: 650px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    .form-title {
        color: #ffffff;
        margin-bottom: 25px;
        font-size: 22px;
        font-weight: 600;
        border-bottom: 1px solid #3d434c;
        padding-bottom: 12px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        color: #cfd3dc;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        background: #1f2329;
        border: 1px solid #3d434c;
        border-radius: 6px;
        color: #ffffff;
        font-size: 14px;
        outline: none;
    }

    .form-control:focus {
        border-color: #ff4c4c;
    }

    .file-input {
        padding: 6px;
    }

    .btn-submit {
        background: #ff4c4c;
        color: #ffffff;
        padding: 10px 25px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-submit:hover {
        background: #e63e3e;
    }

    .error-message {
        color: #ff7777;
        font-size: 13px;
        margin-top: 5px;
    }
</style>

<body>

    @include('admin.header')
    @include('admin.slidebar')

    @php
        $categories = $data ?? collect();

        $fields = [
            ['name' => 'title', 'label' => 'Book Title', 'type' => 'text'],
            ['name' => 'auther_name', 'label' => 'Author Name', 'type' => 'text'],
            ['name' => 'price', 'label' => 'Book Price', 'type' => 'number'],
            ['name' => 'quantity', 'label' => 'Book Quantity', 'type' => 'number']
        ];
    @endphp

    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">

                <div class="card book-form-card">

                    <h2 class="form-title">Add New Book</h2>

                    <form action="{{ route('upload_details') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        @foreach($fields as $field)
                            <div class="form-group">
                                <label for="{{ $field['name'] }}">
                                    {{ $field['label'] }}
                                </label>

                                <input
                                    type="{{ $field['type'] }}"
                                    id="{{ $field['name'] }}"
                                    name="{{ $field['name'] }}"
                                    value="{{ old($field['name']) }}"
                                    placeholder="Enter {{ $field['label'] }}"
                                    class="form-control"
                                    required
                                >

                                @error($field['name'])
                                    <div class="error-message">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        @endforeach

                        <div class="form-group">
                            <label for="description">Book Description</label>

                            <textarea
                                name="description"
                                id="description"
                                class="form-control"
                                rows="4"
                                placeholder="Enter book description"
                                required
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="category_id">Book Category</label>

                            <select name="category_id"
                                    id="category_id"
                                    class="form-control"
                                    required>

                                <option value="">Choose Category</option>

                                @forelse($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->cat_title }}
                                    </option>
                                @empty
                                    <option disabled>No categories available</option>
                                @endforelse

                            </select>

                            @error('category_id')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        @foreach(['book_img' => 'Book Image', 'auther_img' => 'Author Image'] as $name => $label)
                            <div class="form-group">
                                <label for="{{ $name }}">{{ $label }}</label>

                                <input
                                    type="file"
                                    name="{{ $name }}"
                                    id="{{ $name }}"
                                    class="form-control file-input"
                                    accept="image/*"
                                    required
                                >

                                @error($name)
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach

                        <button type="submit" class="btn-submit">
                            Save Book
                        </button>

                    </form>
                </div>

            </div>
        </div>
    </div>

    @include('admin.footer')

</body>
</html>