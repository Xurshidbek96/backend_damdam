<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Notifications\MyNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification as FacadesNotification;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perPage = request()->query('per_page', 20);
        $page =  request()->query('page', 1);
        $offset = ($page - 1) * $perPage;
        $total = Notification::count();

        $notifications = Notification::skip($offset)->take($perPage)->orderBy('id', 'DESC')->get();

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
            'data' => $notifications,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title_uz' => 'required',
            'title_ru' => 'required',
            'title_en' => 'required',
            'photo' => 'nullable|image|max:2048',
        ]);

        $requestData = $request->all();

        if ($request->hasFile('photo')) {

            $requestData['photo'] = $this->upload_file('photo');
        }


        $data = Notification::create($requestData);

        FacadesNotification::send(User::role('client')->get(), new MyNotification($data));

        return $this->checkData($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(Notification $notification)
    {
        return $this->checkData($notification);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Notification $notification)
    {
    }

    public function updateNotification(Request $request, Notification $notification)
    {
        // $request->validate([
        //     'title_uz' => 'required',
        //     'title_ru' => 'required',
        //     'title_en' => 'required',
        // ]);

        $requestData = $request->all();

        if ($request->hasFile('photo')) {
            $request->validate([
                'photo' => 'nullable|image|max:2048',
            ]);
            $this->unlink_file($notification);
            $requestData['photo'] = $this->upload_file('photo');
        }

        $data = $notification->update($requestData);

        return $this->checkData($data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notification $notification)
    {
        $this->unlink_file($notification);
        $data = $notification->delete();

        return $this->checkData($data);
    }

    // extra functions

    public function upload_file($file_name)
    {
        $file = request()->file($file_name);
        $fileName = time() . '-' . $file->getClientOriginalName();
        $file->move('images/notifications', $fileName);
        return $fileName;
    }

    public function unlink_file(Notification $notification)
    {
        if (isset($notification->photo) && file_exists(public_path('/images/offers' . $notification->photo))) {
            unlink(public_path('/images/offers' . $notification->photo));
        }
    }
}
