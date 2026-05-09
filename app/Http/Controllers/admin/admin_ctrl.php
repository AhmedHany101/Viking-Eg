<?php

namespace App\Http\Controllers\admin;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

use App\Models\Login_history;

use App\Http\Controllers\Controller;
use App\Http\Controllers\user\user_ctrl;
use App\Mail\send_email;
use App\Models\After_sales_order;
use App\Models\car_images;
use App\Models\cars_info;
use App\Models\Confeg_order;
use App\Models\Confeg_pdf;
use App\Models\confegration_brand;
use App\Models\contact_message;
use App\Models\Immediately_orders;
use App\Models\Inquiry_data;
use App\Models\mails;
use App\Models\shipment_data;
use App\Models\User;
use App\Models\v_room_order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;
use PHPUnit\Framework\Constraint\Count;
use Symfony\Component\CssSelector\Node\FunctionNode;

class admin_ctrl extends Controller
{
    //define an construct to make logical condation to handle the pormotion of access page 
  
  
    public function __construct()
    {
        
        $this->middleware(function ($request, $next) {
            if (auth()->user()->role_as != env('admin') && !in_array($request->route()->getActionMethod(), ['stafPage'])) {
                abort(403, 'Unauthorized');
            }
            
            return $next($request);
        });
    }
    //dashboard
    public function index()
    {
        $confegPdfsCount = confeg_pdf::whereDate('created_at', now()->toDateString())->count();
        $immediatelyOrdersCount = Immediately_orders::whereDate('created_at', now()->toDateString())->count();
        $confegingOrdersCount = Confeg_order::whereDate('created_at', now()->toDateString())->count();
        $vRoomOrdersCount = v_room_order::whereDate('created_at', now()->toDateString())->count();
        $totalOrdersCount = $confegPdfsCount + $immediatelyOrdersCount + $vRoomOrdersCount + $confegingOrdersCount;
        $confegPdfsCount_per_year = confeg_pdf::whereYear('created_at', now()->year)->count();
        $immediatelyOrdersCount_per_year = Immediately_orders::whereYear('created_at', now()->year)->count();
        $vRoomOrdersCount_per_year = v_room_order::whereYear('created_at', now()->year)->count();
        $confegingOrdersCount_per_year = v_room_order::whereYear('created_at', now()->year)->count();

        $totalOrdersCount_per_year = $confegPdfsCount_per_year + $immediatelyOrdersCount_per_year + $vRoomOrdersCount_per_year + $confegingOrdersCount_per_year;
        //orders report chart 
        $immediatelyOrdersData = Immediately_orders::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->get();

        $confegPdfsData = confeg_pdf::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->get();
        $vRoomOrderData = v_room_order::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->get();
        $inquiryData = Inquiry_data::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->get();
        $ServiceData = After_sales_order::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->get();
        $confegrations_ordersData=Confeg_order::whereYear('created_at', now()->year)
        ->whereMonth('created_at', now()->month)
        ->get();
        //==================================
        //un seen order 
        $unseen_immed_order = Immediately_orders::where('seen', 0)->get();
        $unseen_confeg_order = Confeg_pdf::where('seen', 0)->get();
        $unseen_v_room_order = v_room_order::where('seen', 0)->get();
        $unseen_service_order = After_sales_order::where('seen', 0)->get();
        $unseen_inquiry_order = Inquiry_data::where('seen', 0)->get();
        $unseen_confegration_orders_order = Confeg_order::where('seen', 0)->get();

        $sortedDatas = collect([$unseen_immed_order, $unseen_confeg_order, $unseen_v_room_order, $unseen_service_order,$unseen_inquiry_order,$unseen_confegration_orders_order])
            ->flatten()
            ->sortBy('created_at');
        //=====================
        $currentMonthStart = Carbon::now()->startOfMonth();
        $currentMonthEnd = Carbon::now()->endOfMonth();

        //top sealing car
        $immediatelyOrdersCounting = Immediately_orders::select('car_id')->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
        ->get();
        $vRoomCounting = v_room_order::select('car_id')->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
        ->get();
        
        // Combine the counts and filter the top selling cars
        $topSellingCars = $immediatelyOrdersCounting
        ->concat($vRoomCounting)
        ->groupBy('car_id')
        ->filter(function ($items) {
            return $items->count() > 2;
        })
        ->map(function ($items) {
            $carCount = $items->count();
            $carId = $items->first()->car_id;
            return [
                'car_id' => $carId,
                'count' => $carCount,
            ];
        });
        //============================
        
        //mails and user 
            $today = Carbon::today();
            $users = new User();
            $mails = new mails();
            // Count the number of new users added today
            $newCustomers = $users->whereDate('created_at', $today)->count();
            // Count the number of mails sent today
            $emailsSent = $mails->whereDate('created_at', $today)->count();
         //=====================
         //contact message today
         $mails=contact_message::whereDate('created_at', $today)->get();
        return view('admin_pages/index', compact(
            'confegPdfsCount',
            'immediatelyOrdersCount',
            'totalOrdersCount',
            'confegPdfsCount_per_year',
            'immediatelyOrdersCount_per_year',
            'vRoomOrdersCount_per_year',
            'totalOrdersCount_per_year',
            'immediatelyOrdersData',
            'confegPdfsData',
            'vRoomOrderData',
            'inquiryData',
            'ServiceData',
            'unseen_immed_order',
            'unseen_confeg_order',
            'unseen_v_room_order',
            'unseen_service_order',
            'unseen_inquiry_order',
            'topSellingCars',
            'newCustomers',
            'emailsSent',
            'mails',
            'unseen_confegration_orders_order',
            'confegrations_ordersData',
        ));
    }
    //confeg_list page
    //staff page
    public function stafPage(){
        $shipping_data = shipment_data::latest()->get();
        return view('admin_pages/staff_page',compact('shipping_data'));
    }

