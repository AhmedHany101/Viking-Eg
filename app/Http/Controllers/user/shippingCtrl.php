<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\paymentData;
use App\Models\paymentStatus;
use App\Models\shiping_document;
use App\Models\shipment_data;
use App\Models\shipment_item;
use App\Models\tracking_status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class shippingCtrl extends Controller
{
    //userProfile
    public function userProfile()
    {
        try {
            if (auth()->check()) {
                $user = auth()->user();
                $Shipping_details = shipment_data::where('user_id', $user->id)->get();
                $shipping_items = shipment_item::all();
                return view('user_profiles_pages/main_pages', compact('Shipping_details', 'shipping_items'));
            } else {
                return redirect('/')->with('error', 'An error occurred. Please try again.');
            }
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'An error occurred. Please try again.');
        }
    }
    //shippingDetails
    public function shippingDetails($shipping_item_id)
    {
        $id = Crypt::decryptString($shipping_item_id);
        $shipping_data = shipment_item::find($id);
        $paymentData=paymentData::where('shipment_item_id',$id)->first();
        $paymentStatuses=paymentStatus::where('shipment_item_id',$id)->get();
        $trackingStatus=tracking_status::where('shipment_item_id',$id)->get();
        $contracts=shiping_document::where('shipment_item_id',$id)->first();
        return view('user_profiles_pages/item_details',compact('shipping_data','paymentData','paymentStatuses','contracts','trackingStatus'));
    }
    //AddshipmentDocument
    public function AddshipmentDocument(Request $request)
    {
        try {
            $contract_data = shiping_document::find($request->shipping_doc_id);

           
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

}
