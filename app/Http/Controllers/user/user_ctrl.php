<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Mail\Contact;
use App\Models\After_sales_order;
use App\Models\car_images;
use App\Models\cars_info;
use App\Models\Confeg_order;
use App\Models\Confeg_pdf;
use App\Models\confegration_brand;
use App\Models\contact_message;
use App\Models\Immediately_orders;
use App\Models\Inquiry_data;
use App\Models\v_room_order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Mail;

class user_ctrl extends Controller
{
    //main page 
    public function index()
    {
        return view('user_pages/index');
    }
    //configration page
    public function config_page()
    {
        $fetures_car = cars_info::where('confegration', 1)->where('status', 0)->get();
        $brands = confegration_brand::where('brand_name', 'BMW')
            ->orWhere('brand_name', 'MERCEDES')
            ->get();
        return view('user_pages/config_page', compact('brands', 'fetures_car'));
    }
    public function car_shop()
    {
        $cars = cars_info::paginate(20);
        $car_filter = cars_info::all();
        $car_brands = confegration_brand::all();
        $car_images = car_images::all();
        return view('user_pages.car_shop', compact('cars', 'car_images', 'car_filter', 'car_brands'));
    }
    //filter
    public function handleFilter(Request $request)
    {
        try {
            $brand = $request->input('brand_search');
            $model = $request->input('model');
            $transmission = $request->input('transmission');
            $mileage = $request->input('mileage');
            $engineCapacity = $request->input('engine_capacity');
            $color = $request->input('color');

            $query = cars_info::query();
            $car_filter = cars_info::all();
            if ($brand) {
                $query->where(function ($q) use ($brand) {
                    $q->where('brand', 'LIKE', '%' . $brand . '%')
                        ->orWhere('model', 'LIKE', '%' . $brand . '%');
                });
            }

            if ($model) {
                $query->orWhere('model', 'LIKE', '%' . $model . '%');
            }

            if ($transmission) {
                $query->orWhere('transmission', 'LIKE', '%' . $transmission . '%');
            }

            if ($mileage) {
                $query->orWhere('mileage', 'LIKE', '%' . $mileage . '%');
            }

            if ($engineCapacity) {
                $query->orWhere('engine_capacity', 'LIKE', '%' . $engineCapacity . '%');
            }

            if ($color) {
                $query->orWhere('color', 'LIKE', '%' . $color . '%');
            }

            $cars = $query->paginate(20);
            $car_images = car_images::all();
            $car_brands = confegration_brand::all();
            return view('user_pages.car_shop', compact('cars', 'car_images', 'car_filter', 'car_brands'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error filtering cars');
        }
    }
    //search function
    public function search(Request $req)
    {
        $qaury = $req->search;
        $car_filter = cars_info::all();
        $car_brands = confegration_brand::all();
        $car_images = car_images::all();
        $cars = cars_info::where('brand', 'LIKE', '%' . $qaury . '%')
            ->orwhere('transmission', 'LIKE', '%' . $qaury . '%')
            ->orwhere('name', 'LIKE', '%' . $qaury . '%')
            ->orwhere('mileage', 'LIKE', '%' . $qaury . '%')
            ->orwhere('color', 'LIKE', '%' . $qaury . '%')
            ->orwhere('engine_capacity', 'LIKE', '%' . $qaury . '%')
            ->orwhere('model', 'LIKE', '%' . $qaury . '%')->paginate(20);
        return view('user_pages.car_shop', compact('cars', 'car_images', 'car_filter', 'car_brands'));
    }
    public function sort_by_newest()
    {
        $cars = cars_info::latest()->paginate(20);
        $car_filter = cars_info::all();
        $car_images = car_images::all();
        return view('user_pages.car_shop', compact('cars', 'car_images', 'car_filter'));
    }
    //sort by oldest
    public function sortby_oldest()
    {
        $cars = cars_info::orderBy('created_at', 'asc')->paginate(20);
        $car_filter = cars_info::all();
        $car_images = car_images::all();
        return view('user_pages.car_shop', compact('cars', 'car_images', 'car_filter'));
    }
    //
    //sort by low price
    public function sortby_price_low()
    {
        $cars = cars_info::orderBy('price', 'asc')->paginate(20);
        $car_filter = cars_info::all();
        $car_images = car_images::all();
        return view('user_pages.car_shop', compact('cars', 'car_images', 'car_filter'));
    }
    //sort by high price
    public function sortby_price_high()
    {
        $cars = cars_info::orderBy('price', 'desc')->paginate(20);
        $car_filter = cars_info::all();
        $car_images = car_images::all();
        return view('user_pages.car_shop', compact('cars', 'car_images', 'car_filter'));
    }
    //=======================
    //================================confegrartion felter================================================
    public function sort_by_newest_Confegration($brand_id)
    {
        $brand = confegration_brand::find($brand_id);
        $cars = cars_info::latest()->where('confegration', 1)->where('brand', $brand->brand_name)->paginate(20);
        $car_filter = cars_info::all();
        $car_images = car_images::all();

        return view('user_pages.confegration_car_shop', compact('cars', 'car_images', 'car_filter', 'brand'));
    }
    //sort by oldest
    public function sortby_oldest_Confegration($brand_id)
    {
        $brand = confegration_brand::find($brand_id);
        $cars = cars_info::orderBy('created_at', 'asc')->where('confegration', 1)->where('brand', $brand->brand_name)->paginate(20);
        $car_images = car_images::all();
        $car_filter = cars_info::all();
        return view('user_pages.confegration_car_shop', compact('brand', 'cars', 'car_images', 'car_filter'));
    }
    //sort by low price
    public function sortby_price_low_Confegration($brand_id)
    {
        $brand = confegration_brand::find($brand_id);
        $cars = cars_info::orderBy('price', 'asc')->where('confegration', 1)->where('brand', $brand->brand_name)->paginate(20);
        $car_images = car_images::all();
        $car_filter = cars_info::all();
        return view('user_pages.confegration_car_shop', compact('brand', 'cars', 'car_images', 'car_filter'));
    }
    //sort by high price
    public function sortby_price_high_Confegration($brand_id)
    {
        $brand = confegration_brand::find($brand_id);
        $cars = cars_info::orderBy('price', 'desc')->where('confegration', 1)->where('brand', $brand->brand_name)->paginate(20);
        $car_filter = cars_info::all();
        $car_images = car_images::all();
        return view('user_pages.confegration_car_shop', compact('brand', 'cars', 'car_images', 'car_filter'));
    }
    //end sort function
    //================================V_Room felter================================================
    public function sort_by_newest_V_Room()
    {

        $cars = cars_info::latest()->where('V_room', 1)->paginate(20);
        $car_filter = cars_info::all();
        $car_images = car_images::all();

        return view('user_pages/v_room_cars', compact('cars', 'car_images', 'car_filter'));
    }
    //sort by oldest
    public function sortby_oldest_V_Room()
    {
        $cars = cars_info::orderBy('created_at', 'asc')->where('V_room', 1)->paginate(20);
        $car_images = car_images::all();
        $car_filter = cars_info::all();
        return view('user_pages/v_room_cars', compact('cars', 'car_images', 'car_filter'));
    }
    //sort by low price
    public function sortby_price_low_V_Room()
    {

        $cars = cars_info::orderBy('price', 'asc')->where('V_room', 1)->paginate(20);
        $car_images = car_images::all();
        $car_filter = cars_info::all();
        return view('user_pages/v_room_cars', compact('cars', 'car_images', 'car_filter'));
    }
    //sort by high price
    public function sortby_price_high_V_Room()
    {

        $cars = cars_info::orderBy('price', 'desc')->where('V_room', 1)->paginate(20);
        $car_filter = cars_info::all();
        $car_images = car_images::all();
        return view('user_pages/v_room_cars', compact('cars', 'car_images', 'car_filter'));
    }
    //end sort function

    //================================Immediately felter================================================
    public function sort_by_newest_Immediately()
    {
        $cars = cars_info::latest()->where('immeditately', 1)->paginate(20);
        $car_filter = cars_info::all();
        $car_images = car_images::all();
        return view('user_pages/immeditately_cars', compact('cars', 'car_images', 'car_filter'));
    }
    //sort by oldest
    public function sortby_oldest_Immediately()
    {
        $cars = cars_info::orderBy('created_at', 'asc')->where('immeditately', 1)->paginate(20);
        $car_images = car_images::all();
        $car_filter = cars_info::all();
        return view('user_pages/immeditately_cars', compact('cars', 'car_images', 'car_filter'));
    }
    //sort by low price
    public function sortby_price_low_Immediately()
    {

        $cars = cars_info::orderBy('price', 'asc')->where('immeditately', 1)->paginate(20);
        $car_images = car_images::all();
        $car_filter = cars_info::all();
        return view('user_pages/immeditately_cars', compact('cars', 'car_images', 'car_filter'));
    }
    //sort by high price
    public function sortby_price_high_Immediately()
    {

        $cars = cars_info::orderBy('price', 'desc')->where('immeditately', 1)->paginate(20);
        $car_filter = cars_info::all();
        $car_images = car_images::all();
        return view('user_pages/immeditately_cars', compact('cars', 'car_images', 'car_filter'));
    }
    //end sort function

    //confegration_cars
    public function confegration_cars($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);
        $brand = confegration_brand::find($id);
        $cars = cars_info::where('brand', $brand->brand_name)->where('confegration', 1)->paginate();
        $car_filter = cars_info::where('brand', $brand->brand_name)->where('confegration', 1)->get();
        $car_images = car_images::all();
        return view('user_pages.confegration_car_shop', compact('cars', 'car_images', 'car_filter', 'brand'));
    }
    //confeg car_details
    public function confeg_car_details($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);
        $car = cars_info::find($id);
        $car_images = car_images::where('car_id', $id)->get();
        return view('user_pages.confeg_car_details', compact('car', 'car_images'));
    }
    //complete confegration order page 
    public function complete_confegrayion_order($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);
        $car = cars_info::find($id);
        $car_images = car_images::where('car_id', $id)->get();
        return view('user_pages/confeg_details', compact('car', 'car_images'));
    }
    //complete confegration order function 
    public function complete_confegrayion_order_function(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'car_id' => 'required|exists:cars_infos,id',
        ]);

        $car_info = cars_info::find($request->car_id);
        $order_data = new Confeg_order();
        $userId = Auth::id();

        $order_data->email = $request->email;
        $order_data->name = $request->name;
        $order_data->phone = $request->phone;
        $order_data->address = $request->address;
        $order_data->city = $request->city;
        $order_data->car_id = $car_info->id;
        $order_data->user_id = $userId;

        $order_data->save();
        return redirect('/')->with('success_message', __('public.successmessage'));
    }
    //v-room car_details
    public function V_Room_car_details($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);
        $car = cars_info::find($id);
        $car_images = car_images::where('car_id', $id)->get();
        return view('user_pages.V_Room_car_details', compact('car', 'car_images'));
    }
    //v-room car_details
    public function Immediately_car_details($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);
        $car = cars_info::find($id);
        $car_images = car_images::where('car_id', $id)->get();
        return view('user_pages.immeditately_car_details', compact('car', 'car_images'));
    }
    //V_Room_list
    public function V_Room_list()
    {
        $cars = cars_info::where('v_room', 1)->paginate(20);
        $car_images = car_images::all();
        return view('user_pages/v_room_cars', compact('cars', 'car_images'));
    }
    public function immdtaly_list()
    {
        $cars = cars_info::where('immeditately', 1)->paginate(20);
        $car_images = car_images::all();
        return view('user_pages/immeditately_cars', compact('cars', 'car_images'));
    }
    //complete immedatilly  order page 
    public function complete_order($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);
        $car = cars_info::find($id);
        $car_images = car_images::where('car_id', $id)->get();
        return view('user_pages/compete_order', compact('car', 'car_images'));
    }

    //save confegrtion pdf 
    public function savePDF(Request $request)
    {
        // Validate the request
        $request->validate([
            'pdf' => 'required|mimes:pdf',
            'phone' => 'required',
            'city' => 'required',
        ]);

        // Get the authenticated user's ID
        $userId = Auth::id();

        // Retrieve the uploaded PDF file
        $pdfFile = $request->file('pdf');

        // Generate a unique file name
        $fileName = uniqid() . '.' . $pdfFile->getClientOriginalExtension();

        // Define the storage path
        $storagePath = public_path('config_pdfs');

        // Move the uploaded file to the storage path with the generated file name
        $pdfFile->move($storagePath, $fileName);

        // Save the file path and user ID to the database
        Confeg_pdf::create([
            'user_id' => $userId,
            'file_path' => 'config_pdfs/' . $fileName,
            'city' => $request->city,
            'phone' => $request->phone,
        ]);

        return redirect()->back();
        // Perform any additional actions or return a response
    }
    //Immediately_orders
    public function Immediately_orders(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'car_id' => 'required|exists:cars_infos,id',
        ]);

        $car_info = cars_info::find($request->car_id);
        $order_data = new Immediately_orders();
        $userId = Auth::id();

        $order_data->email = $request->email;
        $order_data->name = $request->name;
        $order_data->phone = $request->phone;
        $order_data->address = $request->address;
        $order_data->city = $request->city;
        $order_data->car_id = $car_info->id;
        $order_data->user_id = $userId;

        $order_data->save();
        return redirect('/')->with('success_message', __('public.successmessage'));
    }
    //inquiry_order
    public function inquiry_order(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'car_model' => 'required',
        ]);


        $order_data = new Inquiry_data();
        $userId = Auth::id();

        $order_data->email = $request->email;
        $order_data->name = $request->name;
        $order_data->phone = $request->phone;
        $order_data->address = $request->address;
        $order_data->city = $request->city;
        $order_data->car_model = $request->car_model;
        $order_data->user_id = $userId;
        $order_data->note = $request->note;

        $order_data->save();
        return redirect('/')->with('success_message', __('public.successmessage'));;
    }

    //personal_data_from_for_vroom_car

    public function personal_data_from_for_vroom_car($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);
        $car = cars_info::find($id);
        return view('user_pages/personal_data_from_for_vroom_car', compact('car'));
    }

    //reservation orders in vroom
    public function vroom_orders(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'car_id' => 'required|exists:cars_infos,id',
        ]);
        $car_info = cars_info::find($request->car_id);
        $order_data = new v_room_order();
        $userId = Auth::id();
        $order_data->email = $request->email;
        $order_data->name = $request->name;
        $order_data->phone = $request->phone;
        $order_data->address = $request->address;
        $order_data->city = $request->city;
        $order_data->car_id = $car_info->id;
        $order_data->user_id = $userId;
        $order_data->save();
        return redirect('/')->with('success_message', __('public.successmessage'));
    }

    public function after_sales_orders(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'service' => 'required',
        ]);


        $order_data = new After_sales_order();
        $userId = Auth::id();

        $order_data->email = $request->email;
        $order_data->name = $request->name;
        $order_data->phone = $request->phone;
        $order_data->address = $request->address;
        $order_data->city = $request->city;
        $order_data->service = $request->service;
        $order_data->user_id = $userId;
        $order_data->note = $request->note;

        $order_data->save();
        return redirect('/')->with('success_message', __('public.successmessage'));
    }
    //contact page
    public function contact_page()
    {
        return view('user_pages/contact_page');
    }
    //contact message function
    public function sendEmail(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'subject' => 'required',
                'message' => 'required|string',
            ]);

            $details = [
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'subject' => $validatedData['subject'],
                'message' => $validatedData['message'],
            ];

            Mail::to('Vikings4cars@gmail.com')->send(new Contact($details));
            $data = new contact_message();
            $data->email = $request->email;
            $data->name = $request->name;
            $data->subject = $request->subject;
            $data->message = $request->message;
            $data->save();
            return back()->with('success_message', __('public.successmessage2'));
        } catch (\Exception $e) {
            return back()->with('error_message', 'An error occurred while sending the email: ' . $e->getMessage());
        }
    }
}
