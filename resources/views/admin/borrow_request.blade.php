<!DOCTYPE html>
<html> 
  @include('admin.css')
   <style>
      .table-container { background: #2d3035; padding: 20px; border-radius: 8px; margin-top: 20px; }
      .table { color: #8a8d93; }
      .table thead th { border-bottom: 1px solid #34373d; color: #db6574; text-transform: uppercase; font-size: 0.9rem; }
      .table td { border-bottom: 1px solid #34373d; vertical-align: middle; }
      .img-fixed { width: 60px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #444; }
      .author-img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 1px solid #db6574; }
      .badge-cat { background: #db6574; color: #fff; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; }

      .status-btn-group {
    display: flex;
    gap: 8px;
    justify-content: center;
}

.status-btn {
    padding: 6px 14px;
    font-size: 13px;
    border-radius: 20px;
    text-decoration: none;
    color: #fff;
    font-weight: 500;
    transition: 0.3s ease;
    display: inline-block;
}

/* Approve */
.approve-btn {
    background: linear-gradient(45deg, #28a745, #20c997);
}

.approve-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(40,167,69,0.4);
}

/* Reject */
.reject-btn {
    background: linear-gradient(45deg, #dc3545, #ff4d6d);
}

.reject-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(220,53,69,0.4);
}

/* Returned */
.return-btn {
    background: linear-gradient(45deg, #007bff, #6610f2);
}

.return-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,123,255,0.4);
}



  </style>
  <body>
    @include('admin.header')
     @include('admin.slidebar')
      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
    <h2 class="h5 no-margin-bottom" style="color: #fff;">View All Books</h2>
                
                <div class="table-container shadow">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Book Image</th>
                                <th>Qty</th>
                                <th>Book Title</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>User Name</th>
                                <th>Status</th>
                                <th>Change Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $item)
                            <tr>
                                <td>
                                    <img src="{{ asset('uploads/books/'.$item->book->book_img) }}" class="img-fixed" alt="Book">
                                </td>
                    
                                <td style="color: #fff; font-weight: bold;">{{$item->book->quantity}}</td>
                                   <td style="color: #fff; font-weight: bold;">{{$item->book->title}}</td>
                                     <td >{{$item->user->phone}}</td>
                                     <td>{{$item->user->email}}</td>
                                     <td style="color: #fff; font-weight: bold;">{{$item->user->name}}</td>
                                        <td>
  <span class="status-badge
    {{ $item->status == 'Applied' ? 'applied' : ($item->status == 'Approved' ? 'approved' :
      ($item->status == 'Rejected' ? 'rejected' : ($item->status == 'Returned' ? 'returned' : ''))) }}">
    {{ $item->status }}
</span>



                            
   <td>
    <div class="status-btn-group">
        <a href="{{url('book_approved', $item->id)}}" class="status-btn approve-btn"> Approve</a>
        <a href="{{url('book_rejected', $item->id)}}" class="status-btn reject-btn"> Reject</a>
        <a href="{{url('book_returned', $item->id)}}" class="status-btn return-btn"> Returned</a>
    </div>
</td>

             </td>

                            
                               
                               
</tr>
                                  @endforeach
     </div>
            </div>
          </div>
          

        @include('admin.footer')
  