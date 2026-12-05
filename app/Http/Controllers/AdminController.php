<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Create;

class AdminController extends Controller
{
  public function book_category(){
$data=Category::all();
    return view('admin.book_category', compact('data'));
  }

  public function add_category(Request $request){

 $data = New Category;

 $data->cat_title= $request->cat_title;

 $data->save();
  flash()->success('Book Category Added successfully!');
 return redirect()->back();

  }

public function  delete_category($id){
    $data = Category::findOrFail($id); 
    $data->delete();
    flash()->success('Book Category Deleted successfully!');
 return redirect()->back();

    
}

public function edit_category($id){
$data=Category::findOrFail($id);
return view('admin.edit_category', compact('data'));

}

public function update_category(Request $request, $id){

$data= Category::findOrFail($id);

$data->cat_title= $request->cat_title;

$data->save();
 flash()->success('Book Category Updated successfully!');
 return redirect('/book_category');

}

public function add_book(){
 $data= Category::all();
  return view('admin.add_book', compact('data'));
}

public function upload_details(Request $request)
{
 

    
    $book = new Book;

    $book->title = $request->title;
    $book->auther_name = $request->auther_name;
    $book->price = $request->price;
    $book->description = $request->description;
    $book->quantity = $request->quantity;
    $book->category_id = $request->category_id; 

  
    if ($request->hasFile('book_img')) {
        $bookImg = $request->file('book_img');
        $bookImgName = time().'_book.'.$bookImg->getClientOriginalExtension();
        $bookImg->move(public_path('uploads/books'), $bookImgName);
        $book->book_img = $bookImgName;
    }

   
    if ($request->hasFile('auther_img')) {
        $authorImg = $request->file('auther_img');
        $authorImgName = time().'_author.'.$authorImg->getClientOriginalExtension();
        $authorImg->move(public_path('uploads/authors'), $authorImgName);
        $book->auther_img = $authorImgName;
    }

   
    $book->save();


    flash()->success('Book Details Added Successfully!');
    return redirect()->back(); 
}

public function view_book(){
$book= Book::all();
  return view('admin.view_book', compact( 'book'));
}

public function delete_book($id){

  $data= Book::findOrFail($id);

  $data->delete();

   flash()->success('Book Details Deleted successfully!');
 return redirect()->back();
}

public function edit_book($id){


$data= Category::all();
  $book= Book::findOrFail($id);

  return view('admin.edit_book', compact('data', 'book'));
}

public function update_details(Request $request, $id)
{
 

    
    $book= Book::findOrFail($id);

    $book->title = $request->title;
    $book->auther_name = $request->auther_name;
    $book->price = $request->price;
    $book->description = $request->description;
    $book->quantity = $request->quantity;
    $book->category_id = $request->category_id; 

  
    if ($request->hasFile('book_img')) {
        $bookImg = $request->file('book_img');
        $bookImgName = time().'_book.'.$bookImg->getClientOriginalExtension();
        $bookImg->move(public_path('uploads/books'), $bookImgName);
        $book->book_img = $bookImgName;
    }

   
    if ($request->hasFile('auther_img')) {
        $authorImg = $request->file('auther_img');
        $authorImgName = time().'_author.'.$authorImg->getClientOriginalExtension();
        $authorImg->move(public_path('uploads/authors'), $authorImgName);
        $book->auther_img = $authorImgName;
    }

   
    $book->save();


    flash()->success('Book Details Updated Successfully!');
    return redirect('view_book'); 
}

public function borrow_request(){

$data= Borrow::all();
  return view('admin.borrow_request', compact('data'));
}
public function book_approved($id)
{
    $data = Borrow::find($id);

    if (!$data) {
        return redirect()->back();
    }

    if ($data->status == 'Approved') {
        return redirect()->back();
    }

    $book = Book::find($data->book_id);

    if (!$book || $book->quantity <= 0) {
        return redirect()->back()
            ->with('error', 'Book is not available right now!');
    }

    
    $book->decrement('quantity');

    
    $data->status = 'Approved';
    $data->save();

  flash()->success('Borrow Request Apporoved Successfully!');
    return redirect()->back();
}


public function book_rejected($id)
{
    $data = Borrow::find($id);

    if (!$data) {
        return redirect()->back();
    }

    if ($data->status == 'Rejected') {
        return redirect()->back();
    }

    $data->status = 'Rejected';
    $data->save();

    flash()->success('Borrow Request Rejected Successfully!');
    return redirect()->back();
}


public function book_returned($id)
{
    $data = Borrow::find($id);

    if (!$data) {
        return redirect()->back();
    }

    if ($data->status == 'Returned') {
        return redirect()->back();
    }

    $data->status = 'Returned';
    $data->save();

    $book = Book::find($data->book_id);

    if ($book) {
        $book->increment('quantity');
    }

   flash()->success('Book Order Cancelled Successfully!');
    return redirect()->back();
}

public function library_list(){

$data=Create::all();
    return view('admin.library_list', compact('data'));
}


public function delete_card($id){

    $data=Create::findOrFail($id);

    $data->delete();
    flash()->success('Library Card Details Deleted Successfully!');
    return redirect()->back();
}

public function edit_card($id){

$data=Create::findOrFail($id);
    return view('admin.edit_card', compact('data'));
}

public function update_card( Request $request, $id){

$data=Create::findOrFail($id);

 $data->name = $request->name;
    $data->description = $request->description;
    $data->email = $request->email;
    $data->phone = $request->phone;
    $data->address = $request->address;

    if ($request->hasFile('image')) {
        $image = $request->file('image');

        $imageName = time() . '_create.' . $image->getClientOriginalExtension();

        $image->move(public_path('uploads/create'), $imageName);

        $data->image = $imageName;
    }

    $data->save();

    flash()->success('Library Card Details Updated Successfully!');
    return redirect('library_list');

}
}