<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\cars_info;
use App\Models\paymentData;
use App\Models\paymentStatus;
use App\Models\shiping_document;
use App\Models\shipment_data;
use App\Models\shipment_item;
use App\Models\tracking_status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class shipping_ctrl extends Controller
{
    //add shipping requst page
    public function shipping_reqest_from()
    {
        //user data
        $users = User::where('role_as', 0)->where('isactivated', 1)->get();
        return view('admin_pages/new_shipment_request_from', compact('users'));
    }
    //addNewShippingFunction
    public function addNewShippingFunction(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required',
                'user_name' => 'required',
                'phone1' => 'required',
                'address' => 'required',
                'document' => 'mimes:pdf',
            ]);

            $data = new shipment_data();
            $data->user_id = $request->user_id;
            $data->user_name = $request->user_name;
            $data->user_phone1 = $request->phone1;
            $data->user_phone2 = $request->phone2;
            $data->user_address = $request->address;
            $data->tracking_no = rand(1000, 99999999);
            $data->notice = $request->notice;
            $data->status = $request->status;

            // Retrieve the uploaded PDF file
            if ($request->hasFile('document')) {
                $pdfFile = $request->file('document');
                $fileName = uniqid() . '.' . $pdfFile->getClientOriginalExtension();
                $storagePath = public_path('shipping_document');
                $pdfFile->move($storagePath, $fileName);
                $data->documnt = 'shipping_document/' . $fileName;
            }

            $data->save();
            $encrypted_id = Crypt::encryptString($data->id);

            return redirect()->route('shipment.details', ['shipment_id' => $encrypted_id])->with('success', 'Shipment added successfully');
        } catch (\Exception $e) {
            // Return a redirect with error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //edite shipping data function
    public function editeShippingDataForm($shipment_id)
    {
        $id = Crypt::decryptString($shipment_id);
        $shipping_data = shipment_data::find($id);
        $users = User::where('role_as', 0)->where('isactivated', 1)->get();
        return view('admin_pages/edite_shipment_data', compact('shipping_data', 'users'));
    }
    //editeshippingfinction
    public function editeshippingfinction(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required',
                'user_name' => 'required',
                'phone1' => 'required',
                'address' => 'required',
                'document' => 'mimes:pdf',
            ]);

            $data = shipment_data::find($request->id);
            $data->user_id = $request->user_id;
            $data->user_name = $request->user_name;
            $data->user_phone1 = $request->phone1;
            $data->user_phone2 = $request->phone2;
            $data->user_address = $request->address;
            $data->notice = $request->notice;
            $data->status = $request->status;

            // Retrieve the uploaded PDF file
            if ($request->hasFile('document')) {
                $pdfFile = $request->file('document');
                $fileName = uniqid() . '.' . $pdfFile->getClientOriginalExtension();
                $storagePath = public_path('shipping_document');

                // Delete the old file if it exists
                if (!empty($data->documnt)) {
                    $oldFilePath = public_path($data->documnt);
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }

                $pdfFile->move($storagePath, $fileName);
                $data->documnt = 'shipping_document/' . $fileName;
            }

            $data->save();
            $encrypted_id = Crypt::encryptString($data->id);

            return redirect()->route('shipmentDetailsData', ['shipment_id' => $encrypted_id])->with('success', 'Shipment added successfully');
        } catch (\Exception $e) {
            // Return a redirect with error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //shipping_item_from
    public function shipping_item_from($shipment_id)
    {
        $id = Crypt::decryptString($shipment_id);

        $shipping_data = shipment_data::find($id);
        $cars = cars_info::all();
        return view('admin_pages/shipment_item_from', compact('id', 'shipping_data', 'cars'));
    }
    //add shipping item data
    public function addShippingItemData(Request $request)
    {
        try {
            //save car details
            $carData = new shipment_item();
            $validator1 = Validator::make($request->all(), [
                // 'car_id' => 'required',
                'car_name' => 'required',
            ], [
                'car_name.required' => 'The car name field is required.',
                // 'car_price_LE.required' => 'The car price (LE) field is required.',
                // 'CarPriceEU.required' => 'The car price (EU) field is required.',
            ]);

            if ($validator1->fails()) {
                return redirect()->back()->withErrors($validator1)->withInput();
            }

            $carData->car_id = $request->car_id;
            $carData->car_name = $request->car_name;
            $carData->car_price_LE = $request->car_price_LE;
            $carData->car_price_eu = $request->CarPriceEU;
            $carData->shipment_id = $request->shipment_id;
            $carData->car_details = $request->car_details;
              //status 
                //0 => 'Contract'
                //1 => 'Pay for the car '
                //2 => 'Internal Freight '
                //3 => 'Ocean Freight '
                //4 => ' Customs Clearance '
                //5 => 'The car is in our Showroom'
            //====================
            $carData->status = $request->status;
            if ($request->hasFile('car_image')) {
                $imagefile = $request->file('car_image');
                $ext = $imagefile->getClientOriginalExtension();
                $uploadpath = 'shipping_cars_images';
                $filename = time() . '.' . $ext;
                $imagefile->move($uploadpath, $filename);
                $carData->car_image = $filename;
            }
            $carData->user_id = $request->user_id;
            $carData->save();
            //========================================================================
            //save payment data
            $paymentData = new paymentData();
            $request->validate([

                //Currance LE
                // 'car_price_le' => 'required',
                // 'paid_car_price_le' => 'required',
                // 'remaining_car_price_le' => 'required',

                // 'shipping_cost_le' => 'required',
                // 'paid_shipping_cost_le' => 'required',
                // 'remaining_shipping_cost_le' => 'required',

                // 'company_commission_le' => 'required',
                // 'paid_company_commission_le' => 'required',
                // 'remaining_company_commission_le' => 'required',

                // 'conversion_commission_le' => 'required',
                // 'paid_conversion_commission_le' => 'required',
                // 'remaining_conversion_commission_le' => 'required',

                'customs_le' => 'required',
                'paid_customs_le' => 'required',
                'remaining_customs_le' => 'required',

                'customs_clearance_commission_le' => 'required',
                'paid_customs_clearance_commission_le' => 'required',
                'remaining_customs_clearance_commission_le' => 'required',


                'grand_total_le' => 'required',
                'total_paid_le' => 'required',
                'total_remaining_le' => 'required',

                //currance EU
                'car_price_eu' => 'required',
                'paid_car_price_eu' => 'required',
                'remaining_car_price_eu' => 'required',


                'shipping_cost_eu' => 'required',
                'paid_shipping_cost_eu' => 'required',
                'remaining_shipping_cost_eu' => 'required',

                'company_commission_eu' => 'required',
                'paid_company_commission_eu' => 'required',
                'remaining_company_commission_eu' => 'required',

                'conversion_commission_eu' => 'required',
                'paid_conversion_commission_eu' => 'required',
                'remaining_conversion_commission_eu' => 'required',

                // 'customs_eu' => 'required',
                // 'paid_customs_eu' => 'required',
                // 'remaining_customs_eu' => 'required',

                // 'customs_clearance_commission_eu' => 'required',
                // 'paid_customs_clearance_commission_eu' => 'required',
                // 'remaining_customs_clearance_commission_eu' => 'required',

                'grand_total_eu' => 'required',
                'total_paid_eu' => 'required',
                'total_remaining_eu' => 'required',


            ]);
            $paymentData->shipment_id = $request->shipment_id;
            $paymentData->shipment_item_id = $carData->id;
            $paymentData->user_id = $request->user_id;
            //Currance LE
            // $paymentData->car_price_le = $request->car_price_le;
            // $paymentData->paid_car_price_le = $request->paid_car_price_le;
            // $paymentData->remaing_car_price_le = $request->remaining_car_price_le;

            // $paymentData->shipping_cost_le = $request->shipping_cost_le;
            // $paymentData->paid_shipping_cost_le = $request->paid_shipping_cost_le;
            // $paymentData->remaing_shipping_cost_le = $request->remaining_shipping_cost_le;

            // $paymentData->conversion_commission_le = $request->conversion_commission_le;
            // $paymentData->paid_conversion_commission_le = $request->paid_conversion_commission_le;
            // $paymentData->remaing_conversion_commission_le = $request->remaining_conversion_commission_le;

            // $paymentData->company_commission_le = $request->company_commission_le;
            // $paymentData->paid_company_commission_le = $request->paid_company_commission_le;
            // $paymentData->remaing_company_commission_le = $request->remaining_company_commission_le;

            $paymentData->customs_le = $request->customs_le;
            $paymentData->paid_customs_le = $request->paid_customs_le;
            $paymentData->remaing_customs_le = $request->remaining_customs_le;

            $paymentData->customs_clearance_commission_le = $request->customs_clearance_commission_le;
            $paymentData->paid_customs_clearance_commission_le = $request->paid_customs_clearance_commission_le;
            $paymentData->remaing_customs_clearance_commission_le = $request->remaining_customs_clearance_commission_le;

            $paymentData->grand_total_le = $request->grand_total_le;
            $paymentData->total_paid_le = $request->total_paid_le;
            $paymentData->total_remaing_le = $request->total_remaining_le;
            //==============================================
            //currency EU
            $paymentData->car_price_eu = $request->car_price_eu;
            $paymentData->paid_car_price_eu = $request->paid_car_price_eu;
            $paymentData->remaing_car_price_eu = $request->remaining_car_price_eu;

            $paymentData->shipping_cost_eu = $request->shipping_cost_eu;
            $paymentData->paid_shipping_cost_eu = $request->paid_shipping_cost_eu;
            $paymentData->remaing_shipping_cost_eu = $request->remaining_shipping_cost_eu;

            $paymentData->conversion_commission_eu = $request->conversion_commission_eu;
            $paymentData->paid_conversion_commission_eu = $request->paid_conversion_commission_eu;
            $paymentData->remaing_conversion_commission_eu = $request->remaining_conversion_commission_eu;

            $paymentData->company_commission_eu = $request->company_commission_eu;
            $paymentData->paid_company_commission_eu = $request->paid_company_commission_eu;
            $paymentData->remaing_company_commission_eu = $request->remaining_company_commission_eu;

            // $paymentData->customs_eu = $request->customs_eu;
            // $paymentData->paid_customs_eu = $request->paid_customs_eu;
            // $paymentData->remaing_customs_eu = $request->remaining_customs_eu;

            // $paymentData->customs_clearance_commission_eu = $request->customs_clearance_commission_eu;
            // $paymentData->paid_customs_clearance_commission_eu = $request->paid_customs_clearance_commission_eu;
            // $paymentData->remaing_customs_clearance_commission_eu = $request->remaining_customs_clearance_commission_eu;

            $paymentData->grand_total_eu = $request->grand_total_eu;
            $paymentData->total_paid_eu = $request->total_paid_eu;
            $paymentData->total_remaing_eu = $request->total_remaining_eu;
            //==================
            $paymentData->save();
            //============================================
            //save the contract of request
            $contract_data = new shiping_document();
            $contract_data->shipment_id = $request->shipment_id;
            $contract_data->user_id = $request->user_id;
            $contract_data->shipment_item_id = $carData->id;
            if ($request->hasFile('main_contract')) {
                $file = $request->file('main_contract');

                $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];

                $extension = $file->getClientOriginalExtension();

                if (in_array($extension, $allowedExtensions)) {
                    $fileName = uniqid() . '.' . $extension;

                    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $storagePath = 'contractsimages'; // Set the folder name for images
                    } else {
                        $storagePath = 'contracts'; // Set the folder name for documents
                    }

                    $file->move(public_path($storagePath), $fileName);
                    $contract_data->main_contract = $storagePath . '/' . $fileName; // Store the folder name and file name
                } else {
                    // Handle unsupported file type
                    return redirect()->back()->with('error', 'Only PDF, image, and document files are supported.');
                }
            }
            //contract1
            if ($request->hasFile('contract1')) {
                $file = $request->file('contract1');

                $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];

                $extension = $file->getClientOriginalExtension();

                if (in_array($extension, $allowedExtensions)) {
                    $fileName = uniqid() . '.' . $extension;

                    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $storagePath = 'contractsimages'; // Set the folder name for images
                    } else {
                        $storagePath = 'contracts'; // Set the folder name for documents
                    }

                    $file->move(public_path($storagePath), $fileName);
                    $contract_data->contract1 = $storagePath . '/' . $fileName; // Store the folder name and file name
                } else {
                    // Handle unsupported file type
                    return redirect()->back()->with('error', 'Only PDF, image, and document files are supported.');
                }
            }
            //contract2
            if ($request->hasFile('contract2')) {
                $file = $request->file('contract2');

                $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];

                $extension = $file->getClientOriginalExtension();

                if (in_array($extension, $allowedExtensions)) {
                    $fileName = uniqid() . '.' . $extension;

                    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $storagePath = 'contractsimages'; // Set the folder name for images
                    } else {
                        $storagePath = 'contracts'; // Set the folder name for documents
                    }

                    $file->move(public_path($storagePath), $fileName);
                    $contract_data->contract2 = $storagePath . '/' . $fileName; // Store the folder name and file name
                } else {
                    // Handle unsupported file type
                    return redirect()->back()->with('error', 'Only PDF, image, and document files are supported.');
                }
            }
            //contract3
            if ($request->hasFile('contract3')) {
                $file = $request->file('contract3');

                $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];

                $extension = $file->getClientOriginalExtension();

                if (in_array($extension, $allowedExtensions)) {
                    $fileName = uniqid() . '.' . $extension;

                    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $storagePath = 'contractsimages'; // Set the folder name for images
                    } else {
                        $storagePath = 'contracts'; // Set the folder name for documents
                    }

                    $file->move(public_path($storagePath), $fileName);
                    $contract_data->contract3 = $storagePath . '/' . $fileName; // Store the folder name and file name
                } else {
                    // Handle unsupported file type
                    return redirect()->back()->with('error', 'Only PDF, image, and document files are supported.');
                }
            }
            $contract_data->save();
            $shipment_id = Crypt::encryptString($request->shipment_id);
            //==================================
            //handle the redirect of action
            $action = $request->input('action');
            if ($action === 'saveAndAdd') {
                // Redirect back to the current page to add another item
                return redirect()->back()->with('success_message', 'Data Save Successfully');
            } elseif ($action === 'saveAndRedirect') {
                // Redirect to another page

                return redirect()->route('shipmentDetailsData', ['shipment_id' => $shipment_id]);
            }
            //===========================
        } catch (\Exception $e) {
            // Return a redirect with error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    //editeShippingItemDataForm
    public function editeShippingItemDataForm($shipment_item_id)
    {
        $id = Crypt::decryptString($shipment_item_id);
        $shipping_item_data = shipment_item::find($id);
        $paymentData = paymentData::where('shipment_item_id', $id)->first();
        $shipping_documents = shiping_document::where('shipment_item_id', $id)->get();
        $cars = cars_info::all();
        $paymentStatus = paymentStatus::where('shipment_item_id', $id)->get();
        $trackingStatus = tracking_status::where('shipment_item_id', $id)->get();
        $contracts = shiping_document::where('shipment_item_id', $id)->first();
        return view('admin_pages/shipping_item_info', compact('shipping_item_data', 'paymentData', 'shipping_documents', 'cars', 'paymentStatus', 'trackingStatus', 'contracts'));
    }
    //editeshippingitemdata
    public function editeshippingitemdata(Request $request)
    {
        try {
            $carData = shipment_item::find($request->id);
            $validator1 = Validator::make($request->all(), [
                // 'car_id' => 'required',
                'car_name' => 'required',
              
            ], [
                'car_name.required' => 'The car name field is required.',
             
            ]);

            if ($validator1->fails()) {
                return redirect()->back()->withErrors($validator1)->withInput();
            }

            $carData->car_id = $request->car_id;
            $carData->car_name = $request->car_name;
            $carData->car_price_LE = $request->car_price_LE;
            $carData->car_price_eu = $request->CarPriceEU;
            $carData->car_details = $request->car_details;
            //status 
                //0 => 'Contract'
                //1 => 'Pay for the car '
                //2 => 'Internal Freight '
                //3 => 'Ocean Freight '
                //4 => ' Customs Clearance '
                //5 => 'The car is in our Showroom'
            //====================
            $carData->status = $request->status;
            // Handle the main car image upload
            if ($request->hasFile('car_image')) {
                $oldImage = $carData->image;
                if ($oldImage && File::exists(public_path('shipping_cars_images/' . $oldImage))) {
                    File::delete(public_path('shipping_cars_images/' . $oldImage));
                }
                $imagefile = $request->file('car_image');
                $ext = $imagefile->getClientOriginalExtension();
                $uploadpath = 'shipping_cars_images';
                $filename = time() . '.' . $ext;
                $imagefile->move($uploadpath, $filename);
                $carData->car_image = $filename;
            }
            $carData->save();
            return response()->json([
                'success' => true,
                'product' => $carData,
                'message' => trans('public.successMessage'),
            ]);
        } catch (\Exception $e) {
            // Return a redirect with error message
            return response()->json([
                'error' => true,
                'message' => 'Error',
            ]);
        }
    }
    //editeFinancialdata
    public function editeFinancialdata(Request $request)
    {
        try {
            $paymentData = paymentData::find($request->paymentID);
            $request->validate([

                //Currance LE

                'customs_le' => 'required',
                'paid_customs_le' => 'required',
                'remaining_customs_le' => 'required',

                'customs_clearance_commission_le' => 'required',
                'paid_customs_clearance_commission_le' => 'required',
                'remaining_customs_clearance_commission_le' => 'required',


                'grand_total_le' => 'required',
                'total_paid_le' => 'required',
                'total_remaining_le' => 'required',

                //currance EU
                'car_price_eu' => 'required',
                'paid_car_price_eu' => 'required',
                'remaining_car_price_eu' => 'required',


                'shipping_cost_eu' => 'required',
                'paid_shipping_cost_eu' => 'required',
                'remaining_shipping_cost_eu' => 'required',

                'company_commission_eu' => 'required',
                'paid_company_commission_eu' => 'required',
                'remaining_company_commission_eu' => 'required',

                'conversion_commission_eu' => 'required',
                'paid_conversion_commission_eu' => 'required',
                'remaining_conversion_commission_eu' => 'required',

                'grand_total_eu' => 'required',
                'total_paid_eu' => 'required',
                'total_remaining_eu' => 'required',


            ]);
            //Currance LE

            $paymentData->customs_le = $request->customs_le;
            $paymentData->paid_customs_le = $request->paid_customs_le;
            $paymentData->remaing_customs_le = $request->remaining_customs_le;

            $paymentData->customs_clearance_commission_le = $request->customs_clearance_commission_le;
            $paymentData->paid_customs_clearance_commission_le = $request->paid_customs_clearance_commission_le;
            $paymentData->remaing_customs_clearance_commission_le = $request->remaining_customs_clearance_commission_le;

            $paymentData->grand_total_le = $request->grand_total_le;
            $paymentData->total_paid_le = $request->total_paid_le;
            $paymentData->total_remaing_le = $request->total_remaining_le;
            //==============================================
            //currency EU
            $paymentData->car_price_eu = $request->car_price_eu;
            $paymentData->paid_car_price_eu = $request->paid_car_price_eu;
            $paymentData->remaing_car_price_eu = $request->remaining_car_price_eu;

            $paymentData->shipping_cost_eu = $request->shipping_cost_eu;
            $paymentData->paid_shipping_cost_eu = $request->paid_shipping_cost_eu;
            $paymentData->remaing_shipping_cost_eu = $request->remaining_shipping_cost_eu;

            $paymentData->conversion_commission_eu = $request->conversion_commission_eu;
            $paymentData->paid_conversion_commission_eu = $request->paid_conversion_commission_eu;
            $paymentData->remaing_conversion_commission_eu = $request->remaining_conversion_commission_eu;

            $paymentData->company_commission_eu = $request->company_commission_eu;
            $paymentData->paid_company_commission_eu = $request->paid_company_commission_eu;
            $paymentData->remaing_company_commission_eu = $request->remaining_company_commission_eu;

            $paymentData->grand_total_eu = $request->grand_total_eu;
            $paymentData->total_paid_eu = $request->total_paid_eu;
            $paymentData->total_remaing_eu = $request->total_remaining_eu;
            //==================
            $paymentData->save();
            return response()->json([
                'success' => true,
                'data' => $paymentData,
                'message' => trans('public.successMessage'),

            ]);
        } catch (\Exception $e) {
        }
        return response()->json([
            'error' => true,
            'message' => 'error',

        ]);
    }
    //addPaymentStatus
    public function addPaymentStatus(Request $request)
    {
        try {
            $request->validate([
                'satus_details' => 'required',
            ]);
            $paymentStatus = new paymentStatus();
            $paymentStatus->shipment_item_id = $request->shipment_item_id;
            $paymentStatus->shipment_id = $request->shipment_id;
            $paymentStatus->satus_details = $request->satus_details;
            $paymentStatus->save();
            return response()->json([
                'success' => true,
                'data' => $paymentStatus,
                'message' => trans('public.successMessage'),
            ]);
        } catch (\Exception $e) {
            // Return a redirect with error message
            return response()->json([
                'error' => true,
            ]);
        }
    }
    //addshippingdocument
    public function addshippingdocument(Request $request)
    {
        try {
            $contract_data = shiping_document::find($request->shipping_doc_id);

            if ($request->hasFile('main_contract')) {
                // Delete the old file if it exists
                if (!empty($contract_data->main_contract)) {
                    $oldFilePath = public_path($contract_data->main_contract);
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }

                $file = $request->file('main_contract');
                $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];
                $extension = $file->getClientOriginalExtension();

                if (in_array($extension, $allowedExtensions)) {
                    $fileName = uniqid() . '.' . $extension;

                    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $storagePath = 'contractsimages'; // Set the folder name for images
                    } else {
                        $storagePath = 'contracts'; // Set the folder name for documents
                    }

                    $file->move(public_path($storagePath), $fileName);
                    $contract_data->main_contract = $storagePath . '/' . $fileName; // Store the folder name and file name
                } else {
                    // Handle unsupported file type
                    return redirect()->back()->with('error', 'Only PDF, image, and document files are supported.');
                }
            }
            //contract1
            if ($request->hasFile('contract1')) {
                $file = $request->file('contract1');

                $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];

                $extension = $file->getClientOriginalExtension();

                if (in_array($extension, $allowedExtensions)) {
                    $fileName = uniqid() . '.' . $extension;

                    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $storagePath = 'contractsimages'; // Set the folder name for images
                    } else {
                        $storagePath = 'contracts'; // Set the folder name for documents
                    }

                    $file->move(public_path($storagePath), $fileName);
                    $contract_data->contract1 = $storagePath . '/' . $fileName; // Store the folder name and file name
                } else {
                    // Handle unsupported file type
                    return redirect()->back()->with('error', 'Only PDF, image, and document files are supported.');
                }
            }
            //contract2
            if ($request->hasFile('contract2')) {
                $file = $request->file('contract2');

                $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];

                $extension = $file->getClientOriginalExtension();

                if (in_array($extension, $allowedExtensions)) {
                    $fileName = uniqid() . '.' . $extension;

                    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $storagePath = 'contractsimages'; // Set the folder name for images
                    } else {
                        $storagePath = 'contracts'; // Set the folder name for documents
                    }

                    $file->move(public_path($storagePath), $fileName);
                    $contract_data->contract2 = $storagePath . '/' . $fileName; // Store the folder name and file name
                } else {
                    // Handle unsupported file type
                    return redirect()->back()->with('error', 'Only PDF, image, and document files are supported.');
                }
            }
            //contract3
            if ($request->hasFile('contract3')) {
                $file = $request->file('contract3');

                $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];

                $extension = $file->getClientOriginalExtension();

                if (in_array($extension, $allowedExtensions)) {
                    $fileName = uniqid() . '.' . $extension;

                    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $storagePath = 'contractsimages'; // Set the folder name for images
                    } else {
                        $storagePath = 'contracts'; // Set the folder name for documents
                    }

                    $file->move(public_path($storagePath), $fileName);
                    $contract_data->contract3 = $storagePath . '/' . $fileName; // Store the folder name and file name
                } else {
                    // Handle unsupported file type
                    return redirect()->back()->with('error', 'Only PDF, image, and document files are supported.');
                }
            }
            if ($request->hasFile('contract4')) {
                $file = $request->file('contract4');

                $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];

                $extension = $file->getClientOriginalExtension();

                if (in_array($extension, $allowedExtensions)) {
                    $fileName = uniqid() . '.' . $extension;

                    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $storagePath = 'contractsimages'; // Set the folder name for images
                    } else {
                        $storagePath = 'contracts'; // Set the folder name for documents
                    }

                    $file->move(public_path($storagePath), $fileName);
                    $contract_data->contract4 = $storagePath . '/' . $fileName; // Store the folder name and file name
                } else {
                    // Handle unsupported file type
                    return redirect()->back()->with('error', 'Only PDF, image, and document files are supported.');
                }
            }
            $contract_data->save();
            return response()->json([
                'success' => true,
                'data' => $contract_data,
                'message' => trans('public.successMessage'),

            ]);
        } catch (\Exception $e) {
            // Return a redirect with error message
            return response()->json([
                'error' => true,
            ]);
        }
    }
    //addTrackingStatus
    public function addTrackingStatus(Request $request)
    {
        try {
            $request->validate([
                'satus_details' => 'required',
            ]);
            $paymentStatus = new tracking_status();
            $paymentStatus->shipment_item_id = $request->shipment_item_id;
            $paymentStatus->shipment_id = $request->shipment_id;
            $paymentStatus->satus_details = $request->satus_details;
            $paymentStatus->save();
            return response()->json([
                'success' => true,
                'data' => $paymentStatus,
                'message' => 'Data Edite successfully',
            ]);
        } catch (\Exception $e) {
            // Return a redirect with error message
            return response()->json([
                'error' => true,
                'message' => 'Error',
            ]);
        }
    }
    //deleteTrackingStatus
    public function deleteTrackingStatus($status_id)
    {
        try {
            $id = Crypt::decryptString($status_id);
            $shipping_data = tracking_status::find($id);
            $shipping_data->delete();

            return response()->json([
                'success' => true,
                // 'data' => $paymentStatus,
                'message' => 'Data Deleted successfully',
            ]);
        } catch (\Exception $e) {
            // Return a redirect with error message
            return response()->json([
                'error' => true,
            ]);
        }
    }
    //deletePaymentStatus
    public function deletePaymentStatus($status_id)
    {
        try {
            $id = Crypt::decryptString($status_id);
            $shipping_data = paymentStatus::find($id);
            $shipping_data->delete();

            return response()->json([
                'success' => true,
                // 'data' => $paymentStatus,
                'message' => 'Data Deleted successfully',
            ]);
        } catch (\Exception $e) {
            // Return a redirect with error message
            return response()->json([
                'error' => true,
            ]);
        }
    }
    //shipping data
    public function shipping_data_list()
    {
        $shipping_data = shipment_data::latest()->get();
        return view('admin_pages/shipping_data_list', compact('shipping_data'));
    }
    //shipping details
    public function shipping_details($shipment_id)
    {
        $id = Crypt::decryptString($shipment_id);
        $shipping_data = shipment_data::find($id);
        $shipment_item = shipment_item::where('shipment_id', $id)->get();
        $paymentData = paymentData::where('shipment_id', $id)->get();
        return view('admin_pages/shipping_details_page', compact('shipping_data', 'shipment_item', 'paymentData'));
    }
    //DeleteShippmentItemData
    public function DeleteShippmentItemData($shipping_item_id)
    {
        try {
            $id = Crypt::decryptString($shipping_item_id);
            $shipping_item_data = shipment_item::find($id);
            $shipping_data = shipment_data::where('id', $shipping_item_data->shipment_id)->first();
            $shipping_paymentData = paymentData::where('shipment_item_id', $id)->first();
            $paymentStatus = paymentStatus::where('shipment_item_id', $id)->get();
            $trackingStatus = tracking_status::where('shipment_item_id', $id)->get();
            $contract_data = shiping_document::where('shipment_item_id', $id)->first();
            $shipping_paymentData->delete();
            foreach($paymentStatus as $item)
            {
                $item->delete();
            }
            foreach($trackingStatus as $item)
            {
                $item->delete();
            }

           
            // Delete the old file if it exists
            if (!empty($contract_data->main_contract)) {
                $oldFilePath = public_path($contract_data->main_contract);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }
            if (!empty($contract_data->contract1)) {
                $oldFilePath = public_path($contract_data->contract1);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }
            if (!empty($contract_data->contract2)) {
                $oldFilePath = public_path($contract_data->contract2);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }
            if (!empty($contract_data->contract3)) {
                $oldFilePath = public_path($contract_data->contract3);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }
            if (!empty($contract_data->contract4)) {
                $oldFilePath = public_path($contract_data->contract4);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }
            $contract_data->delete();
            $shipping_item_data->delete();
            $shipment_id = Crypt::encryptString($shipping_data->id);
            return redirect()->route('shipmentDetailsData', ['shipment_id' => $shipment_id]);
                
        } catch (\Exception $e) {
            // Return a redirect with error message
            return redirect()->back()->with('error','Error !');
            
        }
    }
     //DeleteShippmentItemData
   
     public function DeleteShippmentData($shipment_id)
{
    try {
        $id = Crypt::decryptString($shipment_id);
        $shipping_data = shipment_data::find($id);
        
        if ($shipping_data) {
            $shipping_item_data = shipment_item::where('shipment_id', $id)->get();
            $shipping_paymentData = paymentData::where('shipment_id', $id)->get();
            $paymentStatus = paymentStatus::where('shipment_id', $id)->get();
            $trackingStatus = tracking_status::where('shipment_id', $id)->get();
            $contract_datas = shiping_document::where('shipment_id', $id)->get();

            foreach ($paymentStatus as $item) {
                $item->delete();
            }
            foreach ($shipping_paymentData as $item) {
                $item->delete();
            }
            foreach ($trackingStatus as $item) {
                $item->delete();
            }

            foreach($contract_datas as $contract_data)
            {
             // Delete the old file if it exists
             if (!empty($contract_data->main_contract)) {
                 $oldFilePath = public_path($contract_data->main_contract);
                 if (file_exists($oldFilePath)) {
                     unlink($oldFilePath);
                 }
             }
             if (!empty($contract_data->contract1)) {
                 $oldFilePath = public_path($contract_data->contract1);
                 if (file_exists($oldFilePath)) {
                     unlink($oldFilePath);
                 }
             }
             if (!empty($contract_data->contract2)) {
                 $oldFilePath = public_path($contract_data->contract2);
                 if (file_exists($oldFilePath)) {
                     unlink($oldFilePath);
                 }
             }
             if (!empty($contract_data->contract3)) {
                 $oldFilePath = public_path($contract_data->contract3);
                 if (file_exists($oldFilePath)) {
                     unlink($oldFilePath);
                 }
             }
             if (!empty($contract_data->contract4)) {
                 $oldFilePath = public_path($contract_data->contract4);
                 if (file_exists($oldFilePath)) {
                     unlink($oldFilePath);
                 }
             }
             $contract_data->delete();
            }

            foreach ($shipping_item_data as $item) {
                $item->delete();
            }

            if (!empty($shipping_data->documnt)) {
                $oldFilePath = public_path($shipping_data->documnt);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            $shipping_data->delete();
        }
        
        return redirect()->route('shippingData');
    } catch (\Exception $e) {
        // Return a redirect with error message
        return redirect()->back()->with('error', 'Error!');
    }
}
}
