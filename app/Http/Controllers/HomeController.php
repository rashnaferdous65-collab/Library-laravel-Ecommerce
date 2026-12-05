<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\User;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use App\Models\Create;


class HomeController extends Controller
{
      public function index(){

        $user= User::all()->count();
        $book=Book::all()->count();
        $create=Create::all()->count();
        $borrow= Borrow::where('status', 'apporved')->count();
         $returned= Borrow::where('status', 'returned')->count();
        return view('admin.index', compact('user', 'book', 'borrow', 'returned' , 'create'));
    }

    public function home(){

      $data=Book::all();
      return view('home.index', compact('data'));
    }

    public function book_details($id){
$data= Book::findOrFail($id);
      return view('home.book_details', compact('data'));
    }

public function apply_borrow($id)
{
    $data = Book::findOrFail($id);

    $quantity = $data->quantity;

    if ($quantity >= 1) {

        if (Auth::check()) {

            $borrow = new Borrow;

            $borrow->book_id = $id;   // fixed
            $borrow->user_id = Auth::id();
            $borrow->status = 'Applied';

            $borrow->save();
            

             flash()->success('Your borrow request has been sent to the admin');
            return redirect()->back();
             

        } else {

           
                  flash()->success('Please login to borrow a book');
                   return redirect('/login');
        }

    } else {

         flash()->success('Book Are not Available for This moment');
 return redirect()->back();

    }

   

}

 public function my_history(){
   if(Auth::id()){

    $userid= Auth::user()->id;
    $data=Borrow::where('user_id', '=', $userid)->get();

     return view('home.my_history', compact('data'));
   }


 

    }


    public function cancel_order($id){


    $data=Borrow::findOrFail($id);

    $data->delete();

      flash()->success('Borrow Returned Successfully!');
    return redirect()->back();

}


public function explore(){
$data=Book::all();
$category=Category::all();
  return view('home.explore', compact('data' , 'category'));
}

public function search_here(Request $request){
$category=Category::all();
$search= $request->search;
$data= Book::where('title', 'LIKE', '%' . $search. '%')
 ->orWhere('auther_name', 'LIKE', '%' . $search . '%')
->get();

 return view('home.explore', compact('data', 'category'));

}

public function cat_search($id){
$category=Category::all();
  $data=Book::where('category_id', $id)->get();

   return view('home.explore', compact('data', 'category'));
}

public function create(){


  return view('home.create');
}

public function upload_create(Request $request)
{
    $data = new Create;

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

    flash()->success('Library Card Apply Successfully!');
    return redirect()->back();
}
}
