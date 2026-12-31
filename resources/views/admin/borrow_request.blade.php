```blade
<!DOCTYPE html>
<html>
    @include('admin.css')

    <style>
        .table-container {
            background: #2d3035;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .table {
            color: #8a8d93;
        }

        .table thead th {
            border-bottom: 1px solid #34373d;
            color: #db6574;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .table td {
            border-bottom: 1px solid #34373d;
            vertical-align: middle;
        }

        .img-fixed {
            width: 60px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #444;
        }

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

        .approve-btn {
            background: linear-gradient(45deg, #28a745, #20c997);
        }

        .approve-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(40,167,69,0.4);
        }

        .reject-btn {
            background: linear-gradient(45deg, #dc3545, #ff4d6d);
        }

        .reject-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(220,53,69,0.4);
        }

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

                    <h2 class="h5 no-margin-bottom" style="color: #fff;">
                        View All Borrow Requests
                    </h2>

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

                                @forelse($data as $request)

                                    @php
                                        $book = optional($request->book);
                                        $user = optional($request->user);

                                        $statusClass = match($request->status) {
                                            'Applied' => 'applied',
                                            'Approved' => 'approved',
                                            'Rejected' => 'rejected',
                                            'Returned' => 'returned',
                                            default => ''
                                        };
                                    @endphp

                                    <tr>

                                        <td>
                                            <img
                                                src="{{ asset('uploads/books/' . $book->book_img) }}"
                                                class="img-fixed"
                                                alt="Book Image"
                                            >
                                        </td>

                                        <td style="color: #fff; font-weight: bold;">
                                            {{ $book->quantity }}
                                        </td>

                                        <td style="color: #fff; font-weight: bold;">
                                            {{ $book->title }}
                                        </td>

                                        <td>
                                            {{ $user->phone }}
                                        </td>

                                        <td>
                                            {{ $user->email }}
                                        </td>

                                        <td style="color: #fff; font-weight: bold;">
                                            {{ $user->name }}
                                        </td>

                                        <td>
                                            <span class="status-badge {{ $statusClass }}">
                                                {{ $request->status }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="status-btn-group">

                                                <a href="{{ url('book_approved', $request->id) }}"
                                                   class="status-btn approve-btn">
                                                    Approve
                                                </a>

                                                <a href="{{ url('book_rejected', $request->id) }}"
                                                   class="status-btn reject-btn">
                                                    Reject
                                                </a>

                                                <a href="{{ url('book_returned', $request->id) }}"
                                                   class="status-btn return-btn">
                                                    Returned
                                                </a>

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center">
                                            No Borrow Requests Found!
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
  