    public function confeg_list()
    {
        $brands = confegration_brand::where('id', 26)->orWhere('id', 27)->get();
        return view('admin_pages/confeg_list', compact('brands'));
    }
    //Brand_list
    public function Brand_list()
    {
        $brands = confegration_brand::whereNotIn('id', [26, 27])->get();
        return view('admin_pages/brand_list', compact('brands'));
    }
    //add new confegration brand
    public function add_new_brand(Request $request)
    {
        try {
            $data = new confegration_brand();
            $data->brand_name = $request->brand_name;
            $data->brand_name_ar = $request->brand_name_ar;

            if ($request->has('brand_images')) {
                $imagefile = $request->file('brand_images');
                $ext = $imagefile->getClientOriginalExtension();
                $uploadpath = 'brand_images';
                $filename = time() . '.' . $ext;
                $imagefile->move($uploadpath, $filename);

                // Delete old image if it exists
                if ($data->brand_image) {
                    $oldImagePath = $uploadpath . '/' . $data->brand_image;
                    if (File::exists($oldImagePath)) {
                        File::delete($oldImagePath);
                    }
                }

                $data->brand_image = $filename;
            }

            $data->save();

            return response()->json([
                'success' => true,
                'product' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while adding the brand.',
                'error' => $e->getMessage(),
            ]);
        }
    }
    //edite brand
    public function edite_brand(Request $request)
    {
        try {
            $data = confegration_brand::find($request->id);

            if (!$data) {
                // Handle the case where the brand with the given ID is not found
                return response()->json(['error' => 'Brand not found'], 404);
            }

            $data->brand_name = $request->brand_name;
            $data->brand_name_ar = $request->brand_name_ar;

            if ($request->hasFile('newimage')) {
                $oldImage = $data->brand_image; // Retrieve the old image

                if ($oldImage && File::exists(public_path('brand_images/' . $oldImage))) {
                    File::delete(public_path('brand_images/' . $oldImage));
                }

                $imagefile = $request->file('newimage');
                $ext = $imagefile->getClientOriginalExtension();
                $uploadpath = 'brand_images';
                $filename = time() . '.' . $ext;
                $imagefile->move($uploadpath, $filename);
                $data->brand_image = $filename;
            }

            $data->save();

            return response()->json([
                'success' => true,
                'product' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while editing the brand.',
                'error' => $e->getMessage(),
            ]);
        }
    }
    //delete brand

    public function delete_brand($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);

        $data = confegration_brand::find($id);

        if (!$data) {
            return redirect()->back()->with('error', 'Brand not found');
        }

        $oldImage = $data->brand_image; // Retrieve the old image

        if ($oldImage && File::exists(public_path('brand_images/' . $oldImage))) {
            File::delete(public_path('brand_images/' . $oldImage));
        }

