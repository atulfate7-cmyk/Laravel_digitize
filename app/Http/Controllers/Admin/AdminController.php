<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Contact;

class AdminController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->get();
        return view('Admin.Pages.index', compact('contacts'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'busi_name' => 'nullable|string',
            'email' => 'required|email',
            'phone' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'message' => 'nullable'
        ]);

        $contact = new Contact;
        $contact->name = $request->input('name');
        $contact->busi_name = $request->input('busi_name');
        $contact->email = $request->input('email');
        $contact->phone = $request->input('phone');
        $contact->message = $request->input('message');      

        if($request->hasfile('image'))
        {
            $file = $request->file('image');
            $extenstion = $file->getClientOriginalExtension();
            $filename = time().'.'.$extenstion;
            $file->move('uploads', $filename);
            $contact->image = $filename;
        }
        $contact->save();
        return redirect()->back()->with('status','Form submitted successfully');
    }
    public function edit(Contact $dashboard)
    {
        return view('Admin.Pages.edit', compact('dashboard'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'busi_name' => 'nullable|string',
            'email' => 'required|email',
            'phone' => 'required',
            'message' => 'nullable'
        ]);

        $contact = Contact::findOrFail($id);
        $contact->name = $request->input('name');
        $contact->busi_name = $request->input('busi_name');
        $contact->email = $request->input('email');
        $contact->phone = $request->input('phone');
        $contact->message = $request->input('message');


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

        return redirect()->route('dashboard.index')->with('status', 'Contact updated successfully');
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
        return redirect()->route('dashboard.index')->with('status', 'Contact deleted successfully');
    }

    
}
