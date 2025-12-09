<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\Contact;

class ContactApiController extends Controller
{
    public function index()
    {
        return Contact::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'busi_name' => 'nullable|string',
            'email' => 'required|email',
            'phone' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'message' => 'nullable'
        ]);

        $contact = new Contact;
        $contact->name = $request->name;
        $contact->busi_name = $request->busi_name;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->message = $request->message;

        // Handle image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $file->move('uploads', $filename);
            $contact->image = $filename;
        }

        $contact->save();

        return response()->json([
            'status' => true,
            'message' => 'Contact created successfully',
            'data' => $contact
        ], 201);
    }

    public function edit($id)
    {
        $dashboard = Contact::findOrFail($id);
        return view('Admin.Pages.edit', compact('dashboard'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'busi_name' => 'nullable|string',
            'email' => 'required|email',
            'phone' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'message' => 'nullable'
        ]);

        $contact = Contact::findOrFail($id);

        $contact->name = $request->name;
        $contact->busi_name = $request->busi_name;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->message = $request->message;

        // Handle new uploaded image
       if($request->hasfile('image'))
        {
            $destination = 'uploads/'.$contact->image;
            if(File::exists($destination))
            {
                File::delete($destination);
            }
            $file = $request->file('image');
            $extenstion = $file->getClientOriginalExtension();
            $filename = time().'.'.$extenstion;
            $file->move('uploads', $filename);
            $contact->image = $filename;
        }
        $contact->update();

        return response()->json([
            'status' => true,
            'message' => 'Contact updated successfully',
            'data' => $contact
        ], 200);
    }
    
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $destination = 'uploads/'.$contact->image;
        if(File::exists($destination))
        {
            File::delete($destination);
        }
        $contact->delete();

        return response()->json([
            'status' => true,
            'message' => 'Contact deleted successfully'
        ], 200);
    }
}