        $data->delete();

        return redirect()->back()->with('success', 'Delete success');
    }
    //car list 
    public function cars_list()
    {
        $cars = cars_info::all();
        return view('admin_pages/car_list', compact('cars'));
    }
    //add new car
    public function add_new_cars()
    {
        $car_brand = confegration_brand::all();
        return view('admin_pages/add_new_car', compact('car_brand'));
    }
    //car_info
    public function car_info($encrypted_car_id)
    {
        $id = Crypt::decryptString($encrypted_car_id);
        $data = cars_info::find($id);
        $car_brand = confegration_brand::all();

        $produc_images = car_images::where('car_id', $id)->get();

        return view('admin_pages.car_info', compact('data', 'produc_images', 'car_brand'));
    }
    public function add_new_car_function(Request $request)
    {
        try {
            // Create a new instance of the cars_info model
            $data = new cars_info();

            // Assign values from the request to the model properties
            $data->brand = $request->input('brand');
            $data->model = $request->input('model');
            $data->name = $request->input('name');
            $data->color = $request->input('color');
            $data->price = $request->input('price');
            $data->features = $request->input('features');
            $data->performance = $request->input('performance');
            $data->fuel_type = $request->input('fuel_type');
            $data->transmission = $request->input('transmission');
            $data->engine_capacity = $request->input('engine_capacity');
            $data->mileage = $request->input('mileage');
            $data->status = $request->has('status');
            $data->confegration = $request->has('confegration');
            $data->in_garage = $request->has('in_garage');
            $data->immeditately = $request->has('immeditately');
            $data->v_room = $request->has('v_room');
            if ($request->has('v_room')) {
                $data->deposit_role = 1;
            }
            $data->name_ar = $request->input('name_ar');
            $data->brand_ar = $request->input('brand_ar');
            $data->model_ar = $request->input('model_ar');
            $data->color_ar = $request->input('color_ar');
            $data->features_ar = $request->input('features_ar');
            $data->performance_ar = $request->input('performance_ar');
            $data->fuel_type_ar = $request->input('fuel_type_ar');
            $data->transmission_ar = $request->input('transmission_ar');
            $data->engine_capacity_ar = $request->input('engine_capacity_ar');

            // Handle the main car image upload
            if ($request->hasFile('image')) {
                $imagefile = $request->file('image');
                $ext = $imagefile->getClientOriginalExtension();
                $uploadpath = 'cars_images';
                $filename = time() . '.' . $ext;
                $imagefile->move($uploadpath, $filename);
                $data->image = $filename;
            }
            // Save the car information to the database
            $data->save();

            // Handle additional car images upload
            $car_images = new car_images();
            if ($request->hasFile('images')) {
                $i = 1;
                foreach ($request->file('images') as $item) {
                    $ext = $item->getClientOriginalExtension();
                    $filename = time() . $i++ . '.' . $ext;
                    $item->move($uploadpath, $filename);

                    // Use the existing instance to create the record
                    $car_images->create([
                        'car_id' => $data->id,
                        'image' => $filename,
                    ]);
                }
            }
            // Return a JSON response with success status and data
            return redirect()->back()->with('success', 'Car added successfully');
        } catch (\Exception $e) {
            // Return a JSON response with error status and message
            return redirect()->back()->with('error', 'Error adding car');
        }
    }
    //deelte car
    public function delete_car($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);

        $data = cars_info::find($id);

        if (!$data) {
            return redirect()->back()->with('error', 'car not found');
        }

        $oldImage = $data->brand_image; // Retrieve the old image

        if ($oldImage && File::exists(public_path('brand_images/' . $oldImage))) {
            File::delete(public_path('cars_images/' . $oldImage));
        }
        $images = car_images::where('car_id', $data->id)->get();
        foreach ($images as $image) {
            $image_path = 'cars_images/' . $image->image;
            if (File::exists($image_path)) {
                File::delete($image_path);
            }
            $image->delete();
        }
        $data->delete();

        return redirect()->back()->with('success', 'Delete success');
    }
    //edite car info
    public function edite_car($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);
        $data = cars_info::find($id);
        $car_brand = confegration_brand::all();
        $produc_images = car_images::where('car_id', $id)->get();
        return view('admin_pages.edite_car_info', compact('data', 'produc_images', 'car_brand'));
    }
    //edite function 
    public function edite_car_function(Request $request)
    {
        try {
            // Create a new instance of the cars_info model
            $data = cars_info::find($request->id);

            // Assign values from the request to the model properties
            $data->brand = $request->input('brand');
            $data->model = $request->input('model');
            $data->name = $request->input('name');
            $data->color = $request->input('color');
            $data->price = $request->input('price');
            $data->features = $request->input('features');
            $data->performance = $request->input('performance');
            $data->fuel_type = $request->input('fuel_type');
            $data->transmission = $request->input('transmission');
            $data->engine_capacity = $request->input('engine_capacity');
            $data->mileage = $request->input('mileage');
            $data->status = $request->has('status');
            $data->confegration = $request->has('confegration');
            $data->in_garage = $request->has('in_garage');
            $data->immeditately = $request->has('immeditately');
            $data->v_room = $request->has('v_room');
            if ($request->has('v_room')) {
                $data->deposit_role = 1;
            }
            $data->name_ar = $request->input('name_ar');
            $data->brand_ar = $request->input('brand_ar');
            $data->model_ar = $request->input('model_ar');
            $data->color_ar = $request->input('color_ar');
            $data->features_ar = $request->input('features_ar');
            $data->performance_ar = $request->input('performance_ar');
            $data->fuel_type_ar = $request->input('fuel_type_ar');
            $data->transmission_ar = $request->input('transmission_ar');
            $data->engine_capacity_ar = $request->input('engine_capacity_ar');

            // Handle the main car image upload
            if ($request->hasFile('image')) {
                $oldImage = $data->image;
                if ($oldImage && File::exists(public_path('cars_images/' . $oldImage))) {
                    File::delete(public_path('cars_images/' . $oldImage));
                }
                $imagefile = $request->file('image');
                $ext = $imagefile->getClientOriginalExtension();
                $uploadpath = 'cars_images';
                $filename = time() . '.' . $ext;
                $imagefile->move($uploadpath, $filename);
                $data->image = $filename;
            }
            // Save the car information to the database
            $data->save();

            if ($request->hasFile('images')) {
                $uploadpath = 'cars_images';
                $car_images = new car_images();
                $i = 1;
                foreach ($request->file('images') as $item) {
                    $ext = $item->getClientOriginalExtension();
                    $filename = time() . $i++ . '.' . $ext;
                    $item->move($uploadpath, $filename);

                    // Use the new instance to create the record
                    $car_images->create([
                        'car_id' => $data->id,
                        'image' => $filename,
                    ]);
                }
            }

            // Return a JSON response with success status and data
            return redirect()->back()->with('success', 'Car Information Edite successfully');
        } catch (\Exception $e) {
            // Return a JSON response with error status and message
            return redirect()->back()->with('error', 'Error adding car');
        }
    }
    //delete image 
    public function delete_product_fun($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);


        $produc_image = car_images::findOrFail($id);
        $image = 'cars_images/' . $produc_image->image;
        if (File::exists($image)) {
            File::delete($image);
        }
        $produc_image->delete();
        return redirect()->back()->with('success', 'Car Information Edite successfully');
    }
    //user_list
    public function user_list()
    {
        try {
            $users = User::where('role_as', 0)->orderBy('created_at', 'desc')->get();
            return view('admin_pages/user_list', compact('users'));
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //user_details
    public function user_details($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);
        $User_info = User::find($id);
        $user_config_order = Confeg_pdf::where('user_id', $id)->get();
        $user_immediately_order = Immediately_orders::where('user_id', $id)->get();
        $user_inquiry_order = Inquiry_data::where('user_id', $id)->get();
        $user_v_room_order = v_room_order::where('user_id', $id)->get();
        return view('admin_pages/user_details', compact('User_info', 'user_config_order', 'user_immediately_order', 'user_inquiry_order', 'user_v_room_order'));
    }
    //delete_user
    public function delete_user($encrypted_id)
    {
        $id = Crypt::decryptString($encrypted_id);
        $user = User::findOrFail($id);
        $user->delete();
        return redirect('/admin/User/List');
    }
    //send_email_from
    public function send_email_from($encrypted_id)
    {
        try {
            $user = auth()->user();
            $id = Crypt::decryptString($encrypted_id);
            $User_email = User::findOrFail($id);
            $email = $User_email->email;
            return view('admin_pages.send_email', compact('email'));
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Handle decryption exception
            return redirect()->back()->with('error', 'Invalid encrypted ID.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Handle model not found exception
            return redirect()->back()->with('error', 'User not found.');
        } catch (\Exception $e) {
            // Handle other exceptions
            return redirect()->back()->with('error', 'An error occurred.');
        }
    }
    //send_email_function
    public function send_email_function(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'message' => 'required',
            ]);

            $get_email = $request->email;
            $get_message = $request->message;
            $data = new mails();
            $data->sender_id = auth()->user()->id;
            $get_id = User::where('email', $request->email)->first();

            if ($get_id) {
                $data->receiver_id = $get_id->id; // Access the 'id' property of the user
                $data->message = $get_message;
                $data->save();

                Mail::to($request->email)->send(new send_email($get_email, $get_message));

                return redirect()->back()->with('success_message', 'Message Sent');
            } else {
                return redirect()->back()->with('error_message', 'Receiver not found.')->withInput();
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred while sending the email.')->withInput();
        }
    }
    //mails_report_Page
    public function mails_report_Page()
    {
        try {
            $stuff_auth_report = mails::orderBy('created_at', 'desc')->get();
            $users = User::all();
            $user = auth()->user();

            return view('admin_pages/mails_report', compact('stuff_auth_report', 'users'));
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //delete mail
    public function delete_mail($id)
    {
        $mails = mails::findOrFail($id);
        $mails->delete();
        return redirect()->back()->with('success', 'Mail deleted');
    }
    //confegration_orders_list
    public function confegration_orders_list()
    {
        $orders = Confeg_pdf::all();
        return view('admin_pages/confegration_orders_list', compact('orders'));
    }
    //top_selling_report_page
    public function top_selling_report_page()
    {
        $currentYearStart = Carbon::now()->startOfYear();
        $currentYearEnd = Carbon::now()->endOfYear();
    
        // Top selling car
        $immediatelyOrdersCounting = Immediately_orders::select('car_id')
            ->whereBetween('created_at', [$currentYearStart, $currentYearEnd])
            ->get();
        $vRoomCounting = v_room_order::select('car_id')
            ->whereBetween('created_at', [$currentYearStart, $currentYearEnd])
            ->get();
        
        // Combine the counts and filter the top selling cars
        $topSellingCars = $immediatelyOrdersCounting
            ->concat($vRoomCounting)
            ->groupBy('car_id')
            ->filter(function ($items) {
                return $items->count() > 2;
            })
            ->map(function ($items) {
                $carCount = $items->count();
                $carId = $items->first()->car_id;
                return [
                    'car_id' => $carId,
                    'count' => $carCount,
                ];
            });
            
        return view('admin_pages.top_selling_report_page', compact('topSellingCars'));
    }
    //immedatly_orders_list
    public function immedatly_orders_list()
    {
        $orders = Immediately_orders::all();
        return view('admin_pages/immedatly_orders_list', compact('orders'));
    }
     //immedatly_orders_list
    public function confegrations_orders_list()
    {
        $orders = Confeg_order::all();
        return view('admin_pages/confeg_orders', compact('orders'));
    }
    //v_room_orders_list
    public function VRoom_orders_list()
    {
        $orders = v_room_order::all();
        return view('admin_pages/v_room_order_list', compact('orders'));
    }

    //after_sales_services_orders_list
    public function after_sales_services_orders_list()
    {
        $orders = After_sales_order::all();
        return view('admin_pages/after_sales_orders_list', compact('orders'));
    }
    //inquiry_order_list
    public function inquiry_orders_list()
    {
        $orders = Inquiry_data::all();
        return view('admin_pages/Inquiry_requst_list', compact('orders'));
    }
    //order_details
    public function Immediately_order_details($encrypted_order_id)
    {
        $id = Crypt::decryptString($encrypted_order_id);
        $data = Immediately_orders::find($id);
        return view('admin_pages/Immediately_orders_details', compact('data'));
    }
    //order_details
    public function confeg_order_details($encrypted_order_id)
    {
        $id = Crypt::decryptString($encrypted_order_id);
        $data = Confeg_order::find($id);
        return view('admin_pages/confeg_details', compact('data'));
    }
    //change_in_status
    public function change_Immediately_order_in_status(Request $request)
    {
        try {
            $data = Immediately_orders::findOrFail($request->id);
            $data->seen = 1;
            $data->update();
            return redirect()->back()->with('success', 'Status Change');
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
     //change_in_status
     public function change_confegration_order_in_status(Request $request)
     {
         try {
             $data = Confeg_order::findOrFail($request->id);
             $data->seen = 1;
             $data->update();
             return redirect()->back()->with('success', 'Status Change');
         } catch (\Exception $e) {
             // Handle the exception, e.g., log the error or display an error message
             return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
         }
     }
    //delete order from confegration
    public function delete_confegr_order($encrypted_order_id)
    {
        try {
            $id = Crypt::decryptString($encrypted_order_id);
            $data = Confeg_order::find($id);
            $data->delete();
            return redirect()->back()->with('success', 'Order Deleted');
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //delete order from Immediately
    public function delete_Immediately_order($encrypted_order_id)
    {
        try {
            $id = Crypt::decryptString($encrypted_order_id);
            $data = Immediately_orders::find($id);
            $data->delete();
            return redirect()->back()->with('success', 'Order Deleted');
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //change_in_status
    public function change_confegration_orders_in_status(Request $request)
    {
        try {
            $data = Confeg_pdf::findOrFail($request->id);
            $data->seen = 1;
            $data->update();
            return redirect()->back()->with('success', 'Status Change');
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //delete order from confegration
    public function delete_confg_order($encrypted_order_id)
    {
        try {
            $id = Crypt::decryptString($encrypted_order_id);
            $data = Confeg_pdf::find($id);
            $data->delete();
            return redirect()->back()->with('success', 'Order Deleted');
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //change_in_status
    public function change_vRoom_orders_in_status(Request $request)
    {
        try {
            $data = v_room_order::findOrFail($request->id);
            $data->seen = 1;
            $data->update();
            return redirect()->back()->with('success', 'Status Change');
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //vRoom_order_details
    public function vRoom_order_details($encrypted_order_id)
    {
        $id = Crypt::decryptString($encrypted_order_id);
        $data = v_room_order::find($id);
        return view('admin_pages/vRoom_orders_details', compact('data'));
    }
    //delete order from vRoom
    public function delete_vRoom_order($encrypted_order_id)
    {
        try {
            $id = Crypt::decryptString($encrypted_order_id);
            $data = v_room_order::find($id);
            $data->delete();
            return redirect()->back()->with('success', 'Order Deleted');
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //change_Inquiry_in_status
    public function change_Inquiry_in_status(Request $request)
    {
        try {
            $data = Inquiry_data::findOrFail($request->id);
            $data->seen = 1;
            $data->update();
            return redirect()->back()->with('success', 'Status Change');
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //vRoom_order_details
    public function Inquiry_orders_details($encrypted_order_id)
    {
        $id = Crypt::decryptString($encrypted_order_id);
        $data = Inquiry_data::find($id);
        return view('admin_pages/Inquiry_orders_details', compact('data'));
    }
    //delete order from Inquiry
    public function delete_Inquiry_order($encrypted_order_id)
    {
        try {
            $id = Crypt::decryptString($encrypted_order_id);
            $data = Inquiry_data::find($id);
            $data->delete();
            return redirect()->back()->with('success', 'Order Deleted');
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //Service_orders_details
    public function Service_orders_details($encrypted_order_id)
    {
        $id = Crypt::decryptString($encrypted_order_id);
        $data = After_sales_order::find($id);
        return view('admin_pages/service_orders_details', compact('data'));
    }
    //delete_Service_order
    public function delete_Service_order($encrypted_order_id)
    {
        try {
            $id = Crypt::decryptString($encrypted_order_id);
            $data = After_sales_order::find($id);
            $data->delete();
            return redirect()->back()->with('success', 'Order Deleted');
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //change_Service_in_status
    public function change_Service_in_status(Request $request)
    {
        try {
            $data = After_sales_order::findOrFail($request->id);
            $data->seen = 1;
            $data->update();
            return redirect()->back()->with('success', 'Status Change');
        } catch (\Exception $e) {
            // Handle the exception, e.g., log the error or display an error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
      //login hostory 
    public function login_history()
    {
        $login_history = Login_history::orderBy('created_at', 'desc')->get();
        $users = User::get();
        return view('admin_pages.login_history', compact('login_history', 'users'));
    }
}
