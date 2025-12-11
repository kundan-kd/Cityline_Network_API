<?php

namespace App\Http\Controllers\api\plan;

use App\Http\Controllers\api\BaseController;
use App\Mail\PlanMail;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PlanController extends BaseController
{
    public function addPlan(Request $request){
        try{
            $validator = Validator::make($request->all(),[
                'first_name' => 'required',
                'last_name' => 'required',
                'mobile' => 'required',
                'email' => 'required',
                'address' => 'required',
                'plan' => 'required',
                'validity' => 'required',
            ]);
            if($validator->fails()){
                return $this->sendError('Error',['error' => $validator->errors()]);
            };
            $insert = Plan::create([
                'first_name'=> $request->first_name,
                'last_name' =>$request->last_name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'address' => $request->address,
                'plan' => $request->plan,
                'validity' => $request->validity,
                ]);
            if($insert){
                Mail::to(env('MAIL_TO_ADDRESS'))->send(new PlanMail($insert)); //mail goes in queue we use queue() on place of send()ind before data inserted in db after mail work
                $success['id'] = $insert->id;
                return $this->sendResponse($success, 'Plan submitted successfully');
            }

            return $this->sendError('Error.',['error' => 'Error while query submit']);
        }catch(\Exception $e){
            throw new HttpException(500,$e->getMessage());
        }
    }
}
