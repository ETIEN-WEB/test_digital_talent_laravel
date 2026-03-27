<?php
namespace App\Manager;

use App\Models\User;
//use Illuminate\Support\Facades\File;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageManager{

    public const DEFAULT_IMAGE = 'images/default.webp';

    public static function uploadImage(string $name, string $path, string $image)
    {
        // Check if image is valid base64 string
        if (preg_match('/^data:image\/(\w+);base64,/', $image, $type)) {
            // Take out the base64 encoded text without mime type
            $image = substr($image, strpos($image, ',') + 1);
            // Get file extension
            $type = strtolower($type[1]); // jpg, png, gif

            // Check if file is an image
            if (!in_array($type, ['jpg', 'jpeg', 'gif', 'png','webp','avif'])) {
                //throw new \Exception('invalid image type');
                return ["retour"=> 0, "msg"=>"invalid image type"];
            }
            $image = str_replace(' ', '+', $image);
            $image = base64_decode($image);

            if ($image === false) {
                //throw new \Exception('base64_decode failed');
                return ["retour"=> 0, "msg"=>"base64_decode failed"];
            }
        } else {
            //throw new \Exception('did not match data URI with image data');
            return ["retour"=> 0, "msg"=>"ne correspond pas à l'URI des données avec les données de l'image"];
        }


        $type = '.'.$type;
        $absolutePath = public_path($path);
        $relativePath = $path . $name . $type;
        if (!File::exists($absolutePath)) {
            File::makeDirectory($absolutePath, 0755, true);
        }
        file_put_contents($relativePath, $image);

        $image_file_name = $name.$type;

        return [
            'type'=>$type,
            'absolutePath'=>$absolutePath,
            'relativePath'=>$relativePath,
            'image_file_name'=>$image_file_name,

        ];
    }

    public static function storeBase64Image(string $base64Data, string $disk, string $path, string $existing_photo = null)
    {
        if (!preg_match('/^data:image\/(\w+);base64,/', $base64Data, $matches)) {
            //throw new \InvalidArgumentException('Invalid base64 image string.'); /^data:(.*);base64,(.*)$/
            return ["retour"=> 0, "msg"=>"Attention problème sur l'image"];
        }

        $mimeType = $matches[1];
        $base64Content = base64_decode($matches[2]);

        $extension = explode('/', $mimeType)[1];
        $filename = Str::random(40) . '.' . $extension;

        $tmpFilePath = sys_get_temp_dir() . '/' . $filename;
        file_put_contents($tmpFilePath, $base64Content);

        $file = new UploadedFile($tmpFilePath, $filename, $mimeType, null, true);

        $storedPath = Storage::disk($disk)->putFile($path, $file);

        // Suppression de l'ancienne photo
        /*if (!empty($existing_photo) && Storage::disk($disk)->exists($existing_photo)) {
            self::deletePhoto($disk, $existing_photo);
        }else{
            return ["retour"=> 0, "msg"=>"Le fichier n'existe pas."];
        }*/

        return ["retour"=> 1, "result"=>$storedPath] ;
    }

    public static function storeBase64ImageNew(string $file, string $disk = 'public', string $path = 'images/uploads/user')
    {
        $originalFileName = $file->getClientOriginalName();
        $fileExtension = $file->getClientOriginalExtension();

        //$photoPath = Storage::disk($disk)->putFile($path, $tempPath);
        //$cheminCorrige = str_replace('\/', '/', $photoPath);
        // Supprimer le fichier temporaire
        //@unlink($tempPath);
        return ['fileExtension'=>$fileExtension,'originalFileName'=>$originalFileName];

        // Nettoyer le chemin pour enlever les antislashs (utile si json_encode ajoute des \)
        //return str_replace('\\', '/', $photoPath);
    }

    final public static function deletePhoto(string $disk, string $img):void
    {
        /*$disk = 'public';
        $path = 'images/post/rggzggrZggs6vZrS1Vt5aHTImeSVS03hyE4xrxVf.jpg';*/
        Storage::disk($disk)->delete($img);

    }

    public static function prepareImageUrl(string|null $image)
    {
        //$url = 'https://api.etilib.com/'.$path.$image;

        $url = url($image);
        if (empty($image)) {
            $url = url(self::DEFAULT_IMAGE);
        }
        return $url;
    }

    public static function processImageUpload(
        string $file,
        string $disk,
        string $path,
        string $existing_photo = null
    )
    {

        if (!empty($existing_photo)) {
            self::deletePhoto($disk, $existing_photo);
        }

        $image_parts = explode(";base64,", $file);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];

        $image_base64 = base64_decode($image_parts[1]);



        $fileName =  Str::uuid(). uniqid(). '.' . $image_type;
        $photo_path = $path.'/'.$fileName;

        while (Storage::disk($disk)->exists($photo_path)) {
            $fileName =  Str::uuid(). uniqid(). '.' . $image_type;
            $photo_path = $path.'/'.$fileName;
        }

        Storage::disk('public')->put($photo_path, $image_base64);

        $photo_name['path'] = $photo_path;
        $photo_name['retour'] = 1;
        //$photo_name['photo'] = Storage::disk($disk)->putFile($path, $image_base64);

        return $photo_name;

    }

}

