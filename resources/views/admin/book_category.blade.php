```php
<!DOCTYPE html>
<html lang="en">

@include('admin.css')

<style>

/* Main Category Section */
.category-wrapper {
    max-width: 600px;
    background: linear-gradient(135deg, #292e39, #1d2029);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.35);
    border: 1px solid #353a47;
}

/* Form Layout */
.category-row {
    display: flex;
    flex-direction: column;
    margin-bottom: 20px;
}

.category-row label {
    color: #d5d8e0;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 9px;
}

.category-row input {
    width: 100%;
    height: 46px;
    padding: 10px 15px;
    background: #191c25;
    color: #ffffff;
    border: 1px solid #363b49;
    border-radius: 7px;
    outline: none;
    font-size: 14px;
    transition: 0.3s ease;
}

.category-row input:focus {
    border-color: #ff5268;
    box-shadow: 0 0 7px rgba(255, 76, 96, 0.25);
}

.category-row input::placeholder {
    color: #858b99;
}

/* Add Button */
.btn-add-category {
    width: 170px;
    height: 44px;
    background: #ff4c60;
    color: #ffffff;
    border: none;
    border-radius: 7px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.btn-add-category:hover {
    background: #e8324b;
    transform: translateY(-2px);
}

/* Table Section */
.category-table-wrapper {
    max-width: 750px;
    margin-top: 40px;
}

.table-title {
    color: #ffffff;
    font-size: 19px;
    font-weight: 600;
    margin-bottom: 18px;
}

.category-table {
    width: 100%;
    border-collapse: collapse;
    background: #20232d;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.category-table thead {
    background: #303542;
}

.category-table th,
.category-table td {
    padding: 15px;
    text-align: left;
    font-size: 14px;
    color: #d4d7df;
}

.category-table th {
    color: #ffffff;
    font-weight: 600;
}

.category-table tbody tr {
    border-bottom: 1px solid #343846;
    transition: background 0.3s;
}

.category-table tbody tr:hover {
    background: #292d39;
}

.category-table tbody tr:last-child {
    border-bottom: none;
}

/* Action Buttons */
.category-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-edit {
    display: inline-block;
    padding: 7px 13px;
    background: #0d6efd;
    color: #ffffff;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    transition: 0.3s;
}

.btn-edit:hover {
    background: #084db0;
    color: #ffffff;
}

.btn-delete {
    padding: 7px 13px;
    background: #ff4c60;
    color: #ffffff;
    border: none;
    border-radius: 5px;
    font-size: 13px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-delete:hover {
    background: #dc3545;
}

/* Empty Message */
.empty-message {
    text-align: center !important;
    padding: 25px !important;
    color: #9299a8 !important;
}

/* Responsive Design */
@media (max-width: 768px) {

    .category-wrapper {
        padding: 20px;
    }

    .category-table-wrapper {
        overflow-x: auto;
    }

    .category-table {
        min-width: 550px;
    }

    .category-actions {
        gap: 6px;
    }

    .btn-add-category {
        width: 100%;
    }
}

</style>

<body>

@include('admin.header')
@include('admin.slidebar')

<div class="page-content">

    <div class="page-header">

        <div class="container-fluid">

            <!-- Page Heading -->
            <div style="margin-bottom: 25px;">

                <h2 style="color: #ffffff; font-weight: 600;">
                    📚 Add New Book Category
                </h2>

                <p style="color: #9aa0ac; font-size: 14px;">
                    Create and manage your book categories from here.
                </p>

            </div>

            <!-- Category Form -->
            <div class="category-wrapper">

                <form action="{{ url('/add_category') }}" method="POST">

                    @csrf

                    <div class="category-row">

                        <label for="cat_title">
                            Category Name
                        </label>

                        <input
                            type="text"
                            id="cat_title"
                            name="cat_title"
                            placeholder="Enter category name"
                            value="{{ old('cat_title') }}"
                            required
                        >

                    </div>

                    <div class="category-row">

                        <button type="submit" class="btn-add-category">
                            ➕ Add Category
                        </button>

                    </div>

                </form>

            </div>


            <!-- Category Table -->
            <div class="category-table-wrapper">

                <h4 class="table-title">
                    📂 Category List
                </h4>

                <table class="category-table">

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Category Name</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($data as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->cat_title }}
                                </td>

                                <td>

                                    <div class="category-actions">

                                        <!-- Edit Category -->
                                        <a
                                            href="{{ route('edit_category', ['id' => $item->id]) }}"
                                            class="btn-edit"
                                        >
                                            ✏️ Edit
                                        </a>


                                        <!-- Delete Category -->
                                        <form
                                            action="{{ route('delete_category', ['id' => $item->id]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this category?');"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-delete"
                                            >
                                                🗑 Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="empty-message">
                                    No book categories found!
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@include('admin.footer')

</body>

</html>
```
