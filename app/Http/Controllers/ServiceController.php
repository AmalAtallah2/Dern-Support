<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\ServiceController;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Service $service)
    {
        return view('service.edit',compact('service'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_type' => 'required',
        ]);


        $existingService = Service::where('service_type', $request->service_type)->first();

        if ($existingService) {
            return redirect()->back()->withInput()->withErrors(['service_type' => 'This service is already added.']);
        }
        else {
            Service::create($request->post());
            $id = trim($_SERVER['REQUEST_URI'],'/service?/addService?');
            return redirect()->route('services.service',$id)->with('success', 'Service has been created successfully.');
        }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Service  $service
     * @return \Illuminate\Http\Response
     */

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Service  $service
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, Service $service)
    {

        return view('service.editService',compact('service'));

    }
    

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Service  $service
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'service_type' => 'required',]);
            $service->fill($request->post())->save();
            return redirect()->route('services.service')->with('success', 'Service has been updated successfully.');
}
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Service  $service
     * @return \Illuminate\Http\Response
     */
    public function destroy(Service $service)
    {
        $url = $_SERVER['HTTP_REFERER'];
        $length = strlen($url)-1;
        for($i=$length;$i>=0;$i--){
            if($url[$i]==="?"){
                $id = substr($url,$i+1);
                break;
            }
        }

        $service->delete();
        return redirect()->route('services.deleteService',$id)->with('success','Service has
        been deleted successfully');
    }

    public function service()
    {

    return view('service.service',compact('service'));
    }

    public function addService()
    {
    return view('service.addService');
    }

    public function editService()
    {
        return view('service.editService');
    }

    public function deleteService()
    {
        return view('service.deleteService');
    }

    public function viewService(){
        $service = Service::orderBy('id','desc')->paginate(5);
        return view('service.viewService', compact('service'));
    
    }



}