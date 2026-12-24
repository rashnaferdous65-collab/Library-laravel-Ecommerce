<!DOCTYPE html>
 <html>
     @include('admin.css')

     <style>
        /* Card Style */
.book-form-card {
    background: #2a2f36;
    padding: 25px 30px;
    border-radius: 8px;
    max-width: 600px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

/* Title */
.form-title {
    color: #ffffff;
    margin-bottom: 25px;
    font-size: 22px;
    font-weight: 600;
    border-bottom: 1px solid #3d434c;
    padding-bottom: 10px;
}

/* Form Group */
.form-group {
    margin-bottom: 18px;
}

/* Label */
.form-group label {
    display: block;
    margin-bottom: 6px;
    color: #cfd3dc;
    font-size: 14px;
}

/* Input & Textarea */
.form-control {
    width: 100%;
    padding: 10px 12px;
    background: #1f2329;
    border: 1px solid #3d434c;
    border-radius: 5px;
    color: #ffffff;
    font-size: 14px;
    outline: none;
}

.form-control:focus {
    border-color: #ff4c4c;
    background: #1f2329;
}

/* File input fix */
.file-input {
    padding: 6px;
}

/* Submit Button */
.btn-submit {
    background: #ff4c4c;
    color: #fff;
    padding: 10px 25px;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-submit:hover {
    background: #e63e3e;
}

     </style>
      <body> 
    @include('admin.header')
     @include('admin.slidebar')

<div class="page-content">
  <div class="page-header">
    <div class="container-fluid">

      <div class="card book-form-card">
        <h2 class="form-title">Add Book Details</h2>

        <form action="{{route('upload_details')}}" method="POST" enctype="multipart/form-data" class="book-form">
@csrf
          <div class="form-group">
            <label>Add Book Title</label>
            <input type="text" name="title" class="form-control">
          </div>

          <div class="form-group">
            <label>Add Author Name</label>
            <input type="text" name="auther_name" class="form-control">
          </div>

          <div class="form-group">
            <label>Add Book Price</label>
            <input type="number" name="price" class="form-control">
          </div>

          <div class="form-group">
            <label>Add Book Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
          </div>

          <div class="form-group">
            <label>Add Book Quantity</label>
            <input type="number" name="quantity" class="form-control">
          </div>

           <div class="form-group">
            <label>Select Book Category</label>
           <select name="category_id" id="" class="form-control" > <option value="">Select a Category</option>
  @foreach($data as $item)
           <option value="{{$item->id}}"> {{$item->cat_title}} </option>
            @endforeach
           </select>
          </div>

          <div class="form-group">
            <label>Add Book Image</label>
            <input type="file" name="book_img" class="form-control file-input">
          </div>

          <div class="form-group">
            <label>Add Author Image</label>
            <input type="file" name="auther_img" class="form-control file-input">
          </div>

          <div class="form-group">
            <button type="submit" class="btn-submit">Submit</button>
          </div>

        </form>
      </div>

    </div>
  </div>
</div>





     @include('admin.footer')