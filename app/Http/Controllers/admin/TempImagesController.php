<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class TempImagesController extends Controller
{
    public function create(Request $request){
        $image = $request -> image;
        if(!empty($image)){
            $ext = $image -> getClientOriginalExtension();

            $tempImage = new TempImage();
            $tempImage -> name = '';
            $tempImage -> save();

            $newName = $tempImage -> id.'-'.time().'.'.$ext;
            $tempImage -> name = $newName;
            $tempImage -> save();

            $image -> move(public_path().'/temp',$newName);
            
            //Generate thumnail

            $sPath = public_path().'/temp/'.$newName;
            $dPath = public_path().'/temp/thumb/'.$newName;
            $manager = new ImageManager(new Driver());
            $image = $manager -> read($sPath);
            $image -> cover(300,275);
            $image -> save($dPath);

            return response() -> json([
                'status' => true,
                'image_id' => $tempImage -> id,
                'ImagePath' => asset('/temp/thumb/'.$newName),
                'message' => 'Hình ảnh đã được tải lên thành công.'
            ]);
        }
    }
}
