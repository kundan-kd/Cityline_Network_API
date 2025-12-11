<?php

namespace App\Http\Controllers\api\contact;

use App\Http\Controllers\api\BaseController;
use App\Mail\ContactMail;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ContactController extends BaseController
{
    public function addContact(Request $request){
        try{
        $validator = Validator::make($request->all(),[
            'first_name' => 'required',
            'last_name' => 'required',
            'mobile' => 'required',
            'email' => 'required',
            'message' => 'required',
        ]);
        if($validator->fails()){
            return $this->sendError('Error',['error' => $validator->errors()]);
        };
        $insert = Contact::create([
            'first_name'=> $request->first_name,
            'last_name' =>$request->last_name,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'message' => $request->message,
            ]);
        if($insert){
            Mail::to(env('MAIL_TO_ADDRESS'))->send(new ContactMail($insert)); //mail goes in queue we use queue() on place of send()ind before data inserted in db after mail work
            $success['id'] = $insert->id;
            return $this->sendResponse($success, 'Query submitted successfully');
        }

        return $this->sendError('Error.',['error' => 'Error while query submit']);
    }catch(\Exception $e){
        throw new HttpException(500,$e->getMessage());
    }
    }
}
