<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = RoomResource::collection(Room::orderBy('id', 'DESC')->get()) ;

        return $this->checkData($rooms) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'product_id' => 'required',
            'rooms_count' => 'required',
            'how_many_people' => 'required',
            'one_person_price' => 'required',
        ]);

        $requestData = $request->except(['files']);

        $data = Room::create($requestData);

        if ($request->hasFile('files')) {
            $files = $request->file('files');
            foreach ($files as $file) {
                $filename = time() . '-' . $file->getClientOriginalName();
                $file->move(public_path('images/roomImages'), $filename);

                $images[] = RoomImage::create([
                    'room_id' => $data->id,
                    'filename' => $filename
                ]);
            }
        }
        else $images = null;

        $data['images'] = $images;

        return $this->checkData($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room)
    {
        return $this->checkData($room) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room $room)
    {
        $request->validate([
            'product_id' ,
            'type' => 'required',
            'rooms_count' => 'required|numeric',
            'how_many_people' => 'required|numeric',
            'one_person_price' => 'required',
        ]);

        $requestData = $request->except(['files']);
        $data = $room->update($requestData);

        // Rasmlarni yangilash
        if ($request->hasFile('files')) {
            $files = $request->file('files');
            $images = [];

            // Eskilarni o'chirish va ma'lumotlar bazasidan o'chirish
            $room->roomImages->each(function ($image) {
                $imagePath = public_path('images/roomImages') . '/' . $image->filename;
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
                $image->delete();
            });

            // Yangi rasmlarni qo'shish
            foreach ($files as $file) {
                $filename = time() . '-' . $file->getClientOriginalName();
                $file->move(public_path('images/roomImages'), $filename);

                $images[] = RoomImage::create([
                    'room_id' => $room->id,
                    'filename' => $filename
                ]);
            }

        }

        $room->load('images');

        return $this->checkData($data);
    }

    public function roomUpdate(Request $request, Room $room)
    {
        $request->validate([
            'product_id' ,
            'type' => 'required',
            'rooms_count' => 'required|numeric',
            'how_many_people' => 'required|numeric',
            'one_person_price' => 'required',
        ]);

        $requestData = $request->except(['files']);
        $data = $room->update($requestData);

        // Rasmlarni yangilash
        if ($request->hasFile('files')) {
            $files = $request->file('files');
            $images = [];

            // Eskilarni o'chirish va ma'lumotlar bazasidan o'chirish
            $room->roomImages->each(function ($image) {
                $imagePath = public_path('images/roomImages') . '/' . $image->filename;
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
                $image->delete();
            });

            // Yangi rasmlarni qo'shish
            $files = $request->file('files');
            foreach ($files as $file) {
                $filename = time() . '-' . $file->getClientOriginalName();
                $file->move(public_path('images/roomImages'), $filename);

                $images[] = RoomImage::create([
                    'room_id' => $room->id,
                    'filename' => $filename
                ]);
            }

        }

        $room->load('roomImages');

        return $this->checkData($data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        foreach ($room->roomImages as $image) {
            $imagePath = public_path('images/roomImages') . '/' . $image->filename;
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $data = $room->delete() ;

        return $this->checkData($data) ;
    }

    public function unlink_file(RoomImage $roomImage)
    {
        if (isset($roomImage->filename) && file_exists(public_path('/images/roomImages' . $roomImage->filename))) {
            unlink(public_path('/images/roomImages' . $roomImage->filename));
        }
    }
}
