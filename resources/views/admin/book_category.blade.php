<!DOCTYPE html>
<html>
@include('admin.css')
<style>

    .category-wrapper {
    max-width: 600px;
    background: linear-gradient(145deg, #2b2f3a, #1f222b);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 25px rgba(0,0,0,0.4);
}

.category-row {
    display: flex;
    flex-direction: column;
    margin-bottom: 20px;
}

.category-row label {
    color: #cfd2da;
    margin-bottom: 8px;
    font-size: 14px;
}

.category-row input {
    height: 45px;
    padding: 10px 14px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: #1c1f26;
    color: #fff;
    font-size: 14px;
}

.category-row input::placeholder {
    color: #7b8190;
}

.category-row button {
    width: 160px;
    height: 45px;
    border-radius: 8px;
    border: none;
    background: #ff4c60;
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.category-row button:hover {
    background: #ff2f47;
}

.category-table-wrapper {
    margin-top: 40px;
    max-width: 700px;
}

.table-title {
    color: #fff;
    margin-bottom: 15px;
    font-weight: 600;
}

.category-table {
    width: 100%;
    border-collapse: collapse;
    background: #1f222b;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 0 20px rgba(0,0,0,0.4);
}

.category-table thead {
    background: #2b2f3a;
}

.category-table th,
.category-table td {
    padding: 14px 16px;
    text-align: left;
    color: #cfd2da;
    font-size: 14px;
}

.category-table th {
    font-weight: 600;
    color: #fff;
}

.category-table tbody tr {
    border-bottom: 1px solid #2e3240;
    transition: 0.3s;
}

.category-table tbody tr:hover {
    background: #262a36;
}

.btn-delete {
    padding: 6px 14px;
    background: #ff4c60;
    color: #fff;
    border-radius: 6px;
    font-size: 13px;
    text-decoration: none;
    transition: 0.3s;
}

.btn-delete:hover {
    background: #ff2f47;
}

</style>

<body>
@include('admin.header')
@include('admin.slidebar')

<div class="page-content">
    <div class="page-header">
        <div class="container-fluid">

            <!-- Title -->
            <div style="margin-bottom: 25px;">
                <h2 style="color:#fff; font-weight:600;">
                    📚 Add New Book Category
                </h2>
                <p style="color:#9aa0ac; font-size:14px;">
                    Create and manage book categories from here
                </p>
            </div>

            <!-- Custom Section (not card) -->
            <div class="category-wrapper">

                <form action="{{ url('add_category') }}" method="POST">
                    @csrf

                    <div class="category-row">
                        <label>Category Name</label>
                        <input 
                            type="text" 
                            name="cat_title" 
                            placeholder="Enter category name"
                            required
                        >
                    </div>

                    <div class="category-row">
                        <button type="submit">
                            ➕ Add Category
                        </button>
                    </div>
                </form>

            </div>

          <div class="category-table-wrapper">

    <h4 class="table-title">📂 Category List</h4>

    <table class="category-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Category Name</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $key => $item)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->cat_title }}</td>
                <td>
                     <div style="display: flex; gap: 10px; align-items: center;">
        
        <!-- Edit Button -->
        <a href="{{ route('edit_category', $item->id) }}"
           style="
                padding: 6px 12px;
                background-color: #0d6efd;
                color: #fff;
                text-decoration: none;
                border-radius: 4px;
                font-size: 14px;
           ">
            ✏️ Edit
        </a>

                <form 
    action="{{ route('delete_category', $item->id) }}" 
    method="POST" 
    onsubmit="return confirm('Are you sure you want to delete this category?');"
    style="display:inline;"
>
    @csrf
    @method('DELETE')

    <button type="submit" class="btn-delete">
        🗑 Delete
    </button>
</form>

          </div>         
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

        </div>
    </div>
</div>

@include('admin.footer')

</body>
</html>
